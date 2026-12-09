<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdoptionApplication;
use App\Models\Dog;
use App\Models\Payment;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const CACHE_TTL_SECONDS = 3600;

    /**
     * Bump the cache version and clear homepage / catalog caches after mutations.
     */
    private function clearDashboardCaches(string ...$scopes): void
    {
        if ($scopes === []) {
            $scopes = ['ver_dogs', 'ver_apps', 'ver_activity'];
        }

        if (in_array('ver_dogs', $scopes, true)) {
            Cache::forget('home_page_payload');
            Cache::forget('available_dogs_catalog');
            Cache::forget('available_dogs_count');
        }

        foreach ($scopes as $scope) {
            Cache::put($scope, ((int) Cache::get($scope, 1)) + 1, 86400);
        }

        if (array_intersect($scopes, ['ver_dogs', 'ver_apps', 'ver_users']) !== []) {
            Cache::put('app_data_version', ((int) Cache::get('app_data_version', 1)) + 1, 86400);
        }
    }

    /**
     * Convert an Eloquent collection of applications into plain scalar arrays for safe file caching.
     *
     * @param  EloquentCollection<int, AdoptionApplication>  $applications
     * @return list<array<string, mixed>>
     */
    private function dehydrateApplications(EloquentCollection $applications): array
    {
        return $applications->map(fn (AdoptionApplication $app): array => [
            'app' => $app->getAttributes(),
            'dog' => $app->relationLoaded('dog') && $app->dog ? $app->dog->getAttributes() : null,
            'user' => $app->relationLoaded('user') && $app->user ? $app->user->getAttributes() : null,
            'payment' => $app->relationLoaded('payment') && $app->payment ? $app->payment->getAttributes() : null,
        ])->values()->all();
    }

    /**
     * Rehydrate cached scalar application arrays back into Eloquent models with relations.
     *
     * @param  list<array<string, mixed>>  $items
     * @return EloquentCollection<int, AdoptionApplication>
     */
    private function hydrateApplications(array $items): EloquentCollection
    {
        $models = AdoptionApplication::hydrate(array_map(fn (array $item): array => $item['app'], $items));

        foreach ($models as $idx => $app) {
            $entry = $items[$idx] ?? [];
            $app->setRelation('dog', ! empty($entry['dog']) ? Dog::hydrate([$entry['dog']])->first() : null);
            $app->setRelation('user', ! empty($entry['user']) ? User::hydrate([$entry['user']])->first() : null);
            $app->setRelation('payment', ! empty($entry['payment']) ? Payment::hydrate([$entry['payment']])->first() : null);
        }

        return $models;
    }

    private function scopeVersion(string ...$scopes): string
    {
        return implode('_', array_map(
            static fn (string $scope): int => (int) Cache::get($scope, Cache::get('app_data_version', 1)),
            $scopes
        ));
    }

    /**
     * Get the current monotonically bumped data cache version.
     */
    private function dataVersion(): int
    {
        return (int) Cache::get('app_data_version', 1);
    }

    /**
     * Fetch applications + dog, applicant user, and payment in a single SQL LEFT JOIN round-trip.
     *
     * @return list<array<string, mixed>>
     */
    private function fetchDehydratedApplications(?int $clientUserId = null, ?User $providerUser = null, ?int $limit = null): array
    {
        $query = DB::table('adoption_applications as a')
            ->leftJoin('dogs as d', 'd.id', '=', 'a.dog_id')
            ->leftJoin('users as u', 'u.id', '=', 'a.user_id')
            ->leftJoin('payments as p', 'p.adoption_application_id', '=', 'a.id')
            ->select([
                'a.*',
                'd.id as __dog_id',
                'd.name as __dog_name',
                'd.breed as __dog_breed',
                'd.gender as __dog_gender',
                'd.age as __dog_age',
                'd.date_of_birth as __dog_date_of_birth',
                'd.city as __dog_city',
                'd.country as __dog_country',
                'd.address as __dog_address',
                'd.image as __dog_image',
                'd.adoption_fee as __dog_adoption_fee',
                'd.status as __dog_status',
                'd.provider_name as __dog_provider_name',
                'd.user_id as __dog_user_id',
                'u.id as __user_id',
                'u.name as __user_name',
                'u.email as __user_email',
                'u.role as __user_role',
                'p.id as __pay_id',
                'p.adoption_application_id as __pay_adoption_application_id',
                'p.user_id as __pay_user_id',
                'p.dog_id as __pay_dog_id',
                'p.amount as __pay_amount',
                'p.payment_method as __pay_payment_method',
                'p.transaction_reference as __pay_transaction_reference',
                'p.payment_account_details as __pay_payment_account_details',
                'p.provider_instructions as __pay_provider_instructions',
                'p.account_sent_at as __pay_account_sent_at',
                'p.client_submitted_at as __pay_client_submitted_at',
                'p.status as __pay_status',
                'p.paid_at as __pay_paid_at',
            ])
            ->orderByDesc('a.created_at');

        if ($clientUserId !== null) {
            $query->where('a.user_id', $clientUserId);
        }

        if ($providerUser !== null && ! $providerUser->isAdmin()) {
            $query->where(function ($q) use ($providerUser): void {
                $q->where('d.user_id', $providerUser->id)
                    ->orWhere('d.provider_name', $providerUser->name);
            });
        }

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get()->map(static function (object $row): array {
            $attrs = (array) $row;
            $app = [];
            $dogAttrs = [];
            $userAttrs = [];
            $payAttrs = [];

            foreach ($attrs as $key => $val) {
                if (str_starts_with($key, '__dog_')) {
                    $dogAttrs[substr($key, 6)] = $val;
                } elseif (str_starts_with($key, '__user_')) {
                    $userAttrs[substr($key, 7)] = $val;
                } elseif (str_starts_with($key, '__pay_')) {
                    $payAttrs[substr($key, 6)] = $val;
                } else {
                    $app[$key] = $val;
                }
            }

            return [
                'app' => $app,
                'dog' => isset($dogAttrs['id']) && $dogAttrs['id'] !== null ? $dogAttrs : null,
                'user' => isset($userAttrs['id']) && $userAttrs['id'] !== null ? $userAttrs : null,
                'payment' => isset($payAttrs['id']) && $payAttrs['id'] !== null ? $payAttrs : null,
            ];
        })->values()->all();
    }

    /**
     * Get live applications for an adopter client via short versioned cache.
     */
    private function cachedClientApplications(int $userId): EloquentCollection
    {
        $ver = $this->scopeVersion('ver_apps', 'ver_dogs');
        $dehydrated = Cache::remember(
            "client_apps_v{$ver}_u{$userId}",
            self::CACHE_TTL_SECONDS,
            fn (): array => $this->fetchDehydratedApplications($userId)
        );

        return $this->hydrateApplications($dehydrated);
    }

    /**
     * Get live available dogs via short versioned cache.
     */
    private function cachedAvailableDogs(): EloquentCollection
    {
        $ver = $this->scopeVersion('ver_dogs');
        $rows = Cache::remember(
            "client_avail_dogs_v{$ver}",
            self::CACHE_TTL_SECONDS,
            fn (): array => Dog::available()
                ->latest()
                ->get()
                ->map(fn (Dog $dog): array => $dog->getAttributes())
                ->all()
        );

        return Dog::hydrate($rows);
    }

    /**
     * Get live rehoming dogs (available + pending) for interactive map rendering.
     */
    private function cachedMapDogs(): EloquentCollection
    {
        $ver = $this->scopeVersion('ver_dogs');
        $rows = Cache::remember(
            "map_dogs_v{$ver}",
            self::CACHE_TTL_SECONDS,
            fn (): array => Dog::whereIn('status', ['available', 'pending'])
                ->latest()
                ->get([
                    'id', 'name', 'breed', 'age', 'city', 'country', 'address',
                    'latitude', 'longitude', 'image', 'adoption_fee', 'provider_name', 'status',
                ])
                ->map(fn (Dog $dog): array => $dog->getAttributes())
                ->all()
        );

        return Dog::hydrate($rows);
    }

    /**
     * Load unread count or full notifications list for the Notifications tab.
     *
     * @return array{notifications: EloquentCollection<int, UserNotification>, unreadCount: int}
     */
    private function loadUserNotifications(User $user, bool $withRows = false): array
    {
        $verNotifs = $this->scopeVersion('ver_notifs');

        if (! $withRows) {
            $unreadCount = (int) Cache::remember(
                "notif_unread_v{$verNotifs}_u{$user->id}",
                self::CACHE_TTL_SECONDS,
                fn (): int => UserNotification::where('user_id', $user->id)
                    ->whereNull('read_at')
                    ->count()
            );

            return [
                'notifications' => new EloquentCollection,
                'unreadCount' => $unreadCount,
            ];
        }

        $cachedUnread = Cache::get("notif_unread_v{$verNotifs}_u{$user->id}");
        if ($cachedUnread === null || (int) $cachedUnread > 0) {
            // Auto-mark unread notifications as read when the Notifications view is opened.
            $markedRead = UserNotification::where('user_id', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            if ($markedRead > 0) {
                $this->clearDashboardCaches('ver_notifs');
            }

            $newVerNotifs = $this->scopeVersion('ver_notifs');
            Cache::put("notif_unread_v{$newVerNotifs}_u{$user->id}", 0, self::CACHE_TTL_SECONDS);
        }

        $verRows = $this->scopeVersion('ver_notifs', 'ver_dogs', 'ver_apps');
        $dehydrated = Cache::remember(
            "notif_rows_v{$verRows}_u{$user->id}",
            self::CACHE_TTL_SECONDS,
            static fn (): array => DB::table('user_notifications as n')
                ->leftJoin('dogs as d', 'd.id', '=', 'n.dog_id')
                ->leftJoin('adoption_applications as a', 'a.id', '=', 'n.application_id')
                ->where('n.user_id', $user->id)
                ->select([
                    'n.*',
                    'd.id as __dog_id',
                    'd.name as __dog_name',
                    'd.breed as __dog_breed',
                    'd.age as __dog_age',
                    'd.city as __dog_city',
                    'd.image as __dog_image',
                    'a.id as __app_id',
                    'a.dog_id as __app_dog_id',
                    'a.status as __app_status',
                ])
                ->orderByDesc('n.created_at')
                ->limit(50)
                ->get()
                ->map(static function (object $row): array {
                    $attrs = (array) $row;
                    $notif = [];
                    $dogAttrs = [];
                    $appAttrs = [];

                    foreach ($attrs as $key => $val) {
                        if (str_starts_with($key, '__dog_')) {
                            $dogAttrs[substr($key, 6)] = $val;
                        } elseif (str_starts_with($key, '__app_')) {
                            $appAttrs[substr($key, 6)] = $val;
                        } else {
                            $notif[$key] = $val;
                        }
                    }

                    return [
                        'notif' => $notif,
                        'dog' => isset($dogAttrs['id']) && $dogAttrs['id'] !== null ? $dogAttrs : null,
                        'application' => isset($appAttrs['id']) && $appAttrs['id'] !== null ? $appAttrs : null,
                    ];
                })
                ->values()
                ->all()
        );

        $notifications = UserNotification::hydrate(array_map(fn (array $item): array => $item['notif'], $dehydrated));
        foreach ($notifications as $idx => $notif) {
            $entry = $dehydrated[$idx] ?? [];
            $notif->setRelation('dog', ! empty($entry['dog']) ? Dog::hydrate([$entry['dog']])->first() : null);
            $notif->setRelation('application', ! empty($entry['application']) ? AdoptionApplication::hydrate([$entry['application']])->first() : null);
        }

        $unreadCount = $notifications->whereNull('read_at')->count();

        return [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ];
    }

    /**
     * Display the Adopter Client Dashboard Home (Dashboard Landing Page).
     */
    public function clientDashboard(): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->isProvider()) {
            return redirect()->route('provider.dashboard');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $applications = $this->cachedClientApplications($user->id);

        $totalApplicationsCount = $applications->count();
        $pendingCount = $applications->where('status', 'pending')->count();
        $underReviewCount = $applications->where('status', 'under_review')->count();
        $approvedCount = $applications->where('status', 'approved')->count();
        $rejectedCount = $applications->filter(fn (AdoptionApplication $app): bool => in_array($app->status, ['rejected', 'declined'], true))->count();
        $adoptedCount = $applications->where('status', 'completed')->count();

        // Check for accepted / approved notification
        $latestApproved = $applications->firstWhere('status', 'approved');

        $notifData = $this->loadUserNotifications($user);
        $dbNotifications = $notifData['notifications'];
        $unreadNotificationsCount = $notifData['unreadCount'];

        $activeTab = 'home';

        return view('dashboard.client', compact(
            'user',
            'applications',
            'totalApplicationsCount',
            'pendingCount',
            'approvedCount',
            'underReviewCount',
            'rejectedCount',
            'adoptedCount',
            'latestApproved',
            'dbNotifications',
            'unreadNotificationsCount',
            'activeTab'
        ));
    }

    /**
     * Display Adoption Center (Statistics Cards & Adoption Requests List).
     */
    public function clientAdoption(): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->isProvider()) {
            return redirect()->route('provider.dashboard');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $applications = $this->cachedClientApplications($user->id);

        $pendingCount = $applications->where('status', 'pending')->count();
        $approvedCount = $applications->where('status', 'approved')->count();
        $underReviewCount = $applications->where('status', 'under_review')->count();

        // Check for accepted / approved notification
        $latestApproved = $applications->firstWhere('status', 'approved');
        $notifData = $this->loadUserNotifications($user);
        $dbNotifications = $notifData['notifications'];
        $unreadNotificationsCount = $notifData['unreadCount'];

        $activeTab = 'adoption';

        return view('dashboard.client', compact(
            'user',
            'applications',
            'pendingCount',
            'approvedCount',
            'underReviewCount',
            'latestApproved',
            'dbNotifications',
            'unreadNotificationsCount',
            'activeTab'
        ));
    }

    /**
     * Display Dogs Catalog exclusively under its own link.
     */
    public function clientDogs(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        $search = $request->string('search')->trim()->toString();
        $category = $request->string('category')->trim()->toString();
        if (! in_array($category, ['puppy', 'young', 'adult'], true)) {
            $category = 'all';
        }

        $verDogs = $this->scopeVersion('ver_dogs');
        $verApps = $this->scopeVersion('ver_apps');
        $dogRows = Cache::remember(
            "client_catalog_v{$verDogs}",
            self::CACHE_TTL_SECONDS,
            fn (): array => Dog::orderByRaw("CASE WHEN status = 'available' THEN 0 WHEN status = 'pending' THEN 1 ELSE 2 END")
                ->latest()
                ->get()
                ->map(fn (Dog $dog): array => $dog->getAttributes())
                ->all()
        );
        $dogs = Dog::hydrate($dogRows);
        $activeTab = 'dogs';

        // Lean lookup for Applied badges without hydrating full application relations
        $appliedDogIds = Cache::remember(
            "client_applied_v{$verApps}_u{$user->id}",
            self::CACHE_TTL_SECONDS,
            fn (): array => AdoptionApplication::where('user_id', $user->id)->pluck('dog_id')->all()
        );
        $notifData = $this->loadUserNotifications($user);
        $dbNotifications = $notifData['notifications'];
        $unreadNotificationsCount = $notifData['unreadCount'];

        return view('dashboard.client', compact(
            'user',
            'dogs',
            'activeTab',
            'appliedDogIds',
            'dbNotifications',
            'unreadNotificationsCount',
            'search',
            'category'
        ));
    }

    /**
     * Display Live Interactive Map exclusively under its own link.
     */
    public function clientMap(): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        $dogs = $this->cachedMapDogs();
        $activeTab = 'map';

        $notifData = $this->loadUserNotifications($user);
        $dbNotifications = $notifData['notifications'];
        $unreadNotificationsCount = $notifData['unreadCount'];

        return view('dashboard.client', compact(
            'user',
            'dogs',
            'activeTab',
            'dbNotifications',
            'unreadNotificationsCount'
        ));
    }

    /**
     * Display Profile Settings exclusively under its own link.
     */
    public function clientProfile(): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        $activeTab = 'profile';
        $notifData = $this->loadUserNotifications($user);
        $dbNotifications = $notifData['notifications'];
        $unreadNotificationsCount = $notifData['unreadCount'];

        return view('dashboard.client', compact(
            'user',
            'activeTab',
            'dbNotifications',
            'unreadNotificationsCount'
        ));
    }

    /**
     * Display Client Notifications dashboard view exclusively under its own link.
     */
    public function clientNotifications(): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->isProvider()) {
            return redirect()->route('provider.notifications');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.notifications');
        }

        $activeTab = 'notifications';
        $latestApproved = $this->cachedClientApplications($user->id)->firstWhere('status', 'approved');
        $notifData = $this->loadUserNotifications($user, true);
        $dbNotifications = $notifData['notifications'];
        $unreadNotificationsCount = $notifData['unreadCount'];

        return view('dashboard.client', compact(
            'user',
            'activeTab',
            'latestApproved',
            'dbNotifications',
            'unreadNotificationsCount'
        ));
    }

    /**
     * Handle Client Profile Settings Update.
     */
    public function clientUpdateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:100'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'city' => $validated['city'] ?? $user->city,
        ]);

        ActivityLog::record($user, 'profile_updated', 'profile', "{$user->name} updated client profile details.", User::class, $user->id);

        return redirect()->route('client.profile')->with('success', 'Profile settings updated successfully!');
    }

    /**
     * Render a Dog Provider dashboard tab with shared provider data.
     */
    private function renderProviderTab(string $activeTab, ?string $search = null): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->isClient()) {
            return redirect()->route('client.dashboard')->with('error', 'Access restricted to dog providers.');
        }

        $dogsQuery = $user->isAdmin()
            ? Dog::query()
            : Dog::where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhere('provider_name', $user->name);
            });

        $totalDogsCount = 0;
        $availableDogsCount = 0;
        $pendingDogsCount = 0;
        $rehomedDogsCount = 0;

        $pendingAppsCount = 0;
        $underReviewAppsCount = 0;
        $approvedAppsCount = 0;
        $rejectedAppsCount = 0;
        $completedAppsCount = 0;

        $dogs = collect();
        $applications = collect();

        $verDogs = $this->scopeVersion('ver_dogs');
        $verApps = $this->scopeVersion('ver_apps');
        $verDogsApps = "{$verDogs}_{$verApps}";

        if ($activeTab === 'home') {
            $stats = Cache::remember("provider_home_v{$verDogsApps}_u{$user->id}", self::CACHE_TTL_SECONDS, function () use ($dogsQuery): array {
                $row = (clone $dogsQuery)
                    ->toBase()
                    ->selectRaw("COUNT(*) as total_count, SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) as available_count, SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count, SUM(CASE WHEN status = 'rehomed' THEN 1 ELSE 0 END) as rehomed_count")
                    ->first();

                $appStats = AdoptionApplication::whereIn('dog_id', (clone $dogsQuery)->select('id'))
                    ->toBase()
                    ->selectRaw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count, SUM(CASE WHEN status = 'under_review' THEN 1 ELSE 0 END) as under_review_count, SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_count, SUM(CASE WHEN status IN ('rejected', 'declined') THEN 1 ELSE 0 END) as rejected_count, SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count")
                    ->first();

                return [
                    'totalDogsCount' => (int) ($row->total_count ?? 0),
                    'availableDogsCount' => (int) ($row->available_count ?? 0),
                    'pendingDogsCount' => (int) ($row->pending_count ?? 0),
                    'rehomedDogsCount' => (int) ($row->rehomed_count ?? 0),
                    'pendingAppsCount' => (int) ($appStats->pending_count ?? 0),
                    'underReviewAppsCount' => (int) ($appStats->under_review_count ?? 0),
                    'approvedAppsCount' => (int) ($appStats->approved_count ?? 0),
                    'rejectedAppsCount' => (int) ($appStats->rejected_count ?? 0),
                    'completedAppsCount' => (int) ($appStats->completed_count ?? 0),
                ];
            });

            extract($stats);
        } elseif ($activeTab === 'dogs') {
            $searchKey = md5((string) $search);
            $dogRows = Cache::remember(
                "provider_dogs_v{$verDogs}_u{$user->id}_s{$searchKey}",
                self::CACHE_TTL_SECONDS,
                fn (): array => (clone $dogsQuery)->search($search)->latest()->get()
                    ->map(fn (Dog $dog): array => $dog->getAttributes())
                    ->all()
            );
            $dogs = Dog::hydrate($dogRows);
        } elseif ($activeTab === 'applications') {
            $dehydratedApps = Cache::remember(
                "provider_apps_v{$verDogsApps}_u{$user->id}",
                self::CACHE_TTL_SECONDS,
                fn (): array => $this->fetchDehydratedApplications(null, $user)
            );
            $applications = $this->hydrateApplications($dehydratedApps);
        }

        $notifData = $this->loadUserNotifications($user, $activeTab === 'notifications');
        $dbNotifications = $notifData['notifications'];
        $unreadNotificationsCount = $notifData['unreadCount'];

        return view('dashboard.provider', compact(
            'user',
            'dogs',
            'applications',
            'totalDogsCount',
            'availableDogsCount',
            'pendingDogsCount',
            'pendingAppsCount',
            'underReviewAppsCount',
            'approvedAppsCount',
            'rejectedAppsCount',
            'completedAppsCount',
            'rehomedDogsCount',
            'dbNotifications',
            'unreadNotificationsCount',
            'activeTab',
            'search'
        ));
    }

    /**
     * Display the Dog Provider Dashboard Home.
     */
    public function providerDashboard(): View|RedirectResponse
    {
        return $this->renderProviderTab('home');
    }

    /**
     * Display Provider Dogs Catalog exclusively under its own link.
     */
    public function providerDogs(Request $request): View|RedirectResponse
    {
        return $this->renderProviderTab('dogs', $request->input('search'));
    }

    /**
     * Display Provider Adoption Applications exclusively under its own link.
     */
    public function providerApplications(): View|RedirectResponse
    {
        return $this->renderProviderTab('applications');
    }

    /**
     * Display Provider Profile Settings exclusively under its own link.
     */
    public function providerProfile(): View|RedirectResponse
    {
        return $this->renderProviderTab('profile');
    }

    /**
     * Display Provider Notifications dashboard view exclusively under its own link.
     */
    public function providerNotifications(): View|RedirectResponse
    {
        return $this->renderProviderTab('notifications');
    }

    /**
     * Handle Dog Provider Profile Settings Update.
     */
    public function providerUpdateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:100'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'city' => $validated['city'] ?? $user->city,
        ]);

        Dog::where('user_id', $user->id)->update([
            'provider_name' => $validated['name'],
        ]);
        ActivityLog::record($user, 'profile_updated', 'profile', "{$user->name} updated provider profile details.", User::class, $user->id);
        $this->clearDashboardCaches();

        return redirect()->route('provider.profile')->with('success', 'Profile settings updated successfully!');
    }

    /**
     * Validate dog input attributes shared between store and update.
     *
     * @return array<string, mixed>
     */
    private function validateDogPayload(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'breed' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'in:Male,Female'],
            'date_of_birth' => ['nullable', 'date'],
            'age' => ['nullable', 'string', 'max:50'],
            'size' => ['nullable', 'in:Small,Medium,Large'],
            'color' => ['nullable', 'string', 'max:60'],
            'weight' => ['nullable', 'string', 'max:30'],
            'category' => ['nullable', 'in:puppy,young,adult,senior'],
            'city' => ['required', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:available,pending,rehomed'],
            'adoption_fee' => ['nullable', 'integer', 'min:0'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'image' => ['nullable', 'string', 'max:500'],
            'main_photo_index' => ['nullable', 'integer', 'min:0', 'max:4'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'photo_data_urls' => ['nullable', 'array', 'max:5'],
            'photo_data_urls.*' => ['string', 'max:3500000'],
            'video_file' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/quicktime', 'max:51200'],
            'video_data_url' => ['nullable', 'string', 'max:7500000'],
            'video_url' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:2000'],
            'vaccinated' => ['nullable', 'boolean'],
            'dewormed' => ['nullable', 'boolean'],
            'microchipped' => ['nullable', 'boolean'],
            'neutered' => ['nullable', 'boolean'],
            'medical_conditions' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    /**
     * Derive readable age and age category from date_of_birth when provided.
     *
     * @return array{age: string, category: string}
     */
    private function resolveAgeAndCategory(array $validated, ?Dog $existingDog = null): array
    {
        if (! empty($validated['date_of_birth'])) {
            $dob = Carbon::parse($validated['date_of_birth']);
            $diff = $dob->diff(Carbon::now());
            $years = $diff->y;
            $months = $diff->m;

            if ($years >= 1) {
                $age = $years.' '.Str::plural('year', $years).($months > 0 ? ' '.$months.' '.Str::plural('month', $months) : '');
            } else {
                $totalMonths = max(1, $months);
                $age = $totalMonths.' '.Str::plural('month', $totalMonths);
            }

            $category = match (true) {
                $years < 1 => 'puppy',
                $years <= 3 => 'young',
                $years <= 7 => 'adult',
                default => 'senior',
            };

            return ['age' => $age, 'category' => $category];
        }

        return [
            'age' => ! empty($validated['age']) ? $validated['age'] : ($existingDog?->age ?? '1 Year'),
            'category' => ! empty($validated['category']) ? $validated['category'] : ($existingDog?->category ?? 'young'),
        ];
    }

    /**
     * Save up to 5 uploaded dog photos and optional video to public/uploads/dogs.
     *
     * @return array{photos: list<string>, image: string, video_url: ?string}
     */
    private function storeDogMedia(Request $request, array $validated, ?Dog $existingDog = null): array
    {
        $photos = [];
        $uploadDir = public_path('uploads/dogs');

        if ($request->hasFile('photos')) {
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            foreach (array_slice($request->file('photos'), 0, 5) as $file) {
                $extension = $file->getClientOriginalExtension() ?: ($file->guessExtension() ?: 'jpg');
                $filename = Str::uuid()->toString().'.'.$extension;
                $file->move($uploadDir, $filename);
                $photos[] = '/uploads/dogs/'.$filename;
            }
        } elseif (! empty($validated['photo_data_urls'])) {
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $allowedTypes = [
                IMAGETYPE_JPEG => 'jpg',
                IMAGETYPE_PNG => 'png',
                IMAGETYPE_WEBP => 'webp',
            ];
            foreach (array_slice($validated['photo_data_urls'], 0, 5) as $dataUrl) {
                if (! preg_match('/^data:image\/(?:jpeg|jpg|png|webp);base64,([A-Za-z0-9+\/=]+)$/', (string) $dataUrl, $matches)) {
                    continue;
                }
                $binary = base64_decode($matches[1], true);
                if ($binary === false || $binary === '') {
                    continue;
                }
                $imageInfo = @getimagesizefromstring($binary);
                $ext = $imageInfo && isset($allowedTypes[$imageInfo[2]]) ? $allowedTypes[$imageInfo[2]] : null;
                if ($ext === null) {
                    continue;
                }
                $filename = Str::uuid()->toString().'.'.$ext;
                file_put_contents($uploadDir.DIRECTORY_SEPARATOR.$filename, $binary);
                $photos[] = '/uploads/dogs/'.$filename;
            }
        } elseif (! empty($existingDog?->photos)) {
            $photos = array_slice($existingDog->photos, 0, 5);
        }

        $fallbackImage = ! empty($validated['image'])
            ? $validated['image']
            : ($existingDog?->image ?? '/images/auth-dog-side.jpg');

        if ($photos === []) {
            $photos = [$fallbackImage];
        }

        $mainIndex = (int) ($validated['main_photo_index'] ?? 0);
        if ($mainIndex > 0 && isset($photos[$mainIndex])) {
            $chosen = $photos[$mainIndex];
            array_splice($photos, $mainIndex, 1);
            array_unshift($photos, $chosen);
        }

        $videoUrl = ! empty($validated['video_url'])
            ? $validated['video_url']
            : $existingDog?->video_url;

        if ($request->hasFile('video_file')) {
            $videoDir = public_path('uploads/dogs/videos');
            if (! is_dir($videoDir)) {
                mkdir($videoDir, 0755, true);
            }
            $videoFile = $request->file('video_file');
            $videoExt = $videoFile->getClientOriginalExtension() ?: ($videoFile->guessExtension() ?: 'mp4');
            $videoName = Str::uuid()->toString().'.'.$videoExt;
            $videoFile->move($videoDir, $videoName);
            $videoUrl = '/uploads/dogs/videos/'.$videoName;
        } elseif (! empty($validated['video_data_url'])) {
            if (preg_match('/^data:video\/(mp4|webm|quicktime|x-m4v);base64,([A-Za-z0-9+\/=]+)$/', (string) $validated['video_data_url'], $vMatches)) {
                $vBinary = base64_decode($vMatches[2], true);
                if ($vBinary !== false && $vBinary !== '') {
                    $videoDir = public_path('uploads/dogs/videos');
                    if (! is_dir($videoDir)) {
                        mkdir($videoDir, 0755, true);
                    }
                    $vExt = match ($vMatches[1]) {
                        'webm' => 'webm',
                        'quicktime' => 'mov',
                        default => 'mp4',
                    };
                    $videoName = Str::uuid()->toString().'.'.$vExt;
                    file_put_contents($videoDir.DIRECTORY_SEPARATOR.$videoName, $vBinary);
                    $videoUrl = '/uploads/dogs/videos/'.$videoName;
                }
            }
        }

        return [
            'photos' => $photos,
            'image' => $photos[0],
            'video_url' => $videoUrl,
        ];
    }

    /**
     * Resolve geographic coordinates from an explicit pair, known city table, or live geocoding.
     *
     * @return array{latitude: float, longitude: float}
     */
    private function resolveCoordinates(?string $city, ?string $address, mixed $lat, mixed $lng, ?string $country = null): array
    {
        if (is_numeric($lat) && is_numeric($lng)) {
            return [
                'latitude' => (float) $lat,
                'longitude' => (float) $lng,
            ];
        }

        $haystack = Str::lower(trim(implode(' ', array_filter([$address, $city, $country]))));

        $knownCities = [
            'douala' => [4.0511, 9.7679],
            'yaounde' => [3.8480, 11.5021],
            'yaoundé' => [3.8480, 11.5021],
            'buea' => [4.1550, 9.2417],
            'limbe' => [4.0242, 9.2149],
            'bamenda' => [5.9631, 10.1591],
            'bafoussam' => [5.4777, 10.4176],
            'kribi' => [2.9373, 9.9077],
            'garoua' => [9.3014, 13.3977],
            'maroua' => [10.5956, 14.3159],
            'bertoua' => [4.5773, 13.6846],
            'ebolowa' => [2.9000, 11.1500],
            'ngaoundere' => [7.3167, 13.5833],
            'kumba' => [4.6363, 9.4469],
            'lagos' => [6.5244, 3.3792],
            'abuja' => [9.0765, 7.3986],
            'accra' => [5.6037, -0.1870],
            'nairobi' => [-1.2921, 36.8219],
            'johannesburg' => [-26.2041, 28.0473],
            'cape town' => [-33.9249, 18.4241],
            'abidjan' => [5.3600, -4.0083],
            'dakar' => [14.7167, -17.4677],
            'austin' => [30.2672, -97.7431],
            'dallas' => [32.7767, -96.7970],
            'denver' => [39.7392, -104.9903],
            'seattle' => [47.6062, -122.3321],
            'chicago' => [41.8781, -87.6298],
            'san diego' => [32.7157, -117.1611],
            'boston' => [42.3601, -71.0589],
            'new york' => [40.7128, -74.0060],
            'london' => [51.5072, -0.1276],
            'paris' => [48.8566, 2.3522],
        ];

        $query = trim(implode(', ', array_filter([$address, $city, $country])));
        if ($address !== null && trim($address) !== '' && $query !== '' && ! app()->runningUnitTests()) {
            $cacheKey = 'geocode:'.md5(Str::lower($query));
            $geocoded = Cache::remember($cacheKey, 604800, function () use ($query): ?array {
                try {
                    $response = Http::timeout(3)
                        ->withHeaders(['User-Agent' => 'GoldendoodleRehomingApp/1.0'])
                        ->get('https://nominatim.openstreetmap.org/search', [
                            'q' => $query,
                            'format' => 'json',
                            'limit' => 1,
                        ]);

                    if ($response->successful()) {
                        $first = $response->json()[0] ?? null;
                        if ($first && isset($first['lat'], $first['lon'])) {
                            return [
                                'latitude' => round((float) $first['lat'], 6),
                                'longitude' => round((float) $first['lon'], 6),
                            ];
                        }
                    }
                } catch (\Throwable) {
                    // Fall back safely to known city coordinates when geocoder is unreachable
                }

                return null;
            });

            if (is_array($geocoded)) {
                return $geocoded;
            }
        }

        foreach ($knownCities as $name => [$cityLat, $cityLng]) {
            if ($haystack !== '' && str_contains($haystack, $name)) {
                return [
                    'latitude' => $cityLat,
                    'longitude' => $cityLng,
                ];
            }
        }

        if ($query !== '') {
            $cacheKey = 'geocode:'.md5(Str::lower($query));
            $geocoded = Cache::remember($cacheKey, 604800, function () use ($query): ?array {
                try {
                    $response = Http::timeout(3)
                        ->withHeaders(['User-Agent' => 'GoldendoodleRehomingApp/1.0'])
                        ->get('https://nominatim.openstreetmap.org/search', [
                            'q' => $query,
                            'format' => 'json',
                            'limit' => 1,
                        ]);

                    if ($response->successful()) {
                        $first = $response->json()[0] ?? null;
                        if ($first && isset($first['lat'], $first['lon'])) {
                            return [
                                'latitude' => round((float) $first['lat'], 6),
                                'longitude' => round((float) $first['lon'], 6),
                            ];
                        }
                    }
                } catch (\Throwable) {
                    // Fall back safely when geocoder is unreachable
                }

                return null;
            });

            if (is_array($geocoded)) {
                return $geocoded;
            }
        }

        return [
            'latitude' => 4.0511,
            'longitude' => 9.7679,
        ];
    }

    /**
     * Return live available dogs payload for interactive maps.
     */
    public function mapDogs(): JsonResponse
    {
        $dogs = $this->cachedMapDogs()->map(fn (Dog $dog): array => [
            'id' => $dog->id,
            'name' => $dog->name,
            'breed' => $dog->breed,
            'age' => $dog->age,
            'city' => $dog->city,
            'country' => $dog->country,
            'address' => $dog->address,
            'status' => $dog->status,
            'latitude' => $dog->latitude,
            'longitude' => $dog->longitude,
            'image' => $dog->image,
            'adoption_fee' => $dog->adoption_fee,
            'provider_name' => $dog->provider_name,
        ])->values()->all();

        return response()->json([
            'dogs' => $dogs,
            'synced_at' => now()->toIso8601String(),
        ]);
    }

    /**
     * Ensure the authenticated provider owns the given dog or is an admin.
     */
    private function ensureProviderOwnsDog(User $user, Dog $dog): void
    {
        $ownsDog = $user->isAdmin()
            || $dog->user_id === $user->id
            || $dog->provider_name === $user->name;

        if (! $ownsDog) {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Store a new dog listed by a Dog Provider.
     */
    public function providerStoreDog(Request $request): RedirectResponse|JsonResponse
    {
        $user = Auth::user();
        $validated = $this->validateDogPayload($request);
        $ageData = $this->resolveAgeAndCategory($validated);
        $media = $this->storeDogMedia($request, $validated);
        $coords = $this->resolveCoordinates(
            $validated['city'] ?? null,
            $validated['address'] ?? null,
            $validated['latitude'] ?? null,
            $validated['longitude'] ?? null,
            $validated['country'] ?? null
        );

        $dog = Dog::create([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'breed' => $validated['breed'],
            'gender' => $validated['gender'] ?? 'Male',
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'age' => $ageData['age'],
            'size' => $validated['size'] ?? 'Medium',
            'color' => $validated['color'] ?? null,
            'weight' => $validated['weight'] ?? null,
            'category' => $ageData['category'],
            'city' => $validated['city'],
            'country' => $validated['country'] ?? null,
            'address' => $validated['address'] ?? null,
            'latitude' => $coords['latitude'],
            'longitude' => $coords['longitude'],
            'image' => $media['image'],
            'photos' => $media['photos'],
            'video_url' => $media['video_url'],
            'description' => $validated['description'],
            'status' => $validated['status'] ?? 'available',
            'adoption_fee' => $validated['adoption_fee'] ?? 250,
            'provider_name' => $user->name,
            'provider_type' => 'shelter',
            'vaccinated' => $request->boolean('vaccinated'),
            'dewormed' => $request->boolean('dewormed'),
            'microchipped' => $request->boolean('microchipped'),
            'neutered' => $request->boolean('neutered'),
            'medical_conditions' => $validated['medical_conditions'] ?? null,
        ]);

        ActivityLog::record($user, 'dog_created', 'dogs', "{$user->name} added new dog listing '{$dog->name}' ({$dog->formattedCode()}).", Dog::class, $dog->id);
        if ($dog->status === 'available') {
            UserNotification::notifyDogAvailable($dog, $user, true);
        }
        $this->clearDashboardCaches();

        if ($request->expectsJson()) {
            return response()->json(['saved' => true, 'dog' => $dog], 201);
        }

        return redirect()->route('provider.dogs')
            ->with('success', "Dog '{$validated['name']}' has been added!");
    }

    /**
     * Update an existing dog listed by a Dog Provider.
     */
    public function providerUpdateDog(Request $request, Dog $dog): RedirectResponse|JsonResponse
    {
        $user = Auth::user();
        $this->ensureProviderOwnsDog($user, $dog);

        $validated = $this->validateDogPayload($request);
        $ageData = $this->resolveAgeAndCategory($validated, $dog);
        $media = $this->storeDogMedia($request, $validated, $dog);
        $cityChanged = Str::lower(trim((string) $validated['city'])) !== Str::lower(trim((string) $dog->city))
            || Str::lower(trim((string) ($validated['country'] ?? ''))) !== Str::lower(trim((string) ($dog->country ?? '')));
        $coords = ($cityChanged || is_numeric($validated['latitude'] ?? null) || ! $dog->latitude || ! $dog->longitude)
            ? $this->resolveCoordinates(
                $validated['city'] ?? null,
                $validated['address'] ?? $dog->address,
                $validated['latitude'] ?? null,
                $validated['longitude'] ?? null,
                $validated['country'] ?? $dog->country
            )
            : ['latitude' => $dog->latitude, 'longitude' => $dog->longitude];

        $previousStatus = $dog->status;
        $dog->update([
            'name' => $validated['name'],
            'breed' => $validated['breed'],
            'gender' => $validated['gender'] ?? $dog->gender ?? 'Male',
            'date_of_birth' => $validated['date_of_birth'] ?? $dog->date_of_birth,
            'age' => $ageData['age'],
            'size' => $validated['size'] ?? $dog->size ?? 'Medium',
            'color' => $validated['color'] ?? $dog->color,
            'weight' => $validated['weight'] ?? $dog->weight,
            'category' => $ageData['category'],
            'city' => $validated['city'],
            'country' => $validated['country'] ?? $dog->country,
            'address' => $validated['address'] ?? $dog->address,
            'latitude' => $coords['latitude'],
            'longitude' => $coords['longitude'],
            'status' => $validated['status'] ?? $dog->status,
            'adoption_fee' => $validated['adoption_fee'] ?? $dog->adoption_fee ?? 250,
            'image' => $media['image'],
            'photos' => $media['photos'],
            'video_url' => $media['video_url'],
            'description' => $validated['description'],
            'vaccinated' => $request->boolean('vaccinated'),
            'dewormed' => $request->boolean('dewormed'),
            'microchipped' => $request->boolean('microchipped'),
            'neutered' => $request->boolean('neutered'),
            'medical_conditions' => $validated['medical_conditions'] ?? $dog->medical_conditions,
        ]);

        ActivityLog::record($user, 'dog_updated', 'dogs', "{$user->name} updated dog listing '{$dog->name}' ({$dog->formattedCode()}).", Dog::class, $dog->id);
        if ($previousStatus !== 'available' && $dog->status === 'available') {
            UserNotification::notifyDogAvailable($dog, $user, false);
        }
        $this->clearDashboardCaches();

        if ($request->expectsJson()) {
            return response()->json(['saved' => true, 'dog' => $dog]);
        }

        return redirect()->route('provider.dogs')
            ->with('success', "Dog '{$dog->name}' has been updated!");
    }

    /**
     * Delete a dog listing atomically and record an activity log entry.
     */
    private function performDogDeletion(User $actor, int $dogId, bool $requireOwnership): string
    {
        if (DB::getDriverName() === 'pgsql') {
            $deleted = $requireOwnership && ! $actor->isAdmin()
                ? DB::selectOne(
                    'DELETE FROM dogs WHERE id = ? AND (user_id = ? OR provider_name = ?) RETURNING id, name',
                    [$dogId, $actor->id, $actor->name]
                )
                : DB::selectOne(
                    'DELETE FROM dogs WHERE id = ? RETURNING id, name',
                    [$dogId]
                );

            if (! $deleted) {
                if ($requireOwnership && Dog::whereKey($dogId)->exists()) {
                    abort(403, 'Unauthorized action.');
                }

                abort(404);
            }

            $name = (string) $deleted->name;
        } else {
            $dog = Dog::findOrFail($dogId);
            if ($requireOwnership) {
                $this->ensureProviderOwnsDog($actor, $dog);
            }
            $name = $dog->name;
            $dog->delete();
        }

        $dogCode = sprintf('DOG-%04d', $dogId);
        ActivityLog::record(
            $actor,
            'dog_deleted',
            'dogs',
            "{$actor->name} deleted dog listing '{$name}' ({$dogCode}).",
            Dog::class,
            $dogId
        );
        $this->clearDashboardCaches();

        return $name;
    }

    /**
     * Delete a dog listed by a Dog Provider.
     */
    public function providerDeleteDog(Request $request, int $dog): RedirectResponse|JsonResponse
    {
        $user = Auth::user();
        $name = $this->performDogDeletion($user, $dog, true);

        if ($request->expectsJson()) {
            return response()->json(['deleted' => true, 'id' => $dog, 'name' => $name]);
        }

        return redirect()->route('provider.dogs')
            ->with('success', "Dog '{$name}' has been deleted.");
    }

    /**
     * Update dog state/status from provider dashboard.
     */
    public function providerUpdateDogStatus(Request $request, Dog $dog): RedirectResponse
    {
        $user = Auth::user();
        $this->ensureProviderOwnsDog($user, $dog);

        $validated = $request->validate([
            'status' => ['required', 'in:available,pending,rehomed'],
        ]);

        $previousStatus = $dog->status;
        $dog->update(['status' => $validated['status']]);
        ActivityLog::record($user, 'dog_status_updated', 'dogs', "{$user->name} changed status of '{$dog->name}' ({$dog->formattedCode()}) to {$validated['status']}.", Dog::class, $dog->id);
        if ($previousStatus !== 'available' && $dog->status === 'available') {
            UserNotification::notifyDogAvailable($dog, $user, false);
        }
        $this->clearDashboardCaches();

        return redirect()->back()->with('success', "Status for {$dog->name} updated to {$validated['status']}.");
    }

    /**
     * Apply an application decision, synchronize dog status, record activity, and bust caches.
     */
    private function applyApplicationDecision(Request $request, AdoptionApplication $application, User $actor): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,under_review,approved,rejected,declined,completed'],
            'provider_notes' => ['nullable', 'string', 'max:1000'],
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $newStatus = $validated['status'] === 'declined' ? 'rejected' : $validated['status'];
        $application->loadMissing(['dog', 'payment']);

        if ($newStatus === 'completed' && ! $application->isPaid()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Payment must be confirmed before marking handover as completed.',
                ], 422);
            }

            return redirect()->back()->with('error', 'Payment must be confirmed before marking handover as completed.');
        }

        $application->update([
            'status' => $newStatus,
            'provider_notes' => $validated['provider_notes'] ?? $application->provider_notes,
            'rejection_reason' => $newStatus === 'rejected'
                ? ($validated['rejection_reason'] ?? $validated['provider_notes'] ?? $application->rejection_reason)
                : $application->rejection_reason,
        ]);

        $dog = $application->dog;
        $dogStateNote = '';

        if ($dog) {
            if ($newStatus === 'completed') {
                $dog->update(['status' => 'rehomed']);
                $dogStateNote = " Dog '{$dog->name}' is now Rehomed.";
            } elseif ($newStatus === 'approved' && $dog->status === 'available') {
                $dog->update(['status' => 'pending']);
                $dogStateNote = " Dog '{$dog->name}' moved to Pending.";
            } elseif ($newStatus === 'rejected' && $dog->status === 'pending') {
                $hasActiveApp = AdoptionApplication::where('dog_id', $dog->id)
                    ->where('id', '!=', $application->id)
                    ->where('status', 'approved')
                    ->exists();
                if (! $hasActiveApp) {
                    $dog->update(['status' => 'available']);
                    $dogStateNote = " Dog '{$dog->name}' returned to Available.";
                }
            }
        }

        $applicantName = $application->full_name ?? $application->applicant_name ?? 'Applicant';
        $statusLabel = match ($newStatus) {
            'approved' => 'Approved',
            'under_review' => 'Under Review',
            'completed' => 'Completed',
            'rejected' => 'Rejected',
            default => 'Pending Review',
        };

        ActivityLog::record(
            $actor,
            'application_updated',
            'applications',
            "{$actor->name} marked {$application->formattedCode()} ({$applicantName} for ".($dog?->name ?? 'Dog').") as {$statusLabel}.{$dogStateNote}",
            AdoptionApplication::class,
            $application->id
        );
        UserNotification::notifyApplicationDecision($application, $statusLabel, $dogStateNote);
        $this->clearDashboardCaches();

        if ($request->expectsJson()) {
            $isPaid = $application->isPaid();

            return response()->json([
                'updated' => true,
                'id' => $application->id,
                'status' => $newStatus,
                'status_label' => $statusLabel,
                'is_paid' => $isPaid,
                'rejection_reason' => $application->rejection_reason ?? $application->provider_notes ?? '',
            ]);
        }

        return redirect()->back()->with('success', "Application {$application->formattedCode()} updated to {$statusLabel}.{$dogStateNote}");
    }

    /**
     * Build weekly and monthly platform activity counts for Admin Home charts.
     *
     * @return array{weekly: list<array<string, mixed>>, monthly: list<array<string, mixed>>}
     */
    private function buildAdminActivitySeries(): array
    {
        $cutoff = now()->subMonths(5)->startOfMonth()->toDateTimeString();

        $rows = DB::select(
            "SELECT 'dogs' AS kind, created_at FROM dogs WHERE created_at >= ?
             UNION ALL
             SELECT 'applications' AS kind, created_at FROM adoption_applications WHERE created_at >= ?
             UNION ALL
             SELECT 'users' AS kind, created_at FROM users WHERE created_at >= ?
             UNION ALL
             SELECT 'events' AS kind, created_at FROM activity_logs WHERE created_at >= ?",
            [$cutoff, $cutoff, $cutoff, $cutoff]
        );

        $grouped = [
            'dogs' => [],
            'applications' => [],
            'users' => [],
            'events' => [],
        ];

        foreach ($rows as $row) {
            if (! empty($row->created_at)) {
                $grouped[$row->kind][] = Carbon::parse($row->created_at);
            }
        }

        $dogDates = collect($grouped['dogs']);
        $appDates = collect($grouped['applications']);
        $userDates = collect($grouped['users']);
        $logDates = collect($grouped['events']);

        $bucketSummary = function (int $dogs, int $apps, int $users, int $events): string {
            return "{$apps} ".($apps === 1 ? 'application' : 'applications')
                ." · {$dogs} ".($dogs === 1 ? 'dog' : 'dogs')
                ." · {$users} ".($users === 1 ? 'user' : 'users')
                ." · {$events} ".($events === 1 ? 'event' : 'events');
        };

        $weekly = [];
        for ($i = 5; $i >= 0; $i--) {
            $start = now()->startOfWeek()->subWeeks($i);
            $end = (clone $start)->endOfWeek();

            $d = $dogDates->filter(fn ($dt): bool => $dt && $dt->between($start, $end))->count();
            $a = $appDates->filter(fn ($dt): bool => $dt && $dt->between($start, $end))->count();
            $u = $userDates->filter(fn ($dt): bool => $dt && $dt->between($start, $end))->count();
            $l = $logDates->filter(fn ($dt): bool => $dt && $dt->between($start, $end))->count();

            $weekly[] = [
                'label' => $start->format('M d'),
                'range' => $start->format('M d').' – '.$end->format('M d'),
                'dogs' => $d,
                'applications' => $a,
                'users' => $u,
                'events' => $l,
                'total' => $d + $a + $u + $l,
                'summary' => $bucketSummary($d, $a, $u, $l),
            ];
        }

        $monthly = [];
        for ($i = 5; $i >= 0; $i--) {
            $start = now()->startOfMonth()->subMonths($i);
            $end = (clone $start)->endOfMonth();

            $d = $dogDates->filter(fn ($dt): bool => $dt && $dt->between($start, $end))->count();
            $a = $appDates->filter(fn ($dt): bool => $dt && $dt->between($start, $end))->count();
            $u = $userDates->filter(fn ($dt): bool => $dt && $dt->between($start, $end))->count();
            $l = $logDates->filter(fn ($dt): bool => $dt && $dt->between($start, $end))->count();

            $monthly[] = [
                'label' => $start->format('M'),
                'range' => $start->format('F Y'),
                'dogs' => $d,
                'applications' => $a,
                'users' => $u,
                'events' => $l,
                'total' => $d + $a + $u + $l,
                'summary' => $bucketSummary($d, $a, $u, $l),
            ];
        }

        return ['weekly' => $weekly, 'monthly' => $monthly];
    }

    /**
     * Update adoption application state from provider dashboard.
     */
    public function providerUpdateApplication(Request $request, AdoptionApplication $application): RedirectResponse|JsonResponse
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        return $this->applyApplicationDecision($request, $application, $user);
    }

    /**
     * Send payment account details to the client for their chosen payment method.
     */
    public function providerSendPaymentAccount(Request $request, AdoptionApplication $application): RedirectResponse
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $application->loadMissing(['dog', 'payment']);
        if ($application->dog) {
            $this->ensureProviderOwnsDog($user, $application->dog);
        }

        if ($application->status !== 'approved' || $application->isPaid()) {
            return redirect()->back()->with('error', 'Payment account details can only be sent for approved unpaid applications.');
        }

        $validated = $request->validate([
            'payment_method' => ['nullable', 'string', 'in:PayPal,Apple Pay,Chime,Cash App'],
            'payment_account_details' => ['required', 'string', 'max:255'],
            'provider_instructions' => ['nullable', 'string', 'max:1000'],
        ]);

        $method = $validated['payment_method'] ?? ($application->payment?->payment_method ?? 'PayPal');
        $fee = (int) ($application->dog?->adoption_fee ?? $application->payment?->amount ?? 250);

        $payment = Payment::updateOrCreate(
            ['adoption_application_id' => $application->id],
            [
                'user_id' => $application->user_id,
                'dog_id' => $application->dog_id,
                'amount' => $fee,
                'payment_method' => $method,
                'payment_account_details' => trim($validated['payment_account_details']),
                'provider_instructions' => isset($validated['provider_instructions']) ? trim((string) $validated['provider_instructions']) : null,
                'account_sent_at' => now(),
                'status' => 'account_sent',
            ]
        );

        ActivityLog::record(
            $user,
            'payment_account_sent',
            'payments',
            "{$user->name} sent {$method} payment account details ({$payment->payment_account_details}) for {$application->formattedCode()}.",
            Payment::class,
            $payment->id
        );
        UserNotification::notifyPaymentAccountSent($application, $payment);
        $this->clearDashboardCaches();

        return redirect()->back()->with('success', "Payment account details for {$method} sent to the client!");
    }

    /**
     * Confirm that payment has been received and mark dog as Rehomed.
     */
    public function providerConfirmPayment(Request $request, AdoptionApplication $application): RedirectResponse
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $application->loadMissing(['dog', 'payment']);
        if ($application->dog) {
            $this->ensureProviderOwnsDog($user, $application->dog);
        }

        if ($application->isPaid()) {
            return redirect()->back()->with('info', "Payment for {$application->formattedCode()} is already confirmed.");
        }

        if (! in_array($application->status, ['approved', 'completed'], true)) {
            return redirect()->back()->with('error', 'Approve the application before confirming payment receipt.');
        }

        $fee = (int) ($application->dog?->adoption_fee ?? $application->payment?->amount ?? 250);
        $method = $application->payment?->payment_method ?? 'PayPal';
        $reference = $application->payment?->transaction_reference ?: 'PAY-'.strtoupper(Str::random(8));

        $payment = Payment::updateOrCreate(
            ['adoption_application_id' => $application->id],
            [
                'user_id' => $application->user_id,
                'dog_id' => $application->dog_id,
                'amount' => $fee,
                'payment_method' => $method,
                'transaction_reference' => $reference,
                'status' => 'paid',
                'paid_at' => now(),
            ]
        );

        $application->update(['status' => 'completed']);
        $dogName = $application->dog?->name ?? 'Dog';
        if ($application->dog) {
            $application->dog->update(['status' => 'rehomed']);
        }

        ActivityLog::record(
            $user,
            'payment_confirmed',
            'payments',
            "{$user->name} confirmed receipt of $".number_format($fee)." via {$method} ({$reference}) for {$application->formattedCode()}. Dog '{$dogName}' is now Rehomed.",
            Payment::class,
            $payment->id
        );
        UserNotification::notifyPaymentCompleted($application, $fee, $method, $reference);

        if ($application->user_id) {
            UserNotification::notifyUsers(
                [$application->user_id],
                'payment_confirmed',
                "Payment confirmed for {$dogName}",
                'Your $'.number_format($fee)." {$method} payment for {$application->formattedCode()} was confirmed! {$dogName} is now reserved/rehomed for you.",
                route('client.adoption', [], false),
                $application->dog_id,
                $application->id
            );
        }

        $this->clearDashboardCaches();

        return redirect()->back()->with('success', "Payment confirmed! {$dogName} is now marked Rehomed.");
    }

    /**
     * Render a tabbed Admin Dashboard screen sharing sidebar navigation.
     */
    private function renderAdminTab(string $activeTab): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->isAdmin()) {
            return redirect()->route('client.dashboard')->with('error', 'Administrator access required.');
        }

        $ver = $this->dataVersion();
        $verDogs = $this->scopeVersion('ver_dogs');
        $verUsers = $this->scopeVersion('ver_users');
        $verApps = $this->scopeVersion('ver_apps');
        $verAct = $this->scopeVersion('ver_activity');
        $verAppsGraph = "{$verApps}_{$verDogs}_{$verUsers}";

        $counts = Cache::remember("admin_counts_v{$ver}", self::CACHE_TTL_SECONDS, static function (): array {
            $countRow = DB::selectOne(
                "SELECT
                    (SELECT COUNT(*) FROM dogs) AS total_dogs,
                    (SELECT COUNT(*) FROM users WHERE role = 'client') AS total_clients,
                    (SELECT COUNT(*) FROM users WHERE role = 'provider') AS total_providers,
                    (SELECT COUNT(*) FROM users WHERE role = 'admin') AS total_admins,
                    (SELECT COUNT(*) FROM users WHERE role IN ('client', 'provider')) AS total_users,
                    (SELECT COUNT(*) FROM adoption_applications) AS total_applications,
                    (SELECT COUNT(*) FROM adoption_applications WHERE status IN ('pending', 'under_review')) AS pending_applications,
                    (SELECT COUNT(*) FROM activity_logs) AS total_logs"
            );

            return [
                'totalDogs' => (int) ($countRow->total_dogs ?? 0),
                'totalClients' => (int) ($countRow->total_clients ?? 0),
                'totalProviders' => (int) ($countRow->total_providers ?? 0),
                'totalAdmins' => (int) ($countRow->total_admins ?? 0),
                'totalUsers' => (int) ($countRow->total_users ?? 0),
                'totalApplications' => (int) ($countRow->total_applications ?? 0),
                'pendingApplications' => (int) ($countRow->pending_applications ?? 0),
                'totalLogs' => (int) ($countRow->total_logs ?? 0),
            ];
        });

        $dogs = $activeTab === 'dogs'
            ? Dog::hydrate(Cache::remember(
                "admin_dogs_v{$verDogs}",
                self::CACHE_TTL_SECONDS,
                fn (): array => Dog::latest()->get()->map(fn (Dog $dog): array => $dog->getAttributes())->all()
            ))
            : collect();

        $users = $activeTab === 'users'
            ? User::hydrate(Cache::remember(
                "admin_users_v{$verUsers}",
                self::CACHE_TTL_SECONDS,
                fn (): array => User::latest()->get()->map(fn (User $account): array => $account->getAttributes())->all()
            ))
            : collect();

        $applications = match ($activeTab) {
            'applications' => $this->hydrateApplications(Cache::remember(
                "admin_apps_v{$verAppsGraph}",
                self::CACHE_TTL_SECONDS,
                fn (): array => $this->fetchDehydratedApplications()
            )),
            'notifications' => $this->hydrateApplications(Cache::remember(
                "admin_notif_apps_v{$verAppsGraph}",
                self::CACHE_TTL_SECONDS,
                fn (): array => $this->fetchDehydratedApplications(null, null, 50)
            )),
            default => collect(),
        };

        $logs = match ($activeTab) {
            'logs' => ActivityLog::hydrate(Cache::remember(
                "admin_logs_v{$verAct}",
                self::CACHE_TTL_SECONDS,
                fn (): array => ActivityLog::latest()->limit(200)->get()
                    ->map(fn (ActivityLog $log): array => $log->getAttributes())
                    ->all()
            )),
            'notifications' => ActivityLog::hydrate(Cache::remember(
                "admin_notif_logs_v{$verAct}",
                self::CACHE_TTL_SECONDS,
                fn (): array => ActivityLog::latest()->limit(40)->get()
                    ->map(fn (ActivityLog $log): array => $log->getAttributes())
                    ->all()
            )),
            default => collect(),
        };

        $activitySeries = $activeTab === 'home'
            ? Cache::remember("admin_chart_v{$ver}", self::CACHE_TTL_SECONDS, fn (): array => $this->buildAdminActivitySeries())
            : ['weekly' => [], 'monthly' => []];

        $notifData = $this->loadUserNotifications($user, $activeTab === 'notifications');
        $dbNotifications = $notifData['notifications'];
        $unreadNotificationsCount = $notifData['unreadCount'];

        $defaultDb = config('database.default');
        $isSupabaseConnected = false;
        $dbDriverName = DB::connection()->getDriverName();

        try {
            $isSupabaseConnected = str_contains($defaultDb, 'supabase') || str_contains($defaultDb, 'pgsql') || $dbDriverName === 'pgsql';
        } catch (\Throwable) {
            $isSupabaseConnected = false;
        }

        return view('dashboard.admin', array_merge($counts, [
            'user' => $user,
            'activeTab' => $activeTab,
            'dogs' => $dogs,
            'users' => $users,
            'applications' => $applications,
            'logs' => $logs,
            'dbNotifications' => $dbNotifications,
            'unreadNotificationsCount' => $unreadNotificationsCount,
            'activitySeries' => $activitySeries,
            'defaultDb' => $defaultDb,
            'isSupabaseConnected' => $isSupabaseConnected,
            'dbDriverName' => $dbDriverName,
        ]));
    }

    /**
     * Display the Admin Dashboard Home overview.
     */
    public function adminDashboard(): View|RedirectResponse
    {
        return $this->renderAdminTab('home');
    }

    /**
     * Display Admin Dogs management tab.
     */
    public function adminDogs(): View|RedirectResponse
    {
        return $this->renderAdminTab('dogs');
    }

    /**
     * Display Admin Users management tab.
     */
    public function adminUsers(): View|RedirectResponse
    {
        return $this->renderAdminTab('users');
    }

    /**
     * Display Admin Adoption Applications management tab.
     */
    public function adminApplications(): View|RedirectResponse
    {
        return $this->renderAdminTab('applications');
    }

    /**
     * Display Admin User Activity Logs tab.
     */
    public function adminLogs(): View|RedirectResponse
    {
        return $this->renderAdminTab('logs');
    }

    /**
     * Display Admin Notifications dashboard view.
     */
    public function adminNotifications(): View|RedirectResponse
    {
        return $this->renderAdminTab('notifications');
    }

    /**
     * Create a new platform user from Admin Dashboard.
     */
    public function adminStoreUser(Request $request): RedirectResponse
    {
        $admin = Auth::user();
        if (! $admin?->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:client,provider,admin'],
            'password' => ['required', 'string', 'min:8'],
            'phone_country_code' => ['nullable', 'string', 'max:10'],
            'phone' => ['nullable', 'string', 'max:40'],
            'city' => ['nullable', 'string', 'max:100'],
        ]);

        $rawPhone = trim((string) ($validated['phone'] ?? ''));
        $countryCode = trim((string) ($validated['phone_country_code'] ?? ''));
        $fullPhone = null;
        if ($rawPhone !== '') {
            $fullPhone = ($countryCode !== '' && ! str_starts_with($rawPhone, '+'))
                ? trim($countryCode.' '.$rawPhone)
                : $rawPhone;
        }

        $newUser = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'phone' => $fullPhone,
            'city' => $validated['city'] ?? null,
        ]);

        ActivityLog::record(
            $admin,
            'user_created',
            'users',
            "{$admin->name} created new {$newUser->role} user '{$newUser->name}' ({$newUser->email}).",
            User::class,
            $newUser->id
        );
        $this->clearDashboardCaches();

        return redirect()->back()->with('success', "User '{$newUser->name}' ({$newUser->role}) created successfully.");
    }

    /**
     * Update a user's role from Admin Dashboard.
     */
    public function adminUpdateUserRole(Request $request, User $user): RedirectResponse|JsonResponse
    {
        $admin = Auth::user();
        if (! $admin?->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'role' => ['required', 'in:client,provider,admin'],
        ]);

        $previousRole = $user->role;
        $user->update(['role' => $validated['role']]);
        ActivityLog::record(
            $admin,
            'user_role_updated',
            'users',
            "{$admin->name} changed role for {$user->name} from {$previousRole} to {$validated['role']}.",
            User::class,
            $user->id
        );
        $this->clearDashboardCaches();

        if ($request->expectsJson()) {
            return response()->json(['updated' => true, 'id' => $user->id, 'role' => $validated['role']]);
        }

        return redirect()->back()->with('success', "Role for {$user->name} updated to {$validated['role']}.");
    }

    /**
     * Delete a user from Admin Dashboard.
     */
    public function adminDeleteUser(Request $request, User $user): RedirectResponse|JsonResponse
    {
        $currentUser = Auth::user();

        if (! $currentUser?->isAdmin()) {
            abort(403);
        }

        if ($currentUser->id === $user->id) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'You cannot delete your own administrator account.'], 422);
            }

            return redirect()->back()->withErrors(['user' => 'You cannot delete your own administrator account.']);
        }

        $name = $user->name;
        $deletedId = $user->id;
        $user->delete();
        ActivityLog::record(
            $currentUser,
            'user_deleted',
            'users',
            "{$currentUser->name} removed user '{$name}' from the platform.",
            User::class,
            $deletedId
        );
        $this->clearDashboardCaches();

        if ($request->expectsJson()) {
            return response()->json(['deleted' => true, 'id' => $deletedId]);
        }

        return redirect()->back()->with('success', "User '{$name}' was removed from the database.");
    }

    /**
     * Update an adoption application status from Admin Dashboard.
     */
    public function adminUpdateApplication(Request $request, AdoptionApplication $application): RedirectResponse|JsonResponse
    {
        $admin = Auth::user();
        if (! $admin?->isAdmin()) {
            abort(403);
        }

        return $this->applyApplicationDecision($request, $application, $admin);
    }

    /**
     * Update any dog's details and status from the Admin Dashboard.
     */
    public function adminUpdateDog(Request $request, Dog $dog): RedirectResponse|JsonResponse
    {
        $admin = Auth::user();
        if (! $admin?->isAdmin()) {
            abort(403);
        }

        $validated = $this->validateDogPayload($request);
        $ageData = $this->resolveAgeAndCategory($validated, $dog);
        $media = $this->storeDogMedia($request, $validated, $dog);
        $cityChanged = Str::lower(trim((string) $validated['city'])) !== Str::lower(trim((string) $dog->city))
            || Str::lower(trim((string) ($validated['country'] ?? ''))) !== Str::lower(trim((string) ($dog->country ?? '')));
        $coords = ($cityChanged || is_numeric($validated['latitude'] ?? null) || ! $dog->latitude || ! $dog->longitude)
            ? $this->resolveCoordinates(
                $validated['city'] ?? null,
                $validated['address'] ?? $dog->address,
                $validated['latitude'] ?? null,
                $validated['longitude'] ?? null,
                $validated['country'] ?? $dog->country
            )
            : ['latitude' => $dog->latitude, 'longitude' => $dog->longitude];

        $previousStatus = $dog->status;
        $dog->update([
            'name' => $validated['name'],
            'breed' => $validated['breed'],
            'gender' => $validated['gender'] ?? $dog->gender ?? 'Male',
            'date_of_birth' => $validated['date_of_birth'] ?? $dog->date_of_birth,
            'age' => $ageData['age'],
            'size' => $validated['size'] ?? $dog->size ?? 'Medium',
            'color' => $validated['color'] ?? $dog->color,
            'weight' => $validated['weight'] ?? $dog->weight,
            'category' => $ageData['category'],
            'city' => $validated['city'],
            'country' => $validated['country'] ?? $dog->country,
            'address' => $validated['address'] ?? $dog->address,
            'latitude' => $coords['latitude'],
            'longitude' => $coords['longitude'],
            'status' => $validated['status'] ?? $dog->status,
            'adoption_fee' => $validated['adoption_fee'] ?? $dog->adoption_fee ?? 250,
            'image' => $media['image'],
            'photos' => $media['photos'],
            'video_url' => $media['video_url'],
            'description' => $validated['description'],
            'vaccinated' => $request->boolean('vaccinated'),
            'dewormed' => $request->boolean('dewormed'),
            'microchipped' => $request->boolean('microchipped'),
            'neutered' => $request->boolean('neutered'),
            'medical_conditions' => $validated['medical_conditions'] ?? $dog->medical_conditions,
        ]);

        ActivityLog::record($admin, 'dog_updated', 'dogs', "{$admin->name} modified dog '{$dog->name}' ({$dog->formattedCode()}).", Dog::class, $dog->id);
        if ($previousStatus !== 'available' && $dog->status === 'available') {
            UserNotification::notifyDogAvailable($dog, $admin, false);
        }
        $this->clearDashboardCaches();

        if ($request->expectsJson()) {
            return response()->json(['saved' => true, 'dog' => $dog]);
        }

        return redirect()->route('admin.dogs')
            ->with('success', "Dog '{$dog->name}' updated in the database!");
    }

    /**
     * Update a dog's status directly from Admin Dashboard.
     */
    public function adminUpdateDogStatus(Request $request, Dog $dog): RedirectResponse|JsonResponse
    {
        $admin = Auth::user();
        if (! $admin?->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:available,pending,rehomed'],
        ]);

        $previousStatus = $dog->status;
        $dog->update(['status' => $validated['status']]);
        ActivityLog::record($admin, 'dog_status_updated', 'dogs', "{$admin->name} changed status of '{$dog->name}' ({$dog->formattedCode()}) from {$previousStatus} to {$validated['status']}.", Dog::class, $dog->id);
        if ($previousStatus !== 'available' && $dog->status === 'available') {
            UserNotification::notifyDogAvailable($dog, $admin, false);
        }
        $this->clearDashboardCaches();

        if ($request->expectsJson()) {
            return response()->json(['updated' => true, 'id' => $dog->id, 'status' => $dog->status]);
        }

        return redirect()->back()->with('success', "Status for {$dog->name} updated to {$validated['status']}.");
    }

    /**
     * Mark a single database notification as read/dismissed for the authenticated user.
     */
    public function markNotificationRead(Request $request, UserNotification $notification): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        if (! $user || $notification->user_id !== $user->id) {
            abort(403);
        }

        if ($notification->read_at === null) {
            $notification->update(['read_at' => now()]);
        }

        if ($request->expectsJson()) {
            $unreadCount = UserNotification::where('user_id', $user->id)->whereNull('read_at')->count();

            return response()->json(['unread_count' => $unreadCount]);
        }

        return redirect()->back();
    }

    /**
     * Mark all database notifications as read for the authenticated user.
     */
    public function markAllNotificationsRead(Request $request): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        UserNotification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
        $this->clearDashboardCaches();

        if ($request->expectsJson()) {
            return response()->json(['unread_count' => 0]);
        }

        return redirect()->back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Return live unread notification count directly from the database.
     */
    public function unreadNotificationCount(): JsonResponse
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $notifData = $this->loadUserNotifications($user);

        return response()->json([
            'unread_count' => $notifData['unreadCount'],
        ]);
    }

    /**
     * Delete a dog from Admin Dashboard.
     */
    public function adminDeleteDog(Request $request, int $dog): RedirectResponse|JsonResponse
    {
        $admin = Auth::user();
        if (! $admin?->isAdmin()) {
            abort(403);
        }

        $name = $this->performDogDeletion($admin, $dog, false);

        if ($request->expectsJson()) {
            return response()->json(['deleted' => true, 'id' => $dog, 'name' => $name]);
        }

        return redirect()->back()->with('success', "Dog '{$name}' was removed from the database.");
    }
}

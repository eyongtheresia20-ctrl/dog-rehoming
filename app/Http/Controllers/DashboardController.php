<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdoptionApplication;
use App\Models\Concerns\HasAutoIncrementId;
use App\Models\Dog;
use App\Models\Payment;
use App\Models\ProviderInvite;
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
use MongoDB\BSON\UTCDateTime;

class DashboardController extends Controller
{
    private const CACHE_TTL_SECONDS = 600;

    /**
     * Render the public landing page with warm versioned caching.
     */
    public function home(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $category = $request->string('category')->trim()->toString();
        if (! in_array($category, ['puppy', 'young', 'adult'], true)) {
            $category = 'all';
        }

        $verDogs = $this->scopeVersion('ver_dogs');
        $verUsers = $this->scopeVersion('ver_users');
        $cachedHome = Cache::remember("home_payload_v{$verDogs}_{$verUsers}", self::CACHE_TTL_SECONDS, static function (): array {
            $allRows = Dog::whereIn('status', ['available', 'pending', 'rehomed'])
                ->latest()
                ->get([
                    '_id', 'name', 'breed', 'gender', 'age', 'size', 'color', 'weight',
                    'date_of_birth', 'category', 'city', 'country', 'address', 'latitude', 'longitude',
                    'image', 'photos', 'video_url', 'adoption_fee', 'provider_name',
                    'description', 'vaccinated', 'dewormed', 'neutered', 'microchipped',
                    'medical_conditions', 'status',
                ])
                ->map(fn (Dog $dog): array => HasAutoIncrementId::cacheableAttributes($dog))
                ->all();

            $statusPriority = ['available' => 0, 'pending' => 1, 'rehomed' => 2];
            usort($allRows, static function (array $a, array $b) use ($statusPriority): int {
                $pa = $statusPriority[$a['status'] ?? 'rehomed'] ?? 3;
                $pb = $statusPriority[$b['status'] ?? 'rehomed'] ?? 3;

                return $pa <=> $pb;
            });

            $mapRows = [];
            $rehomedCount = 0;
            $availableCount = 0;
            $providers = [];

            foreach ($allRows as $row) {
                $status = $row['status'] ?? '';
                if (in_array($status, ['available', 'pending'], true)) {
                    $mapRows[] = $row;
                }
                if ($status === 'rehomed') {
                    $rehomedCount++;
                } elseif ($status === 'available') {
                    $availableCount++;
                }
                if (! empty($row['provider_name'])) {
                    $providers[$row['provider_name']] = true;
                }
            }

            $usersCount = User::whereIn('role', ['client', 'provider'])->count();

            return [
                'rows' => $allRows,
                'map_rows' => $mapRows,
                'total_count' => count($allRows),
                'rehomed_count' => $rehomedCount,
                'available_count' => $availableCount,
                'shelter_count' => count($providers),
                'users_count' => $usersCount,
            ];
        });

        $allAvailableRows = $cachedHome['rows'];
        $allMapRows = $cachedHome['map_rows'] ?? $allAvailableRows;
        $totalCount = $cachedHome['total_count'];
        $rehomedCount = $cachedHome['rehomed_count'];
        $availableCount = $cachedHome['available_count'];
        $shelterCount = $cachedHome['shelter_count'];
        $usersCount = $cachedHome['users_count'];
        $successRate = $totalCount > 0 ? round(($rehomedCount / $totalCount) * 100, 1) : 99.4;

        $dogs = Dog::hydrate($allAvailableRows)->take(6)->values();
        $mapDogs = Dog::hydrate($allMapRows);

        return view('welcome', [
            'dogs' => $dogs,
            'mapDogs' => $mapDogs,
            'rehomedCount' => $rehomedCount,
            'availableCount' => $availableCount,
            'shelterCount' => $shelterCount,
            'usersCount' => $usersCount,
            'totalCount' => $totalCount,
            'successRate' => $successRate,
            'search' => $search,
            'category' => $category,
        ]);
    }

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
            'app' => HasAutoIncrementId::cacheableAttributes($app),
            'dog' => $app->relationLoaded('dog') && $app->dog ? HasAutoIncrementId::cacheableAttributes($app->dog) : null,
            'user' => $app->relationLoaded('user') && $app->user ? HasAutoIncrementId::cacheableAttributes($app->user) : null,
            'payment' => $app->relationLoaded('payment') && $app->payment ? HasAutoIncrementId::cacheableAttributes($app->payment) : null,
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
     * Fetch applications + dog, applicant user, and payment via MongoDB eager loading.
     *
     * @return list<array<string, mixed>>
     */
    private function fetchDehydratedApplications(?int $clientUserId = null, ?User $providerUser = null, ?int $limit = null): array
    {
        $query = AdoptionApplication::with(['dog', 'user', 'payment'])->latest();

        if ($clientUserId !== null) {
            $query->where('user_id', (int) $clientUserId)
                ->whereNull('client_deleted_at');
        }

        if ($providerUser !== null && ! $providerUser->isAdmin()) {
            $providerDogIds = Dog::withTrashed()
                ->where(function ($q) use ($providerUser): void {
                    $q->where('user_id', (int) $providerUser->id)
                        ->orWhere(function ($legacy) use ($providerUser): void {
                            $legacy->whereNull('user_id')
                                ->where('provider_name', $providerUser->name);
                        });
                })
                ->get(['_id'])
                ->map(static fn (Dog $dog): int => (int) $dog->id)
                ->all();

            if ($providerDogIds === []) {
                return [];
            }

            $query->whereIn('dog_id', $providerDogIds)
                ->whereNull('provider_deleted_at');
        }

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $this->dehydrateApplications($query->get());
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
                ->map(fn (Dog $dog): array => HasAutoIncrementId::cacheableAttributes($dog))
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
                    '_id', 'name', 'breed', 'age', 'city', 'country', 'address',
                    'latitude', 'longitude', 'image', 'adoption_fee', 'provider_name', 'status',
                ])
                ->map(fn (Dog $dog): array => HasAutoIncrementId::cacheableAttributes($dog))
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
            static fn (): array => UserNotification::with(['dog', 'application'])
                ->where('user_id', (int) $user->id)
                ->latest()
                ->limit(50)
                ->get()
                ->map(static fn (UserNotification $notif): array => [
                    'notif' => HasAutoIncrementId::cacheableAttributes($notif),
                    'dog' => $notif->dog ? HasAutoIncrementId::cacheableAttributes($notif->dog) : null,
                    'application' => $notif->application ? HasAutoIncrementId::cacheableAttributes($notif->application) : null,
                ])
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
            fn (): array => Dog::latest()
                ->get()
                ->sortBy(static fn (Dog $dog): int => match ($dog->status) {
                    'available' => 0,
                    'pending' => 1,
                    default => 2,
                })
                ->values()
                ->map(fn (Dog $dog): array => HasAutoIncrementId::cacheableAttributes($dog))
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
        ActivityLog::record($user, 'notifications_viewed', 'notifications', "{$user->name} opened Notifications.");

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

        $ipAddress = $request->ip();
        defer(static function () use ($user, $ipAddress): void {
            ActivityLog::record($user, 'profile_updated', 'profile', "{$user->name} updated client profile details.", User::class, $user->id, [], $ipAddress);
        });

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
                    ->orWhere(function ($legacy) use ($user): void {
                        $legacy->whereNull('user_id')
                            ->where('provider_name', $user->name);
                    });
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
                $providerDogs = (clone $dogsQuery)->get(['_id', 'status']);
                $allProviderDogIds = (clone $dogsQuery)->withTrashed()
                    ->get(['_id'])
                    ->map(static fn (Dog $dog): int => (int) $dog->id)
                    ->all();
                $appStatuses = $allProviderDogIds !== []
                    ? AdoptionApplication::whereIn('dog_id', $allProviderDogIds)
                        ->whereNull('provider_deleted_at')
                        ->pluck('status')
                    : collect();

                return [
                    'totalDogsCount' => $providerDogs->count(),
                    'availableDogsCount' => $providerDogs->where('status', 'available')->count(),
                    'pendingDogsCount' => $providerDogs->where('status', 'pending')->count(),
                    'rehomedDogsCount' => $providerDogs->where('status', 'rehomed')->count(),
                    'pendingAppsCount' => $appStatuses->filter(static fn ($s): bool => $s === 'pending')->count(),
                    'underReviewAppsCount' => $appStatuses->filter(static fn ($s): bool => $s === 'under_review')->count(),
                    'approvedAppsCount' => $appStatuses->filter(static fn ($s): bool => $s === 'approved')->count(),
                    'rejectedAppsCount' => $appStatuses->filter(static fn ($s): bool => in_array($s, ['rejected', 'declined'], true))->count(),
                    'completedAppsCount' => $appStatuses->filter(static fn ($s): bool => $s === 'completed')->count(),
                ];
            });

            extract($stats);
        } elseif ($activeTab === 'dogs') {
            $searchKey = md5((string) $search);
            $dogRows = Cache::remember(
                "provider_dogs_v{$verDogs}_u{$user->id}_s{$searchKey}",
                self::CACHE_TTL_SECONDS,
                fn (): array => (clone $dogsQuery)->searchTerm($search)->latest()->get()
                    ->map(fn (Dog $dog): array => HasAutoIncrementId::cacheableAttributes($dog))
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

        if ($user->isProvider() && $activeTab === 'notifications') {
            ActivityLog::record(
                $user,
                'notifications_viewed',
                'notifications',
                "{$user->name} opened Notifications."
            );
        }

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
        $ipAddress = $request->ip();
        defer(static function () use ($user, $ipAddress): void {
            ActivityLog::record($user, 'profile_updated', 'profile', "{$user->name} updated provider profile details.", User::class, $user->id, [], $ipAddress);
        });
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
            'simbock' => [3.8090, 11.4660],
            'mendong' => [3.8350, 11.4720],
            'biyem-assi' => [3.8380, 11.4910],
            'bastos' => [3.8906, 11.5142],
            'odza' => [3.7880, 11.5450],
            'nsam' => [3.8220, 11.5170],
            'ngousso' => [3.8910, 11.5490],
            'bonapriso' => [4.0270, 9.6980],
            'bonanjo' => [4.0430, 9.6870],
            'bonamoussadi' => [4.0880, 9.7400],
            'akwa' => [4.0510, 9.6980],
            'makepe' => [4.0720, 9.7420],
            'logpom' => [4.0790, 9.7610],
            'deido' => [4.0610, 9.7100],
            'molyko' => [4.1559, 9.2869],
            'douala' => [4.0511, 9.7679],
            'yaounde' => [3.8480, 11.5021],
            'yaoundé' => [3.8480, 11.5021],
            'buea' => [4.1550, 9.2417],
            'limbe' => [4.0242, 9.2149],
            'tiko' => [4.0750, 9.3600],
            'bamenda' => [5.9631, 10.1591],
            'bafoussam' => [5.4777, 10.4176],
            'kribi' => [2.9373, 9.9077],
            'edea' => [3.8000, 10.1333],
            'edéa' => [3.8000, 10.1333],
            'dschang' => [5.4439, 10.0533],
            'nkongsamba' => [4.9547, 9.9404],
            'foumban' => [5.7266, 10.8987],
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

        // Resolve known cities and neighborhoods instantaneously without blocking on external HTTP calls.
        foreach ($knownCities as $name => [$cityLat, $cityLng]) {
            if ($haystack !== '' && str_contains($haystack, $name)) {
                return [
                    'latitude' => $cityLat,
                    'longitude' => $cityLng,
                ];
            }
        }

        $query = trim(implode(', ', array_filter([$address, $city, $country])));
        if ($query !== '' && ! app()->runningUnitTests()) {
            $cacheKey = 'geocode:'.md5(Str::lower($query));
            $geocoded = Cache::remember($cacheKey, 604800, function () use ($query): ?array {
                try {
                    $response = Http::timeout(1.5)
                        ->connectTimeout(1)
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
     * Ensure the authenticated dog provider owns the given dog.
     * Administrators have read-only oversight and cannot mutate provider dogs.
     */
    private function ensureProviderOwnsDog(User $user, Dog $dog): void
    {
        if (! $user->isProvider()) {
            abort(403, 'Only the owning dog provider can modify or delete this listing.');
        }

        $ownsDog = $dog->user_id !== null
            ? (int) $dog->user_id === (int) $user->id
            : $dog->provider_name === $user->name;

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
        if (! $user || ! $user->isProvider()) {
            abort(403, 'Only dog providers can add dog listings.');
        }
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
     * Soft-delete a dog listing so it disappears from active spaces while remaining archived in the database.
     */
    private function performDogDeletion(User $actor, int $dogId, bool $requireOwnership): string
    {
        $dog = Dog::findOrFail($dogId);
        if ($requireOwnership) {
            $this->ensureProviderOwnsDog($actor, $dog);
        }

        $name = $dog->name;
        $dogCode = $dog->formattedCode();
        $dog->delete();

        ActivityLog::record(
            $actor,
            'dog_deleted',
            'dogs',
            "{$actor->name} deleted dog '{$name}' ({$dogCode}) from the platform (preserved in database).",
            Dog::class,
            $dogId
        );
        UserNotification::notifyDogDeleted($dog, $actor);
        $this->clearDashboardCaches();

        return $name;
    }

    /**
     * Delete a dog listed by a Dog Provider.
     */
    public function providerDeleteDog(Request $request, int $dog): RedirectResponse|JsonResponse
    {
        $user = Auth::user();
        if (! $user || ! $user->isProvider()) {
            abort(403, 'Only the owning dog provider can delete this listing.');
        }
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
            "{$actor->name} clicked {$statusLabel} on {$application->formattedCode()} ({$applicantName} for ".($dog?->name ?? 'Dog').").{$dogStateNote}",
            AdoptionApplication::class,
            $application->id
        );
        UserNotification::notifyApplicationDecision($application, $statusLabel, $dogStateNote, $actor);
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
        $cutoff = now()->subMonths(5)->startOfMonth();

        $parseDates = static fn ($items) => $items
            ->filter()
            ->map(static fn ($dt): Carbon => $dt instanceof UTCDateTime
                ? Carbon::instance($dt->toDateTime())
                : Carbon::parse($dt));

        $dogDates = $parseDates(Dog::withTrashed()->where('created_at', '>=', $cutoff)->pluck('created_at'));
        $appDates = $parseDates(AdoptionApplication::where('created_at', '>=', $cutoff)->pluck('created_at'));
        $userDates = $parseDates(User::withTrashed()->where('created_at', '>=', $cutoff)->pluck('created_at'));
        $logDates = $parseDates(ActivityLog::where('created_at', '>=', $cutoff)->pluck('created_at'));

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
        if (! $user || ! $user->isProvider()) {
            abort(403, 'Only the owning dog provider can update application status.');
        }

        $application->loadMissing('dog');
        if (! $application->dog) {
            abort(403, 'Unauthorized action.');
        }
        $this->ensureProviderOwnsDog($user, $application->dog);

        return $this->applyApplicationDecision($request, $application, $user);
    }

    /**
     * Remove an adoption application from the client's own space only (preserved in database and logged for Admin).
     */
    public function clientDeleteApplication(Request $request, AdoptionApplication $application): RedirectResponse|JsonResponse
    {
        $user = Auth::user();
        if (! $user || ! $user->isClient() || (int) $application->user_id !== (int) $user->id) {
            abort(403, 'You can only remove your own adoption applications.');
        }

        $application->loadMissing('dog');
        $application->update(['client_deleted_at' => now()]);

        $dogName = $application->dog?->name ?? 'Dog';
        ActivityLog::record(
            $user,
            'application_deleted',
            'applications',
            "{$user->name} deleted application {$application->formattedCode()} (for {$dogName}) from their space (preserved in database).",
            AdoptionApplication::class,
            $application->id
        );
        $this->clearDashboardCaches('ver_apps', 'ver_activity');

        if ($request->expectsJson()) {
            return response()->json(['deleted' => true, 'id' => $application->id]);
        }

        return redirect()->route('client.adoption')->with('success', "Application {$application->formattedCode()} removed from your page.");
    }

    /**
     * Remove an adoption application from the dog provider's own space only (preserved in database and logged for Admin).
     */
    public function providerDeleteApplication(Request $request, AdoptionApplication $application): RedirectResponse|JsonResponse
    {
        $user = Auth::user();
        if (! $user || ! $user->isProvider()) {
            abort(403, 'Only the owning dog provider can remove this application from their space.');
        }

        $application->loadMissing('dog');
        if (! $application->dog) {
            abort(403, 'Unauthorized action.');
        }
        $this->ensureProviderOwnsDog($user, $application->dog);

        $application->update(['provider_deleted_at' => now()]);

        $applicantName = $application->full_name ?? $application->applicant_name ?? 'Applicant';
        ActivityLog::record(
            $user,
            'application_deleted',
            'applications',
            "{$user->name} deleted application {$application->formattedCode()} ({$applicantName} for {$application->dog->name}) from their space (preserved in database).",
            AdoptionApplication::class,
            $application->id
        );
        $this->clearDashboardCaches('ver_apps', 'ver_activity');

        if ($request->expectsJson()) {
            return response()->json(['deleted' => true, 'id' => $application->id]);
        }

        return redirect()->route('provider.applications')->with('success', "Application {$application->formattedCode()} removed from your page.");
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
            $allDogs = Dog::withTrashed()->get(['_id', 'deleted_at']);
            $deletedDogsCount = $allDogs->filter(static fn (Dog $d): bool => $d->deleted_at !== null)->count();
            $totalDogs = $allDogs->count() - $deletedDogsCount;

            $allUsers = User::withTrashed()->get(['_id', 'role', 'deleted_at']);
            $deletedUsersCount = 0;
            $totalClients = 0;
            $totalProviders = 0;
            $totalAdmins = 0;
            foreach ($allUsers as $acct) {
                if ($acct->deleted_at !== null) {
                    $deletedUsersCount++;

                    continue;
                }
                if ($acct->role === 'client') {
                    $totalClients++;
                } elseif ($acct->role === 'provider') {
                    $totalProviders++;
                } elseif ($acct->role === 'admin') {
                    $totalAdmins++;
                }
            }

            $allApps = AdoptionApplication::get(['_id', 'status']);
            $totalApplications = $allApps->count();
            $pendingApplications = $allApps->filter(
                static fn (AdoptionApplication $a): bool => in_array($a->status, ['pending', 'under_review'], true)
            )->count();

            return [
                'totalDogs' => $totalDogs,
                'deletedDogsCount' => $deletedDogsCount,
                'totalClients' => $totalClients,
                'totalProviders' => $totalProviders,
                'totalAdmins' => $totalAdmins,
                'totalUsers' => $totalClients + $totalProviders,
                'deletedUsersCount' => $deletedUsersCount,
                'totalApplications' => $totalApplications,
                'pendingApplications' => $pendingApplications,
                'totalLogs' => ActivityLog::count(),
            ];
        });

        $dogs = $activeTab === 'dogs'
            ? Dog::hydrate(Cache::remember(
                "admin_dogs_v{$verDogs}",
                self::CACHE_TTL_SECONDS,
                fn (): array => Dog::latest()->get()->map(fn (Dog $dog): array => HasAutoIncrementId::cacheableAttributes($dog))->all()
            ))
            : collect();

        $users = $activeTab === 'users'
            ? User::hydrate(Cache::remember(
                "admin_users_v{$verUsers}",
                self::CACHE_TTL_SECONDS,
                fn (): array => User::where('role', '!=', 'admin')->latest()->get()->map(fn (User $account): array => HasAutoIncrementId::cacheableAttributes($account))->all()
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
                    ->map(fn (ActivityLog $log): array => HasAutoIncrementId::cacheableAttributes($log))
                    ->all()
            )),
            'notifications' => ActivityLog::hydrate(Cache::remember(
                "admin_notif_logs_v{$verAct}",
                self::CACHE_TTL_SECONDS,
                fn (): array => ActivityLog::latest()->limit(40)->get()
                    ->map(fn (ActivityLog $log): array => HasAutoIncrementId::cacheableAttributes($log))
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
            'role' => ['required', 'in:client,provider'],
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
     * Generate a single-use, auto-expiring dog provider onboarding link (Admin only).
     */
    public function adminCreateProviderInvite(Request $request): JsonResponse
    {
        $admin = Auth::user();
        if (! $admin?->isAdmin()) {
            abort(403);
        }

        $issued = ProviderInvite::issueForAdmin($admin, 24);
        $invite = $issued['invite'];
        $url = route('provider.register', ['token' => $issued['plain_token']]);

        ActivityLog::record(
            $admin,
            'provider_invite_created',
            'users',
            "{$admin->name} generated a one-time dog provider registration link.",
            ProviderInvite::class,
            $invite->id,
            ['expires_at' => $invite->expires_at?->toIso8601String()],
            $request->ip()
        );

        return response()->json([
            'url' => $url,
            'expires_at' => $invite->expires_at?->toIso8601String(),
        ]);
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

        if ($user->id === $admin->id || $user->isAdmin()) {
            abort(403, 'Administrators cannot manage administrator accounts.');
        }

        $validated = $request->validate([
            'role' => ['required', 'in:client,provider'],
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

        if ($user->isAdmin()) {
            abort(403, 'Administrators cannot manage administrator accounts.');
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
     * Administrators have read-only access to adoption applications.
     */
    public function adminUpdateApplication(Request $request, AdoptionApplication $application): RedirectResponse|JsonResponse
    {
        abort(403, 'Administrators have read-only access to adoption applications.');
    }

    /**
     * Administrators have read-only access to dog listings.
     */
    public function adminUpdateDog(Request $request, Dog $dog): RedirectResponse|JsonResponse
    {
        abort(403, 'Administrators have read-only access to dog listings.');
    }

    /**
     * Administrators cannot modify dog states.
     */
    public function adminUpdateDogStatus(Request $request, Dog $dog): RedirectResponse|JsonResponse
    {
        abort(403, 'Administrators have read-only access to dog listings.');
    }

    /**
     * Mark a single database notification as read/dismissed for the authenticated user only (soft-deleted, preserved in DB).
     */
    public function markNotificationRead(Request $request, UserNotification $notification): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        if (! $user || (int) $notification->user_id !== (int) $user->id) {
            abort(403);
        }

        if ($notification->read_at === null) {
            $notification->read_at = now();
            $notification->save();
        }
        $notification->delete();

        ActivityLog::record(
            $user,
            'notification_dismissed',
            'notifications',
            "{$user->name} dismissed notification '{$notification->title}' from their space (archived in database).",
            UserNotification::class,
            $notification->id
        );
        $this->clearDashboardCaches('ver_notifs', 'ver_activity');

        if ($request->expectsJson()) {
            $unreadCount = UserNotification::where('user_id', $user->id)->whereNull('read_at')->count();

            return response()->json(['unread_count' => $unreadCount]);
        }

        return redirect()->back();
    }

    /**
     * Mark and dismiss all notifications for the authenticated user only (soft-deleted, preserved in DB).
     */
    public function markAllNotificationsRead(Request $request): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $now = now();
        $clearedCount = UserNotification::where('user_id', $user->id)
            ->update([
                'read_at' => $now,
                'deleted_at' => $now,
            ]);

        if ($clearedCount > 0) {
            ActivityLog::record(
                $user,
                'notifications_cleared',
                'notifications',
                "{$user->name} cleared {$clearedCount} notifications from their space (archived in database).",
                UserNotification::class,
                null
            );
        }
        $this->clearDashboardCaches('ver_notifs', 'ver_activity');

        if ($request->expectsJson()) {
            return response()->json(['unread_count' => 0]);
        }

        return redirect()->back()->with('success', 'All notifications cleared from your space.');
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
     * Administrators cannot delete dog listings; they have read-only oversight.
     */
    public function adminDeleteDog(Request $request, int $dog): RedirectResponse|JsonResponse
    {
        abort(403, 'Administrators have read-only access to dog listings.');
    }
}

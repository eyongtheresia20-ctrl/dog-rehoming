<?php

use App\Http\Controllers\AdoptionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Models\Concerns\HasAutoIncrementId;
use App\Models\Dog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    $search = $request->string('search')->trim()->toString();
    $category = $request->string('category')->trim()->toString();
    if (! in_array($category, ['puppy', 'young', 'adult'], true)) {
        $category = 'all';
    }

    $verDogs = (int) Cache::get('ver_dogs', Cache::get('app_data_version', 1));
    $verUsers = (int) Cache::get('ver_users', Cache::get('app_data_version', 1));
    $cachedHome = Cache::flexible("home_payload_v{$verDogs}_{$verUsers}", [300, 86400], static function (): array {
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
})->name('home');

// Live Map Dogs JSON Feed
Route::get('/map/dogs', [DashboardController::class, 'mapDogs'])->name('dogs.map-feed');

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/auth/{provider}', [AuthController::class, 'socialRedirect'])
        ->whereIn('provider', ['google', 'facebook'])
        ->name('social.login');
    Route::get('/auth/{provider}/callback', [AuthController::class, 'socialCallback'])
        ->whereIn('provider', ['google', 'facebook'])
        ->name('social.callback');
});

// Private Dog Provider Onboarding (Unlisted, single-use auto-expiring invite links)
Route::get('/onboarding/provider/{token}', [AuthController::class, 'showProviderRegister'])
    ->name('provider.register');
Route::post('/onboarding/provider/{token}', [AuthController::class, 'registerProvider'])
    ->middleware('throttle:10,1')
    ->name('provider.register.store');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Adoption Application Portal & Payment
Route::get('/adopt/{dog}', [AdoptionController::class, 'create'])->name('adoption.create');
Route::post('/adopt', [AdoptionController::class, 'submit'])->name('adopt.submit');
Route::post('/adoption/applications/{application}/pay', [AdoptionController::class, 'pay'])->name('adoption.pay')->middleware('auth');
Route::post('/adoption/applications/{application}/payment-sent', [AdoptionController::class, 'markPaymentSent'])->name('adoption.payment-sent')->middleware('auth');

// Client Support Chat (emails tarakarkidoodlesrescueandrehom@gmail.com)
Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');

// Authenticated Role Dashboards
Route::middleware('auth')->group(function () {
    // 1. Client Dashboard & Links (Everything isolated under its own link)
    Route::get('/client/dashboard', [DashboardController::class, 'clientDashboard'])->name('client.dashboard');
    Route::get('/client/adoption', [DashboardController::class, 'clientAdoption'])->name('client.adoption');
    Route::get('/client/dogs', [DashboardController::class, 'clientDogs'])->name('client.dogs');
    Route::get('/client/map', [DashboardController::class, 'clientMap'])->name('client.map');
    Route::get('/client/profile', [DashboardController::class, 'clientProfile'])->name('client.profile');
    Route::get('/client/notifications', [DashboardController::class, 'clientNotifications'])->name('client.notifications');
    Route::post('/client/profile', [DashboardController::class, 'clientUpdateProfile'])->name('client.profile.update');
    Route::delete('/client/applications/{application}', [DashboardController::class, 'clientDeleteApplication'])->name('client.applications.delete');

    // 2. Dog Provider Dashboard & Links
    Route::get('/provider/dashboard', [DashboardController::class, 'providerDashboard'])->name('provider.dashboard');
    Route::get('/provider/dogs', [DashboardController::class, 'providerDogs'])->name('provider.dogs');
    Route::get('/provider/applications', [DashboardController::class, 'providerApplications'])->name('provider.applications');
    Route::get('/provider/profile', [DashboardController::class, 'providerProfile'])->name('provider.profile');
    Route::get('/provider/notifications', [DashboardController::class, 'providerNotifications'])->name('provider.notifications');
    Route::post('/provider/profile', [DashboardController::class, 'providerUpdateProfile'])->name('provider.profile.update');
    Route::post('/provider/dogs', [DashboardController::class, 'providerStoreDog'])->name('provider.dogs.store');
    Route::put('/provider/dogs/{dog}', [DashboardController::class, 'providerUpdateDog'])->name('provider.dogs.update');
    Route::delete('/provider/dogs/{dog}', [DashboardController::class, 'providerDeleteDog'])->name('provider.dogs.delete');
    Route::post('/provider/dogs/{dog}/status', [DashboardController::class, 'providerUpdateDogStatus'])->name('provider.dogs.status');
    Route::post('/provider/applications/{application}/update', [DashboardController::class, 'providerUpdateApplication'])->name('provider.applications.update');
    Route::delete('/provider/applications/{application}', [DashboardController::class, 'providerDeleteApplication'])->name('provider.applications.delete');
    Route::post('/provider/applications/{application}/payment-account', [DashboardController::class, 'providerSendPaymentAccount'])->name('provider.applications.payment-account');
    Route::post('/provider/applications/{application}/confirm-payment', [DashboardController::class, 'providerConfirmPayment'])->name('provider.applications.confirm-payment');

    // Database Notifications Actions
    Route::get('/notifications/unread-count', [DashboardController::class, 'unreadNotificationCount'])->name('notifications.unread-count');
    Route::post('/notifications/{notification}/read', [DashboardController::class, 'markNotificationRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [DashboardController::class, 'markAllNotificationsRead'])->name('notifications.read-all');

    // 3. Admin Dashboard & Tabs
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/admin/dogs', [DashboardController::class, 'adminDogs'])->name('admin.dogs');
    Route::get('/admin/users', [DashboardController::class, 'adminUsers'])->name('admin.users');
    Route::get('/admin/applications', [DashboardController::class, 'adminApplications'])->name('admin.applications');
    Route::get('/admin/logs', [DashboardController::class, 'adminLogs'])->name('admin.logs');
    Route::get('/admin/notifications', [DashboardController::class, 'adminNotifications'])->name('admin.notifications');
    Route::post('/admin/users', [DashboardController::class, 'adminStoreUser'])->name('admin.users.store');
    Route::post('/admin/provider-invites', [DashboardController::class, 'adminCreateProviderInvite'])->name('admin.provider-invites.store');
    Route::post('/admin/users/{user}/role', [DashboardController::class, 'adminUpdateUserRole'])->name('admin.users.role');
    Route::delete('/admin/users/{user}', [DashboardController::class, 'adminDeleteUser'])->name('admin.users.delete');
    Route::post('/admin/applications/{application}/update', [DashboardController::class, 'adminUpdateApplication'])->name('admin.applications.update');
    Route::put('/admin/dogs/{dog}', [DashboardController::class, 'adminUpdateDog'])->name('admin.dogs.update');
    Route::post('/admin/dogs/{dog}/status', [DashboardController::class, 'adminUpdateDogStatus'])->name('admin.dogs.status');
    Route::delete('/admin/dogs/{dog}', [DashboardController::class, 'adminDeleteDog'])->name('admin.dogs.delete');
});

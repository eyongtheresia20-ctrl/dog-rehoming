<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\AdoptionApplication;
use App\Models\ChatMessage;
use App\Models\Dog;
use App\Models\Payment;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Auth::provider('cached_eloquent', static function (Application $app, array $config): CachedEloquentUserProvider {
            return new CachedEloquentUserProvider($app['hash'], $config['model']);
        });

        $bumpScopes = static function (array $scopes): void {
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
        };

        $modelScopes = [
            Dog::class => ['ver_dogs'],
            AdoptionApplication::class => ['ver_apps'],
            Payment::class => ['ver_apps'],
            User::class => ['ver_users'],
            UserNotification::class => ['ver_activity'],
            ChatMessage::class => ['ver_activity'],
            ActivityLog::class => ['ver_activity'],
        ];

        foreach ($modelScopes as $modelClass => $scopes) {
            $handler = static function () use ($bumpScopes, $scopes): void {
                $bumpScopes($scopes);
            };
            $modelClass::saved($handler);
            $modelClass::deleted($handler);
        }

        View::composer('partials.client-chat-widget', static function ($view): void {
            $user = Auth::user();
            if (! $user) {
                $view->with('clientChatMessages', collect());

                return;
            }

            $verAct = (int) Cache::get('ver_activity', 1);
            $rows = Cache::remember(
                "client_chat_v{$verAct}_u{$user->id}",
                3600,
                static function () use ($user): array {
                    try {
                        return ChatMessage::where('user_id', $user->id)
                            ->latest()
                            ->limit(25)
                            ->get()
                            ->reverse()
                            ->map(fn (ChatMessage $msg): array => $msg->getAttributes())
                            ->values()
                            ->all();
                    } catch (\Throwable) {
                        return [];
                    }
                }
            );

            $view->with('clientChatMessages', ChatMessage::hydrate($rows));
        });
    }
}

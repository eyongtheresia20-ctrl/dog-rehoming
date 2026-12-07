<?php

namespace App\Providers;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Cache;

class CachedEloquentUserProvider extends EloquentUserProvider
{
    /**
     * Retrieve a user by primary identifier using a write-invalidated cache.
     */
    public function retrieveById($identifier): ?Authenticatable
    {
        $ver = (int) Cache::get('ver_users', 1);
        $key = "auth_user_v{$ver}_{$identifier}";

        $attributes = Cache::remember($key, 3600, function () use ($identifier): ?array {
            $model = parent::retrieveById($identifier);

            return $model ? $model->getAttributes() : null;
        });

        if ($attributes === null) {
            return null;
        }

        return $this->createModel()->newFromBuilder($attributes);
    }
}

<?php

namespace App\Providers;

use App\Models\Concerns\HasAutoIncrementId;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class CachedEloquentUserProvider extends EloquentUserProvider
{
    /**
     * Retrieve a user by primary identifier using a write-invalidated cache.
     */
    public function retrieveById($identifier): ?Authenticatable
    {
        if (is_numeric($identifier)) {
            $identifier = (int) $identifier;
        }

        $ver = (int) Cache::get('ver_users', 1);
        $key = "auth_user_v{$ver}_{$identifier}";

        $attributes = Cache::remember($key, 3600, function () use ($identifier): ?array {
            $model = parent::retrieveById($identifier);

            return $model instanceof Model ? HasAutoIncrementId::cacheableAttributes($model) : null;
        });

        if ($attributes === null) {
            return null;
        }

        return $this->createModel()->newFromBuilder($attributes);
    }
}

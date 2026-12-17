<?php

namespace App\Models\Concerns;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;
use MongoDB\Model\BSONArray;
use MongoDB\Model\BSONDocument;
use MongoDB\Operation\FindOneAndUpdate;

trait HasAutoIncrementId
{
    /**
     * Configure integer auto-increment primary key behavior for MongoDB documents.
     */
    public function initializeHasAutoIncrementId(): void
    {
        $this->keyType = 'int';
        $this->incrementing = false;
    }

    /**
     * Assign an atomic sequential integer `_id` before inserting a new MongoDB document.
     */
    public static function bootHasAutoIncrementId(): void
    {
        static::creating(static function (Model $model): void {
            $existingId = $model->getAttribute('_id') ?? $model->getAttribute('id');

            if ($existingId === null || $existingId === '') {
                $nextId = static::nextAutoIncrementId($model->getTable(), $model->getConnectionName());
                $model->setAttribute('_id', $nextId);
            } elseif (is_numeric($existingId)) {
                $intId = (int) $existingId;
                $model->setAttribute('_id', $intId);
                static::syncAutoIncrementCounter($model->getTable(), $intId, $model->getConnectionName());
            }

            if (array_key_exists('id', $model->attributes)) {
                unset($model->attributes['id']);
            }
        });
    }

    /**
     * Atomically increment and return the next integer ID for the given collection.
     */
    public static function nextAutoIncrementId(string $collection, ?string $connection = null): int
    {
        return static::nextAutoIncrementIdRange($collection, 1, $connection);
    }

    /**
     * Atomically reserve a contiguous range of sequential integer IDs in one database round-trip
     * and return the first reserved ID.
     */
    public static function nextAutoIncrementIdRange(string $collection, int $count, ?string $connection = null): int
    {
        $step = max(1, $count);
        $db = DB::connection($connection ?: config('database.default'))->getDatabase();
        $result = $db->selectCollection('counters')->findOneAndUpdate(
            ['_id' => $collection],
            ['$inc' => ['seq' => $step]],
            [
                'upsert' => true,
                'returnDocument' => FindOneAndUpdate::RETURN_DOCUMENT_AFTER,
            ]
        );

        $endSeq = (int) ($result['seq'] ?? $step);

        return $endSeq - $step + 1;
    }

    /**
     * Ensure the collection counter is at least the given value (used when importing explicit IDs).
     */
    public static function syncAutoIncrementCounter(string $collection, int $minSeq, ?string $connection = null): void
    {
        $db = DB::connection($connection ?: config('database.default'))->getDatabase();
        $db->selectCollection('counters')->updateOne(
            ['_id' => $collection],
            ['$max' => ['seq' => $minSeq]],
            ['upsert' => true]
        );
    }

    /**
     * Resolve route model bindings by casting numeric IDs to integers for MongoDB `_id` matching.
     *
     * @param  mixed  $value
     * @param  string|null  $field
     */
    public function resolveRouteBinding($value, $field = null): ?Model
    {
        if (($field === null || $field === 'id' || $field === '_id') && is_numeric($value)) {
            $value = (int) $value;
        }

        return parent::resolveRouteBinding($value, $field);
    }

    /**
     * Convert raw model attributes into plain scalar/array values safe for Laravel's file cache
     * (prevents MongoDB UTCDateTime or Carbon instances from becoming __PHP_Incomplete_Class).
     *
     * @return array<string, mixed>
     */
    public static function cacheableAttributes(Model $model): array
    {
        return self::normalizeCacheArray($model->getAttributes());
    }

    /**
     * Recursively normalize BSON and DateTime values into cache-safe PHP primitives.
     *
     * @param  iterable<mixed, mixed>  $values
     * @return array<mixed, mixed>
     */
    private static function normalizeCacheArray(iterable $values): array
    {
        $normalized = [];

        foreach ($values as $key => $value) {
            if ($value instanceof UTCDateTime) {
                $normalized[$key] = Carbon::instance($value->toDateTime())->toDateTimeString();
            } elseif ($value instanceof DateTimeInterface) {
                $normalized[$key] = $value->format('Y-m-d H:i:s');
            } elseif ($value instanceof ObjectId) {
                $normalized[$key] = (string) $value;
            } elseif ($value instanceof BSONArray || $value instanceof BSONDocument || is_array($value)) {
                $normalized[$key] = self::normalizeCacheArray($value);
            } else {
                $normalized[$key] = $value;
            }
        }

        return $normalized;
    }
}

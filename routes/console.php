<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:ensure-indexes', function () {
    $db = DB::connection('mongodb')->getDatabase();

    $indexes = [
        'dogs' => [
            ['status' => 1, 'deleted_at' => 1, 'created_at' => -1],
            ['user_id' => 1, 'deleted_at' => 1, 'created_at' => -1],
        ],
        'users' => [
            ['email' => 1],
            ['role' => 1, 'deleted_at' => 1],
        ],
        'adoption_applications' => [
            ['user_id' => 1, 'client_deleted_at' => 1, 'created_at' => -1],
            ['dog_id' => 1, 'provider_deleted_at' => 1, 'created_at' => -1],
            ['status' => 1],
        ],
        'user_notifications' => [
            ['user_id' => 1, 'read_at' => 1, 'deleted_at' => 1],
            ['user_id' => 1, 'deleted_at' => 1, 'created_at' => -1],
        ],
        'activity_logs' => [
            ['created_at' => -1],
        ],
        'payments' => [
            ['adoption_application_id' => 1],
        ],
        'provider_invites' => [
            ['token_hash' => 1],
        ],
    ];

    foreach ($indexes as $collection => $specs) {
        $col = $db->selectCollection($collection);
        foreach ($specs as $keys) {
            $col->createIndex($keys);
        }
    }

    $this->info('MongoDB performance indexes ensured.');
})->purpose('Ensure MongoDB query indexes exist for fast lookups');

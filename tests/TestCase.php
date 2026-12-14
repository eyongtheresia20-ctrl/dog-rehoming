<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->resetMongoTestingDatabase();
    }

    /**
     * Drop all collections in the isolated MongoDB testing database before each test.
     */
    protected function resetMongoTestingDatabase(): void
    {
        if (config('database.default') !== 'mongodb') {
            return;
        }

        $databaseName = (string) config('database.connections.mongodb.database');
        if ($databaseName !== 'dog_rehoming_testing') {
            return;
        }

        $database = DB::connection('mongodb')->getDatabase();
        foreach ($database->listCollections() as $collection) {
            $name = $collection->getName();
            if (! str_starts_with($name, 'system.')) {
                $database->selectCollection($name)->deleteMany([]);
            }
        }
    }
}

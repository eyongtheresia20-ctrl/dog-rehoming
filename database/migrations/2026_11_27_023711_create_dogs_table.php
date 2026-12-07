<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dogs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('breed');
            $table->string('age');
            $table->string('category')->default('young'); // 'puppy', 'young', 'adult'
            $table->string('city');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->string('status')->default('available'); // 'available', 'rehomed', 'pending'
            $table->string('provider_name')->nullable();
            $table->string('provider_type')->default('private');
            $table->boolean('vaccinated')->default(true);
            $table->boolean('microchipped')->default(true);
            $table->boolean('neutered')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dogs');
    }
};

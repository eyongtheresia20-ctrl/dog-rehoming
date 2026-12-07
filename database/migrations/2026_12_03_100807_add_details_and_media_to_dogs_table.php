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
        Schema::table('dogs', function (Blueprint $table) {
            $table->string('gender', 20)->default('Male');
            $table->date('date_of_birth')->nullable();
            $table->string('size', 20)->default('Medium');
            $table->string('color', 60)->nullable();
            $table->string('weight', 30)->nullable();
            $table->boolean('dewormed')->default(true);
            $table->text('medical_conditions')->nullable();
            $table->string('address')->nullable();
            $table->unsignedInteger('adoption_fee')->default(25000);
            $table->json('photos')->nullable();
            $table->string('video_url')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dogs', function (Blueprint $table) {
            $table->dropColumn([
                'gender',
                'date_of_birth',
                'size',
                'color',
                'weight',
                'dewormed',
                'medical_conditions',
                'address',
                'adoption_fee',
                'photos',
                'video_url',
            ]);
        });
    }
};

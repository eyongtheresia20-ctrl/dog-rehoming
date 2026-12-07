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
        Schema::table('adoption_applications', function (Blueprint $table): void {
            $table->string('full_name')->nullable()->after('dog_id');
            $table->string('phone')->nullable()->after('full_name');
            $table->string('email')->nullable()->after('phone');
            $table->date('date_of_birth')->nullable()->after('email');
            $table->string('country')->nullable()->after('date_of_birth');
            $table->string('city')->nullable()->after('country');
            $table->string('address')->nullable()->after('city');
            $table->string('accommodation_type')->nullable()->after('address');
            $table->boolean('has_outdoor_space')->default(false)->after('accommodation_type');
            $table->string('emergency_contact')->nullable()->after('has_outdoor_space');
            $table->string('household_members')->nullable()->after('emergency_contact');
            $table->boolean('household_agrees')->default(true)->after('household_members');
            $table->string('landlord_permission')->nullable()->after('household_agrees');
            $table->boolean('previous_dog_experience')->default(false)->after('landlord_permission');
            $table->boolean('has_other_pets')->default(false)->after('previous_dog_experience');
            $table->string('care_responsibility')->nullable()->after('has_other_pets');
            $table->string('travel_care_plan')->nullable()->after('care_responsibility');
            $table->boolean('financial_readiness')->default(true)->after('travel_care_plan');
            $table->text('adoption_reason')->nullable()->after('financial_readiness');
            $table->string('dog_alone_hours')->nullable()->after('adoption_reason');
            $table->text('additional_comments')->nullable()->after('dog_alone_hours');
            $table->boolean('agreement_accepted')->default(true)->after('additional_comments');
            $table->text('rejection_reason')->nullable()->after('status');
            $table->timestamp('submitted_at')->nullable()->after('rejection_reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('adoption_applications', function (Blueprint $table): void {
            $table->dropColumn([
                'full_name',
                'phone',
                'email',
                'date_of_birth',
                'country',
                'city',
                'address',
                'accommodation_type',
                'has_outdoor_space',
                'emergency_contact',
                'household_members',
                'household_agrees',
                'landlord_permission',
                'previous_dog_experience',
                'has_other_pets',
                'care_responsibility',
                'travel_care_plan',
                'financial_readiness',
                'adoption_reason',
                'dog_alone_hours',
                'additional_comments',
                'agreement_accepted',
                'rejection_reason',
                'submitted_at',
            ]);
        });
    }
};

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
        Schema::create('payments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('adoption_application_id')->constrained('adoption_applications')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('dog_id')->constrained('dogs')->cascadeOnDelete();
            $table->unsignedInteger('amount')->default(25000);
            $table->string('payment_method')->default('PayPal');
            $table->string('transaction_reference')->nullable();
            $table->string('status')->default('paid'); // 'pending', 'paid', 'failed'
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

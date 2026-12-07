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
        Schema::table('payments', function (Blueprint $table): void {
            $table->string('payment_account_details')->nullable()->after('transaction_reference');
            $table->text('provider_instructions')->nullable()->after('payment_account_details');
            $table->timestamp('account_sent_at')->nullable()->after('provider_instructions');
            $table->timestamp('client_submitted_at')->nullable()->after('account_sent_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table): void {
            $table->dropColumn([
                'payment_account_details',
                'provider_instructions',
                'account_sent_at',
                'client_submitted_at',
            ]);
        });
    }
};

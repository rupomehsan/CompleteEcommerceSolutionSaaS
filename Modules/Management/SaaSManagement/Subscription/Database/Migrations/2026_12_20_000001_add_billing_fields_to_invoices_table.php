<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * What an invoice pays for (plan + cycle + period) and the merchant's
 * manual payment submission (bKash / Nagad TrxID) awaiting review.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->foreignId('plan_id')->nullable()->after('subscription_id')->constrained('plans')->nullOnDelete();
            $table->enum('billing_cycle', ['monthly', 'yearly'])->default('monthly')->after('plan_id');
            $table->timestamp('period_start')->nullable()->after('due_date');
            $table->timestamp('period_end')->nullable()->after('period_start');
            $table->json('payment_submission')->nullable()->after('gateway_payload');
            $table->timestamp('submitted_at')->nullable()->after('payment_submission');
            $table->string('notes', 255)->nullable()->after('submitted_at');
            $table->index(['status', 'submitted_at']);
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropIndex(['status', 'submitted_at']);
            $table->dropConstrainedForeignId('plan_id');
            $table->dropColumn(['billing_cycle', 'period_start', 'period_end', 'payment_submission', 'submitted_at', 'notes']);
        });
    }
};

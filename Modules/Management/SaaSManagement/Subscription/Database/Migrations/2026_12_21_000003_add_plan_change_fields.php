<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Scheduled downgrades and prorated upgrade invoices (App\Tenancy\ChangePlan). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->foreignId('next_plan_id')->nullable()->after('plan_id')->constrained('plans')->nullOnDelete();
            $table->timestamp('plan_changes_at')->nullable()->after('cancel_at')->index();
        });

        Schema::table('invoices', function (Blueprint $table) {
            // renewal: buys the next period; upgrade: only the price difference of the running one
            $table->string('kind', 20)->default('renewal')->after('plan_id');
        });
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('next_plan_id');
            $table->dropColumn('plan_changes_at');
        });
        Schema::table('invoices', fn (Blueprint $table) => $table->dropColumn('kind'));
    }
};

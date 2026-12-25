<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// An order placed while signed in to a storefront account belongs to it (guest orders keep this empty).
return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'customer_account_id')) {
            Schema::table('orders', function (Blueprint $t) {
                $t->unsignedBigInteger('customer_account_id')->nullable()->after('delivery_area_id');
                $t->index(['tenant_id', 'customer_account_id']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'customer_account_id')) {
            Schema::table('orders', function (Blueprint $t) {
                $t->dropIndex(['tenant_id', 'customer_account_id']);
                $t->dropColumn('customer_account_id');
            });
        }
    }
};

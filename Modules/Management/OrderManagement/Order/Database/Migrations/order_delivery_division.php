<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Checkout asks Division / District / Station; the order keeps all three (delivery_district and delivery_thana already exist).
return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'delivery_division')) {
            Schema::table('orders', fn (Blueprint $t) => $t->string('delivery_division', 100)->nullable()->after('delivery_area_id'));
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'delivery_division')) {
            Schema::table('orders', fn (Blueprint $t) => $t->dropColumn('delivery_division'));
        }
    }
};

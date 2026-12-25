<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Named without a date so it sorts after create_orders_table.php (the older modules are not dated).
return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasColumn('orders', 'utm_source')) {
            return;
        }
        Schema::table('orders', function (Blueprint $t) {
            foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'] as $c) {
                $t->string($c, 150)->nullable();
            }
            foreach (['fbclid', 'gclid', 'ttclid'] as $c) {
                $t->string($c, 255)->nullable();
            }
            $t->string('fbp', 150)->nullable();
            $t->string('fbc', 255)->nullable();
            $t->string('referrer', 500)->nullable();
            $t->string('landing_page', 500)->nullable();
            $t->string('user_agent', 500)->nullable();
            $t->index('utm_source');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            $t->dropIndex(['utm_source']);
            $t->dropColumn(['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'fbclid', 'gclid', 'ttclid', 'fbp', 'fbc', 'referrer', 'landing_page', 'user_agent']);
        });
    }
};

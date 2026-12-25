<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('marketing_configs')) {
            Schema::create('marketing_configs', function (Blueprint $t) {
                $t->id();
                $t->unsignedBigInteger('tenant_id')->unique();
                $t->json('data')->nullable();        // public ids (pixel ids, whatsapp number ...)
                $t->text('secrets')->nullable();     // encrypted JSON (Conversions API token ...), never sent to the browser
                $t->timestamps();
            });
        }

        if (!Schema::hasTable('marketing_leads')) {
            Schema::create('marketing_leads', function (Blueprint $t) {
                $t->id();
                $t->unsignedBigInteger('tenant_id')->index();
                $t->string('name')->nullable();
                $t->string('phone', 30)->default('');
                $t->string('product_name')->nullable();
                $t->json('attribution')->nullable();
                $t->string('status', 20)->default('new');   // new | converted
                $t->unsignedBigInteger('order_id')->nullable();
                $t->timestamps();
                $t->index(['tenant_id', 'phone']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_leads');
        Schema::dropIfExists('marketing_configs');
    }
};

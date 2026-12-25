<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/MarketingManagement/SmsHistory/Database/create_sms_histories_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sms_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('template_id')->nullable();
            $table->string('template_title', 255)->nullable();
            $table->longtext('template_description')->nullable();
            $table->enum('sending_type', ['individual','everyone'])->nullable();
            $table->string('individual_contact', 255)->nullable();
            $table->enum('sms_receivers', ['no_order','having_orders'])->nullable();
            $table->double('min_order')->nullable();
            $table->double('max_order')->nullable();
            $table->double('min_order_value')->nullable();
            $table->double('max_order_value')->nullable();

            $table->bigInteger('creator')->unsigned()->nullable();
            $table->string('slug', 50)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sms_histories');
    }
};
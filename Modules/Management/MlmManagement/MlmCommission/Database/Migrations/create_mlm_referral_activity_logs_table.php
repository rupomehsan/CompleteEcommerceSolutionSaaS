<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/Modules/Management/MlmManagement/MlmCommission/Database/Migrations/create_mlm_referral_activity_logs_table.php' 
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mlm_referral_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('buyer_id')->nullable();
            $table->bigInteger('referrer_id')->nullable();
            $table->bigInteger('order_id')->nullable();
            $table->integer('level')->nullable();
            $table->double('commission_amount')->nullable();
            $table->enum('commission_status', ['pending','approved','paid','cancelled'])->nullable();
            $table->enum('activity_type', ['order_placed','commission_generated','commission_approved','commission_paid'])->nullable();
            $table->json('meta')->nullable();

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
        Schema::dropIfExists('mlm_referral_activity_logs');
    }
};
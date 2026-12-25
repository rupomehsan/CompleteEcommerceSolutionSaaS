<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/Modules/Management/MlmManagement/MlmCommission/Database/Migrations/create_mlm_commission_logs_table.php' 
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mlm_commission_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('commission_id')->nullable();
            $table->bigInteger('order_id')->nullable();
            $table->bigInteger('referrer_id')->nullable();
            $table->enum('activity_type', ['created','calculated','approved','rejected','paid','reversed','status_changed','wallet_credited','wallet_debited','error','other'])->nullable();
            $table->string('old_status', 50)->nullable();
            $table->string('new_status', 50)->nullable();
            $table->double('amount')->nullable();
            $table->double('old_wallet_balance')->nullable();
            $table->double('new_wallet_balance')->nullable();
            $table->bigInteger('performed_by')->nullable();
            $table->enum('action_source', ['admin','system','api','observer','service','manual','cron'])->nullable();
            $table->string('title', 255)->nullable();
            $table->text('description')->nullable();
            $table->json('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->text('error_message')->nullable();
            $table->text('error_trace')->nullable();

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
        Schema::dropIfExists('mlm_commission_logs');
    }
};
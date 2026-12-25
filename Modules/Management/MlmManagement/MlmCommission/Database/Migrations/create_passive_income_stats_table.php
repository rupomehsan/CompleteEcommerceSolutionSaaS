<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/Modules/Management/MlmManagement/MlmCommission/Database/Migrations/create_passive_income_stats_table.php' 
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('passive_income_stats', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('user_id')->nullable();
            $table->tinyInteger('is_verified_seller')->default(0);
            $table->integer('level_1_count')->nullable();
            $table->integer('level_2_count')->nullable();
            $table->integer('level_3_count')->nullable();
            $table->integer('level_4_count')->nullable();
            $table->integer('delivered_orders')->nullable();
            $table->double('estimated_daily_commission')->nullable();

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
        Schema::dropIfExists('passive_income_stats');
    }
};
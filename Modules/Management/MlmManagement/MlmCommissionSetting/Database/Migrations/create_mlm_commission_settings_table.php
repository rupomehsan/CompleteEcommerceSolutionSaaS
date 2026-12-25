<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/MlmManagement/MlmCommissionSetting/Database/create_mlm_commission_settings_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mlm_commission_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->decimal('level_1_percentage')->nullable();
            $table->decimal('level_2_percentage')->nullable();
            $table->decimal('level_3_percentage')->nullable();
            $table->double('minimum_withdrawal')->nullable();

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
        Schema::dropIfExists('mlm_commission_settings');
    }
};
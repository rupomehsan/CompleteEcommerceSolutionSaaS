<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/MlmManagement/MlmCommission/Database/create_mlm_commissions_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mlm_commissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('order_id')->nullable();
            $table->bigInteger('buyer_id')->nullable();
            $table->bigInteger('referrer_id')->nullable();
            $table->integer('level')->nullable();
            $table->double('commission_amount')->nullable();
            $table->decimal('percentage_used')->nullable();
            $table->enum('commission_status', ['pending','approved','paid','rejected'])->nullable();
            $table->text('notes')->nullable();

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
        Schema::dropIfExists('mlm_commissions');
    }
};
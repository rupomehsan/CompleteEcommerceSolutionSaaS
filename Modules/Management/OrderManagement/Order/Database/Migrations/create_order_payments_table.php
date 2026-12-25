<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/Modules/Management/OrderManagement/Order/Database/Migrations/create_order_payments_table.php' 
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('order_id')->nullable();
            $table->string('payment_through', 100)->nullable();
            $table->string('tran_id', 255)->nullable();
            $table->string('val_id', 255)->nullable();
            $table->double('amount')->nullable();
            $table->double('store_amount')->nullable();
            $table->string('currency', 10)->nullable();
            $table->string('card_type', 100)->nullable();
            $table->string('card_no', 100)->nullable();
            $table->string('card_issuer', 255)->nullable();
            $table->string('card_brand', 100)->nullable();
            $table->string('card_sub_brand', 100)->nullable();
            $table->string('card_issuer_country', 100)->nullable();
            $table->string('bank_tran_id', 255)->nullable();
            $table->string('payment_status', 50)->nullable();
            $table->string('tran_date', 50)->nullable();
            $table->string('store_id', 100)->nullable();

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
        Schema::dropIfExists('order_payments');
    }
};
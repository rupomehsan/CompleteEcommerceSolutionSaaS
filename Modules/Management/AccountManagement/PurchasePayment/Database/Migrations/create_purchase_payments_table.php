<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/AccountManagement/PurchasePayment/Database/create_purchase_payments_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('purchase_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('purchase_id')->nullable();
            $table->bigInteger('supplier_id')->nullable();
            $table->bigInteger('account_id')->nullable();
            $table->string('payment_code', 150)->nullable();
            $table->date('payment_date')->nullable();
            $table->string('payment_type', 150)->nullable();
            $table->double('payment')->nullable();
            $table->text('payment_note')->nullable();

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
        Schema::dropIfExists('purchase_payments');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/InventoryManagement/ProductPurchaseOrder/Database/create_product_purchase_orders_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('product_warehouse_id')->nullable();
            $table->bigInteger('product_warehouse_room_id')->nullable();
            $table->bigInteger('product_warehouse_room_carton_id')->nullable();
            $table->bigInteger('product_supplier_id')->nullable();
            $table->bigInteger('product_purchase_quotation_id')->nullable();
            $table->string('code', 100)->nullable();
            $table->string('reference', 255)->nullable();
            $table->date('date')->nullable();
            $table->enum('order_status', ['pending','received'])->nullable();
            $table->string('payment_status', 50)->nullable();
            $table->double('subtotal')->nullable();
            $table->string('discount_type', 50)->nullable();
            $table->double('discount_amount')->nullable();
            $table->double('calculated_discount_amount')->nullable();
            $table->string('other_charge_type', 100)->nullable();
            $table->decimal('other_charge_percentage')->nullable();
            $table->double('other_charge_amount')->nullable();
            $table->double('round_off')->nullable();
            $table->double('total')->nullable();
            $table->text('note')->nullable();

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
        Schema::dropIfExists('product_purchase_orders');
    }
};
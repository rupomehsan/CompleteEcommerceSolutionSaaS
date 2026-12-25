<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/Modules/Management/InventoryManagement/ProductPurchaseQuotation/Database/Migrations/create_product_purchase_quotation_products_table.php' 
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_purchase_quotation_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('product_purchase_quotation_id')->nullable();
            $table->bigInteger('product_id')->nullable();
            $table->bigInteger('product_warehouse_id')->nullable();
            $table->bigInteger('product_warehouse_room_id')->nullable();
            $table->bigInteger('product_warehouse_room_carton_id')->nullable();
            $table->bigInteger('product_supplier_id')->nullable();
            $table->string('product_name', 255)->nullable();
            $table->integer('qty')->nullable();
            $table->double('product_price')->nullable();
            $table->string('discount_type', 50)->nullable();
            $table->double('discount_amount')->nullable();
            $table->double('tax')->nullable();
            $table->double('purchase_price')->nullable();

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
        Schema::dropIfExists('product_purchase_quotation_products');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/InventoryManagement/ProductWarehouseRoomCarton/Database/create_product_warehouse_room_cartons_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_warehouse_room_cartons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('product_warehouse_id')->nullable();
            $table->bigInteger('product_warehouse_room_id')->nullable();
            $table->string('title', 255)->nullable();
            $table->string('code', 100)->nullable();
            $table->text('description')->nullable();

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
        Schema::dropIfExists('product_warehouse_room_cartons');
    }
};
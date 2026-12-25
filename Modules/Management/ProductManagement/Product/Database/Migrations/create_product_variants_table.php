<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/Modules/Management/ProductManagement/Product/Database/Migrations/create_product_variants_table.php' 
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('product_id')->nullable();
            $table->string('image', 255)->nullable();
            $table->bigInteger('color_id')->nullable();
            $table->bigInteger('size_id')->nullable();
            $table->bigInteger('region_id')->nullable();
            $table->bigInteger('sim_id')->nullable();
            $table->bigInteger('storage_type_id')->nullable();
            $table->bigInteger('device_condition_id')->nullable();
            $table->bigInteger('warranty_id')->nullable();
            $table->double('stock')->nullable();
            $table->double('price')->nullable();
            $table->double('discounted_price')->nullable();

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
        Schema::dropIfExists('product_variants');
    }
};
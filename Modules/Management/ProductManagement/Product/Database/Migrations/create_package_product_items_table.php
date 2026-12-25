<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/Modules/Management/ProductManagement/Product/Database/Migrations/create_package_product_items_table.php' 
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('package_product_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('package_product_id')->nullable();
            $table->bigInteger('product_id')->nullable();
            $table->bigInteger('color_id')->nullable();
            $table->bigInteger('size_id')->nullable();
            $table->integer('quantity')->nullable();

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
        Schema::dropIfExists('package_product_items');
    }
};
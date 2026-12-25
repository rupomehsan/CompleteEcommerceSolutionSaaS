<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/OrderManagement/OrderExchange/Database/create_order_exchanges_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_exchanges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->string('exchange_no', 100)->nullable();
            $table->bigInteger('order_id')->nullable();
            $table->bigInteger('order_return_id')->nullable();
            $table->bigInteger('old_product_id')->nullable();
            $table->bigInteger('new_product_id')->nullable();
            $table->string('customer_name', 255)->nullable();
            $table->string('customer_phone', 60)->nullable();
            $table->enum('exchange_status', ['requested','approved','shipped','completed','rejected'])->nullable();
            $table->date('exchange_date')->nullable();
            $table->double('price_difference')->nullable();
            $table->text('reason')->nullable();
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
        Schema::dropIfExists('order_exchanges');
    }
};
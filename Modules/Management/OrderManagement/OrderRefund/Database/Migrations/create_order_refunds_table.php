<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/OrderManagement/OrderRefund/Database/create_order_refunds_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_refunds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->string('refund_no', 100)->nullable();
            $table->bigInteger('order_id')->nullable();
            $table->bigInteger('order_return_id')->nullable();
            $table->string('customer_name', 255)->nullable();
            $table->string('customer_phone', 60)->nullable();
            $table->enum('refund_method', ['original_payment','cash','bkash','nagad','bank','store_credit'])->nullable();
            $table->enum('refund_status', ['pending','approved','processed','rejected'])->nullable();
            $table->date('refund_date')->nullable();
            $table->double('refund_amount')->nullable();
            $table->string('trx_id', 255)->nullable();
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
        Schema::dropIfExists('order_refunds');
    }
};
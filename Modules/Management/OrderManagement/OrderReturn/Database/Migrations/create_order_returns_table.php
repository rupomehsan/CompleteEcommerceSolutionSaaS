<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/OrderManagement/OrderReturn/Database/create_order_returns_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_returns', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->string('return_no', 100)->nullable();
            $table->bigInteger('order_id')->nullable();
            $table->string('customer_name', 255)->nullable();
            $table->string('customer_phone', 60)->nullable();
            $table->enum('reason', ['damaged','wrong_item','not_as_described','size_issue','changed_mind','other'])->nullable();
            $table->enum('return_status', ['requested','approved','pickup_scheduled','received','rejected','completed'])->nullable();
            $table->date('return_date')->nullable();
            $table->integer('quantity')->nullable();
            $table->double('return_amount')->nullable();
            $table->text('pickup_address')->nullable();
            $table->text('items_note')->nullable();
            $table->text('admin_note')->nullable();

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
        Schema::dropIfExists('order_returns');
    }
};
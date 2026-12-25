<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/AccountManagement/AccountTransaction/Database/create_account_transactions_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('account_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->string('voucher_no', 30)->nullable();
            $table->integer('voucher_int_no')->nullable();
            $table->tinyInteger('auto_voucher')->default(0);
            $table->double('amount')->nullable();
            $table->string('comments', 200)->nullable();
            $table->date('trans_date')->nullable();
            $table->enum('trans_type', ['payment','receive','journal_voucher'])->nullable();
            $table->tinyInteger('valid')->default(0);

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
        Schema::dropIfExists('account_transactions');
    }
};
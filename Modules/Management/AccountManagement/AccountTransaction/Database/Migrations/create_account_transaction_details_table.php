<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/Modules/Management/AccountManagement/AccountTransaction/Database/Migrations/create_account_transaction_details_table.php' 
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('account_transaction_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('acc_transaction_id')->nullable();
            $table->integer('dr_adjust_trans_id')->nullable();
            $table->string('dr_adjust_voucher_no', 30)->nullable();
            $table->date('dr_adjust_voucher_date')->nullable();
            $table->integer('cr_adjust_trans_id')->nullable();
            $table->string('cr_adjust_voucher_no', 30)->nullable();
            $table->date('cr_adjust_voucher_date')->nullable();
            $table->integer('dr_gl_ledger')->nullable();
            $table->integer('dr_sub_ledger')->nullable();
            $table->integer('cr_gl_ledger')->nullable();
            $table->integer('cr_sub_ledger')->nullable();
            $table->integer('ref_sub_ledger')->nullable();
            $table->double('amount')->nullable();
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
        Schema::dropIfExists('account_transaction_details');
    }
};
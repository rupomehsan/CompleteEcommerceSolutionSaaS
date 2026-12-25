<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/Modules/Management/AccountManagement/AccountTransaction/Database/Migrations/create_subsidiary_calculations_table.php' 
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('subsidiary_calculations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('transaction_id')->nullable();
            $table->bigInteger('tran_details_id')->nullable();
            $table->integer('particular')->nullable();
            $table->integer('particular_control_group')->nullable();
            $table->integer('particular_sub_ledger_group_id')->nullable();
            $table->date('trans_date')->nullable();
            $table->integer('sub_ledger')->nullable();
            $table->integer('gl_ledger')->nullable();
            $table->string('nature_id', 11)->nullable();
            $table->double('debit_amount')->nullable();
            $table->double('credit_amount')->nullable();
            $table->enum('transaction_type', ['opening','transaction','closing_stock'])->nullable();
            $table->integer('adjust_trans_id')->nullable();
            $table->date('adjust_voucher_date')->nullable();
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
        Schema::dropIfExists('subsidiary_calculations');
    }
};
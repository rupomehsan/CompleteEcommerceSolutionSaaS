<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/AccountManagement/MoneyDeposit/Database/create_money_deposits_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('money_deposits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->date('deposit_date')->nullable();
            $table->string('reference_no', 100)->nullable();
            $table->bigInteger('debit_account_id')->nullable();
            $table->bigInteger('credit_account_id')->nullable();
            $table->double('amount')->nullable();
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
        Schema::dropIfExists('money_deposits');
    }
};
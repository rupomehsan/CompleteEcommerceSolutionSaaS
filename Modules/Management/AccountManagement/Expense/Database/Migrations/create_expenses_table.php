<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/AccountManagement/Expense/Database/create_expenses_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('category_id')->nullable();
            $table->bigInteger('payment_type_id')->nullable();
            $table->bigInteger('account_id')->nullable();
            $table->bigInteger('debit_account_id')->nullable();
            $table->bigInteger('credit_account_id')->nullable();
            $table->string('expense_code', 100)->nullable();
            $table->date('expense_date')->nullable();
            $table->string('reference_no', 100)->nullable();
            $table->string('expense_for', 255)->nullable();
            $table->double('expense_amt')->nullable();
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
        Schema::dropIfExists('expenses');
    }
};
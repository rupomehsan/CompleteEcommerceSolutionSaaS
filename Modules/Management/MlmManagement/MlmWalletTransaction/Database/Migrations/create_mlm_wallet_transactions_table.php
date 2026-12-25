<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/MlmManagement/MlmWalletTransaction/Database/create_mlm_wallet_transactions_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mlm_wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('user_id')->nullable();
            $table->bigInteger('mlm_commission_id')->nullable();
            $table->bigInteger('order_id')->nullable();
            $table->enum('transaction_type', ['commission_credit','withdrawal','commission_reversal','admin_adjustment','other'])->nullable();
            $table->double('amount')->nullable();
            $table->double('balance_after')->nullable();
            $table->string('description', 500)->nullable();
            $table->text('notes')->nullable();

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
        Schema::dropIfExists('mlm_wallet_transactions');
    }
};
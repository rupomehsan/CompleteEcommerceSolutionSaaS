<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/Modules/Management/MlmManagement/MlmWalletTransaction/Database/Migrations/create_mlm_user_wallet_balances_table.php' 
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mlm_user_wallet_balances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('user_id')->nullable();
            $table->double('total_balance')->nullable();
            $table->double('pending_withdrawal')->nullable();
            $table->double('total_earned')->nullable();
            $table->double('total_withdrawn')->nullable();
            $table->timestamp('last_transaction_at')->nullable();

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
        Schema::dropIfExists('mlm_user_wallet_balances');
    }
};
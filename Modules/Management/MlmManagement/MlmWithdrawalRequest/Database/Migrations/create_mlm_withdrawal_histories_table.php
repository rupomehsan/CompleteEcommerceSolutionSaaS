<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/Modules/Management/MlmManagement/MlmWithdrawalRequest/Database/Migrations/create_mlm_withdrawal_histories_table.php' 
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mlm_withdrawal_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('withdrawal_request_id')->nullable();
            $table->bigInteger('user_id')->nullable();
            $table->bigInteger('performed_by')->nullable();
            $table->enum('action', ['created','approved','rejected','processing','completed','cancelled'])->nullable();
            $table->enum('old_status', ['pending','approved','rejected','processing','completed','cancelled'])->nullable();
            $table->enum('new_status', ['pending','approved','rejected','processing','completed','cancelled'])->nullable();
            $table->double('amount')->nullable();
            $table->string('payment_method', 50)->nullable();
            $table->string('transaction_reference', 100)->nullable();
            $table->text('notes')->nullable();
            $table->json('meta')->nullable();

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
        Schema::dropIfExists('mlm_withdrawal_histories');
    }
};
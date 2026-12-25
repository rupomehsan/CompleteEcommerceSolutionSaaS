<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/MlmManagement/MlmWithdrawalRequest/Database/create_mlm_withdrawal_requests_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mlm_withdrawal_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('user_id')->nullable();
            $table->bigInteger('processed_by')->nullable();
            $table->bigInteger('wallet_transaction_id')->nullable();
            $table->double('amount')->nullable();
            $table->string('payment_method', 50)->nullable();
            $table->text('payment_details')->nullable();
            $table->enum('request_status', ['pending','approved','rejected','processing','completed'])->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->text('admin_notes')->nullable();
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
        Schema::dropIfExists('mlm_withdrawal_requests');
    }
};
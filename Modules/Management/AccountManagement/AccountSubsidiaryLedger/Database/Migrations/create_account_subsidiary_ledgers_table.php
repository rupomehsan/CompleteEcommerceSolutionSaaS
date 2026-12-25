<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/AccountManagement/AccountSubsidiaryLedger/Database/create_account_subsidiary_ledgers_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('account_subsidiary_ledgers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('account_type_id')->nullable();
            $table->bigInteger('group_id')->nullable();
            $table->string('name', 255)->nullable();
            $table->string('ledger_code', 100)->nullable();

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
        Schema::dropIfExists('account_subsidiary_ledgers');
    }
};
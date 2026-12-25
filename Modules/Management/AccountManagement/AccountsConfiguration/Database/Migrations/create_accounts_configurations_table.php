<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/AccountManagement/AccountsConfiguration/Database/create_accounts_configurations_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('accounts_configurations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->string('account_name', 255)->nullable();
            $table->enum('account_type', ['control_group','subsidiary_ledger','general_ledger'])->nullable();
            $table->string('account_code', 20)->nullable();
            $table->text('description')->nullable();
            $table->integer('sort_order')->nullable();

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
        Schema::dropIfExists('accounts_configurations');
    }
};
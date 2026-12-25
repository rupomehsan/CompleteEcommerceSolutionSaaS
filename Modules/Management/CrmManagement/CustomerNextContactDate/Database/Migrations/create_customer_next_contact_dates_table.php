<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/CrmManagement/CustomerNextContactDate/Database/create_customer_next_contact_dates_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customer_next_contact_dates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->bigInteger('customer_id')->nullable();
            $table->bigInteger('employee_id')->nullable();
            $table->date('next_date')->nullable();
            $table->enum('contact_status', ['pending','missed','done'])->nullable();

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
        Schema::dropIfExists('customer_next_contact_dates');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/MlmManagement/PassiveIncomeContent/Database/create_passive_income_contents_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('passive_income_contents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->string('header_title', 255)->nullable();
            $table->string('header_subtitle', 255)->nullable();
            $table->text('intro_text')->nullable();
            $table->string('what_is_title', 255)->nullable();
            $table->text('what_is_text')->nullable();
            $table->string('how_title', 255)->nullable();
            $table->text('how_text')->nullable();
            $table->string('seller_code_title', 255)->nullable();
            $table->text('seller_code_text')->nullable();
            $table->string('why_title', 255)->nullable();
            $table->text('why_text')->nullable();
            $table->string('commission_title', 255)->nullable();
            $table->longtext('commission_table_html')->nullable();
            $table->text('conclusion_text')->nullable();
            $table->string('terms_title', 255)->nullable();
            $table->longtext('terms_html')->nullable();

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
        Schema::dropIfExists('passive_income_contents');
    }
};
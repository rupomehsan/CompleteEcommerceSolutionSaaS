<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/WebsiteManagement/TermsAndPolicy/Database/create_terms_and_policies_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('terms_and_policies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->longtext('terms')->nullable();
            $table->string('terms_bg', 255)->nullable();
            $table->longtext('privacy_policy')->nullable();
            $table->string('privacy_policy_bg', 255)->nullable();
            $table->longtext('shipping_policy')->nullable();
            $table->string('shipping_policy_bg', 255)->nullable();
            $table->longtext('return_policy')->nullable();
            $table->string('return_policy_bg', 255)->nullable();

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
        Schema::dropIfExists('terms_and_policies');
    }
};
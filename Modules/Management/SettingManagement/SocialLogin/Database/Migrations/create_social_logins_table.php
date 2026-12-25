<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/SettingManagement/SocialLogin/Database/create_social_logins_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('social_logins', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->tinyInteger('fb_login_status')->default(0);
            $table->string('fb_app_id', 255)->nullable();
            $table->string('fb_app_secret', 255)->nullable();
            $table->string('fb_redirect_url', 100)->nullable();
            $table->tinyInteger('gmail_login_status')->default(0);
            $table->string('gmail_client_id', 255)->nullable();
            $table->string('gmail_secret_id', 255)->nullable();
            $table->string('gmail_redirect_url', 100)->nullable();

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
        Schema::dropIfExists('social_logins');
    }
};
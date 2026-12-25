<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     php artisan migrate --path='/app/Modules/Management/WebsiteManagement/PromotionalBanner/Database/create_promotional_banners_table.php'
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('promotional_banners', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->string('title', 255)->nullable();
            $table->string('heading', 255)->nullable();
            $table->string('icon', 255)->nullable();
            $table->string('heading_color', 100)->nullable();
            $table->string('title_color', 100)->nullable();
            $table->string('description', 255)->nullable();
            $table->string('description_color', 100)->nullable();
            $table->string('url', 100)->nullable();
            $table->string('btn_text', 100)->nullable();
            $table->string('btn_text_color', 100)->nullable();
            $table->string('btn_bg_color', 100)->nullable();
            $table->string('background_color', 100)->nullable();
            $table->string('background_image', 255)->nullable();
            $table->string('product_image', 255)->nullable();
            $table->string('video_url', 100)->nullable();
            $table->datetime('started_at')->nullable();
            $table->datetime('end_at')->nullable();
            $table->string('time_bg_color', 100)->nullable();
            $table->string('time_font_color', 100)->nullable();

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
        Schema::dropIfExists('promotional_banners');
    }
};
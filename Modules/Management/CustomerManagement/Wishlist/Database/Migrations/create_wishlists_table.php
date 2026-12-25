<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Products a signed-in storefront customer has hearted (Professional). Guests keep theirs in the browser and it is merged at login.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop
            $table->unsignedBigInteger('user_id')->nullable();             // users.id of the customer
            $table->unsignedBigInteger('product_id')->nullable();
            $table->timestamps();
            $table->unique(['tenant_id', 'user_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Storefront customers are users with the "Customer" role (Professional shops): they log in with a mobile number
// or an e-mail, so `users` gets a phone and a last-login time, and the name / e-mail columns get room for real values.
// Named without a date so it sorts after the (undated) create_users_table.php.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name', 120)->nullable()->change();
            $table->string('email', 150)->nullable()->change();
        });

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 20)->nullable()->after('email');
                $table->unique(['tenant_id', 'phone']);               // one account per mobile number in a shop
            }
            if (!Schema::hasColumn('users', 'last_login_at')) {
                $table->dateTime('last_login_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'phone']);
            $table->dropColumn(['phone', 'last_login_at']);
        });
    }
};

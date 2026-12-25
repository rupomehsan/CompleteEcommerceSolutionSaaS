<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// The saved delivery place of a customer: division joins the district / station columns that were already there.
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('customers', 'division')) {
            Schema::table('customers', fn (Blueprint $t) => $t->string('division', 100)->nullable());
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('customers', 'division')) {
            Schema::table('customers', fn (Blueprint $t) => $t->dropColumn('division'));
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Every plan sells one package (config/packages.php): basic, medium or pro.
 * Several plans may share a package, e.g. a small and a large Medium plan.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('plans', 'package')) {
            Schema::table('plans', function (Blueprint $table) {
                $table->string('package', 20)->default('basic')->after('slug')->index();
            });
        }

        // Plans made before packages existed (this app started from the multi-product shop)
        foreach (config('packages.legacy_plans.multi', []) as $slug => $package) {
            DB::table('plans')->where('slug', $slug)->update(['package' => $package]);
        }
        DB::table('plans')->where('slug', 'pro')->update(['package' => 'pro']);
    }

    public function down(): void
    {
        Schema::table('plans', fn (Blueprint $table) => $table->dropColumn('package'));
    }
};

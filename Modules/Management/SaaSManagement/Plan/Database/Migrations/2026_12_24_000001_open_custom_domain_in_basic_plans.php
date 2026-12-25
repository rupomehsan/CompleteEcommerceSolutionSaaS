<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Own domain is now part of every package, Basic included. Only the
 * custom_domain flag of Basic plans changes; prices and other limits set from
 * the platform panel stay as they are.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->set(true);
    }

    public function down(): void
    {
        $this->set(false);
    }

    private function set(bool $open): void
    {
        DB::table('plans')->where('package', 'basic')->get(['id', 'limits'])->each(function ($plan) use ($open) {
            $limits = json_decode($plan->limits ?? '[]', true) ?: [];
            $limits['custom_domain'] = $open;
            DB::table('plans')->where('id', $plan->id)->update(['limits' => json_encode($limits)]);
        });
    }
};

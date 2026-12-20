<?php

namespace App\Console\Commands\Saas;

use App\Tenancy\DomainVerifier;
use Modules\Management\SaaSManagement\Tenant\Database\Models\TenantDomainModel as Domain;

class VerifyDomains extends SaasCommand
{
    protected $signature = 'saas:verify-domains';
    protected $description = 'Re-check DNS for custom domains added in the last 7 days that are not verified yet';

    public function handle(DomainVerifier $verifier): int
    {
        $verified = 0;

        Domain::with('tenant')->whereNull('verified_at')->where('created_at', '>=', now()->subDays(7))
            ->each(function (Domain $d) use ($verifier, &$verified) {
                if ($verifier->verify($d)) {
                    $verified++;
                    $this->notify($d->tenant, "ডোমেইন যাচাই হয়েছে: {$d->domain}",
                        "{$d->domain} এখন আপনার শপের সাথে যুক্ত। চাইলে অ্যাডমিন থেকে এটিকে প্রধান ডোমেইন করুন।", '/admin#/domains', 'ডোমেইন');
                }
            });

        $this->info("Verified: {$verified}");

        return self::SUCCESS;
    }
}

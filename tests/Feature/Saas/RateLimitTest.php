<?php

namespace Tests\Feature\Saas;

use Illuminate\Support\Facades\Mail;
use Tests\TenancyTestCase;

/**
 * Each SaaS limiter has its own counter. A plain throttle:N,M shares one
 * counter per IP across routes, so checking a shop name while typing used to
 * use up the send-OTP allowance (5) and block signup.
 */
class RateLimitTest extends TenancyTestCase
{
    public function test_checking_slugs_does_not_block_sending_the_otp(): void
    {
        Mail::fake();

        for ($i = 0; $i < 10; $i++) {
            $this->getJson($this->centralUrl('api/saas/check-slug?slug=shop' . $i))->assertOk();
        }

        $this->postJson($this->centralUrl('api/saas/signup/send-otp'), ['email' => 'merchant@shop.test'])->assertOk();
    }

    public function test_send_otp_keeps_its_own_limit(): void
    {
        Mail::fake();

        for ($i = 0; $i < 5; $i++) {
            $this->postJson($this->centralUrl('api/saas/signup/send-otp'), ['email' => "m{$i}@shop.test"])->assertOk();
        }

        $this->postJson($this->centralUrl('api/saas/signup/send-otp'), ['email' => 'm6@shop.test'])->assertStatus(429);
    }
}

<?php

namespace Tests\Feature\Saas;

use App\Tenancy\TenantManager;
use Tests\TenancyTestCase;

/** F1.2 — TenantManager context handling. */
class TenantManagerTest extends TenancyTestCase
{
    public function test_run_as_restores_previous_context_even_on_exception(): void
    {
        $a = $this->makeTenant('tm-a');
        $b = $this->makeTenant('tm-b');
        $tm = app(TenantManager::class);

        $tm->set($a);
        try {
            $tm->runAs($b, function () use ($tm, $b) {
                $this->assertSame($b->id, $tm->id());
                throw new \LogicException('boom');
            });
        } catch (\LogicException) {
        }

        $this->assertSame($a->id, $tm->id());
    }

    public function test_central_mode_and_helpers(): void
    {
        $a = $this->makeTenant('tm-c');

        $this->assertNull(tenant());
        $this->assertSame('tcentral:x', tenant_key('x'));

        tenancy()->runAs($a, fn () => $this->assertSame('t' . $a->id . ':x', tenant_key('x')));

        tenancy()->enterCentral();
        $this->assertTrue(tenancy()->isCentral());
        tenancy()->runAs($a, fn () => $this->assertFalse(tenancy()->isCentral()));
        $this->assertTrue(tenancy()->isCentral(), 'central mode is restored after runAs');
    }

    public function test_push_and_pop_nest(): void
    {
        $a = $this->makeTenant('tm-d');
        $b = $this->makeTenant('tm-e');

        tenancy()->set($a);
        tenancy()->push($b);
        tenancy()->push(null, true);
        $this->assertTrue(tenancy()->isCentral());
        tenancy()->pop();
        $this->assertSame($b->id, tenancy()->id());
        tenancy()->pop();
        $this->assertSame($a->id, tenancy()->id());
    }
}

<?php

namespace Tests\Feature\Saas;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Tests\TenancyTestCase;

/** Queued jobs run inside the shop they were dispatched from. */
class QueueTenancyTest extends TenancyTestCase
{
    public function test_sync_job_keeps_the_shop_and_does_not_clear_it(): void
    {
        $a = $this->makeTenant('queue-a');

        tenancy()->runAs($a, function () use ($a) {
            dispatch(fn () => Cache::put('job-tenant', tenancy()->id()));
            $this->assertSame($a->id, tenancy()->id(), 'request context survives a sync job');
        });

        $this->assertSame($a->id, Cache::get('job-tenant'));
    }

    public function test_worker_job_restores_the_shop_from_its_payload(): void
    {
        $a = $this->makeTenant('queue-b');

        // dispatch() sends the job when the PendingDispatch is destroyed: keep it a statement inside runAs
        tenancy()->runAs($a, function () {
            dispatch(fn () => Cache::put('worker-tenant', tenancy()->id()))->onConnection('database');
        });

        $this->assertNull(tenancy()->id(), 'worker starts without a shop');
        Artisan::call('queue:work', ['connection' => 'database', '--once' => true, '--stop-when-empty' => true]);

        $this->assertSame($a->id, Cache::get('worker-tenant'));
        $this->assertNull(tenancy()->id(), 'context is cleared again after the job');
    }
}

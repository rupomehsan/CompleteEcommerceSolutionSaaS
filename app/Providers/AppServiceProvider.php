<?php

namespace App\Providers;

use App\Tenancy\TenantManager;
use Illuminate\Pagination\Paginator;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Queue\Queue as BaseQueue;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\ServiceProvider;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // One "current shop" per request / per job
        $this->app->singleton(TenantManager::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();

        $this->registerTenantAwareQueue();
    }

    /**
     * Every queued job remembers the shop it was dispatched from, and runs
     * inside that shop again — on a worker or on the sync driver alike.
     */
    private function registerTenantAwareQueue(): void
    {
        BaseQueue::createPayloadUsing(function () {
            $tenancy = $this->app->make(TenantManager::class);

            return [
                'tenant_id'      => $tenancy->id(),
                'tenant_central' => $tenancy->isCentral(),
            ];
        });

        Queue::before(function (JobProcessing $event) {
            $payload = $event->job->payload();
            $tenant  = !empty($payload['tenant_id']) ? Tenant::find($payload['tenant_id']) : null;

            $this->app->make(TenantManager::class)->push($tenant, (bool) ($payload['tenant_central'] ?? false));
        });

        // Alert on failed jobs (provisioning, mails…), with the shop in the log context
        Queue::failing(function (\Illuminate\Queue\Events\JobFailed $event) {
            $context = ['job' => $event->job->resolveName(), 'tenant_id' => $event->job->payload()['tenant_id'] ?? null, 'error' => $event->exception->getMessage()];
            \Illuminate\Support\Facades\Log::critical('Queued job failed', $context);

            if ($to = config('tenancy.alert_email')) {
                try {
                    \Illuminate\Support\Facades\Mail::to($to)->send(new \Modules\Mail\SaasNoticeMail('Job failed: ' . $context['job'], json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)));
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        });

        $restore = fn () => $this->app->make(TenantManager::class)->pop();
        Queue::after($restore);
        Queue::exceptionOccurred($restore);
    }
}

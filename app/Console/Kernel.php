<?php

namespace App\Console;


use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The commands provided by your application.
     */
    protected $commands = [
        \Modules\Commands\ModelingDirectory::class,
        \Modules\Commands\TableModelingCommand::class,
        \Modules\Commands\RunModuleCommands::class,
        \Modules\Commands\DeleteModuleCommand::class,
        \Modules\Commands\DeleteTableCommand::class,
        \Modules\Commands\DeleteModulesCommand::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // SaaS billing lifecycle (needs: * * * * * php artisan schedule:run)
        $schedule->command('saas:send-trial-reminders')->dailyAt('09:00')->withoutOverlapping();
        $schedule->command('saas:apply-plan-changes')->hourly()->withoutOverlapping();
        $schedule->command('saas:generate-renewal-invoices')->dailyAt('00:10')->withoutOverlapping();
        $schedule->command('saas:mark-past-due')->dailyAt('00:20')->withoutOverlapping();
        $schedule->command('saas:suspend-overdue')->dailyAt('00:30')->withoutOverlapping();
        $schedule->command('saas:verify-domains')->everyTenMinutes()->withoutOverlapping();
        // Report only; deleting data needs a manual `php artisan saas:purge-cancelled --force`
        $schedule->command('saas:purge-cancelled')->weeklyOn(0, '03:00')->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');
        $this->load(__DIR__ . '/../../Modules/Commands');

        require base_path('routes/console.php');
    }
}

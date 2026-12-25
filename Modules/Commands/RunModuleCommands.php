<?php

namespace Modules\Commands;


use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class RunModuleCommands extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:modules';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = base_path(file_exists(base_path('docs/Command.txt')) ? 'docs/Command.txt' : 'docs/command.txt');

        if (!file_exists($filePath)) {
            $this->error("docs/command.txt file not found.");
            return 1;
        }

        $rawLines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        $commands = [];

        foreach ($rawLines as $line) {
            $trimmed = trim($line);

            // Skip comment block lines like: /* --- */, // --- or empty comments
            if (
                $trimmed === '' ||
                str_starts_with($trimmed, '//') ||
                str_starts_with($trimmed, '/*') ||
                str_starts_with($trimmed, '|') ||
                str_starts_with($trimmed, '*') ||
                str_starts_with($trimmed, '*/')
            ) {
                continue;
            }

            $commands[] = $trimmed;
        }

        foreach ($commands as $cmd) {
            $this->info("Executing: $cmd");

            $process = Process::fromShellCommandline($cmd, base_path());
            $process->setTimeout(600);
            $process->run();

            if ($process->isSuccessful()) {
                $this->line($process->getOutput());
            } else {
                $this->error("Error running: $cmd");
                $this->error($process->getErrorOutput());
            }
        }

        $this->info("All commands finished.");
        return 0;
    }
}

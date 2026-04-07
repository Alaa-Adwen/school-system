<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class StopJarvis extends Command
{
    protected $signature = 'jarvis:stop';
    protected $description = 'Stop the Jarvis AI assistant';

    public function handle()
    {
        if (PHP_OS_FAMILY === 'Windows') {
            exec('taskkill /F /IM python.exe');
        } else {
            exec('pkill -f run.py');
        }

        $this->info('Jarvis stopped.');
    }
}

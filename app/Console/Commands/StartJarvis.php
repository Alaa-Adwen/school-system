<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class StartJarvis extends Command
{
    protected $signature = 'jarvis:start';
    protected $description = 'Start the Jarvis AI assistant';

    public function handle()
    {
        $pythonScript = base_path('python/run.py');
        $pythonPath = 'python'; // or full path like 'C:/Python311/python.exe'

        if (PHP_OS_FAMILY === 'Windows') {
            pclose(popen("start /B python \"{$pythonScript}\" > NUL 2>&1", 'r'));
        } else {
            exec("python3 \"{$pythonScript}\" > /dev/null 2>&1 &");
        }

        $this->info('Jarvis started in background.');
    }
}

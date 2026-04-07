<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class JarvisController extends Controller
{
    private $pythonApi = 'http://127.0.0.1:5000';

    public function start()
    {
        $pythonScript = base_path('python/run.py');
        $pythonPath = base_path('python/Ai/Scripts/python.exe');

        if (!file_exists($pythonPath)) {
            return response()->json(['error' => 'Python not found at: ' . $pythonPath]);
        }
        if (!file_exists($pythonScript)) {
            return response()->json(['error' => 'Script not found at: ' . $pythonScript]);
        }

        pclose(popen("start /B \"{$pythonPath}\" \"{$pythonScript}\" > NUL 2>&1", 'r'));

        return response()->json(['status' => 'Jarvis started']);
    }

    public function stop()
    {
        exec('taskkill /F /IM python.exe');
        return response()->json(['status' => 'Jarvis stopped']);
    }

    public function status()
    {
        try {
            $response = Http::timeout(2)->get("{$this->pythonApi}/ping");
            return response()->json(['running' => $response->successful()]);
        } catch (\Exception $e) {
            return response()->json(['running' => false, 'error' => $e->getMessage()]);
        }
    }
}

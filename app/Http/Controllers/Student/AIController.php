<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AIController extends Controller
{
    public function analyze(Request $request)
    {
        $time = $request->time ?? 0;
        $answers = $request->answers ?? 0;

        // 🧠 مسار سكربت Python
        $path = base_path('ai/realtime_ai.py');

        // 🧠 مسار Python
        $python = "\"C:\\Users\\MSI-15\\AppData\\Local\\Programs\\Python\\Python311\\python.exe\"";

        // 🧠 الأمر
        $command = "$python \"$path\" $time $answers";

        // 🔥 تنفيذ Python
        $output = shell_exec($command . " 2>&1");

        $output = trim($output);

        // 🧠 fallback (لو صار خطأ)
        $action = 'none';
        $message = '';

        if ($output && str_contains($output, ',')) {

            // تنظيف
            $lines = explode("\n", $output);
            $lastLine = end($lines);

            $result = explode(",", trim($lastLine));

            if (count($result) >= 1) {
                $action = $result[0] ?? 'none';
                $message = $result[1] ?? '';
            }
        }

        return response()->json([
            'action' => $action,
            'message' => $message
        ]);
    }
}
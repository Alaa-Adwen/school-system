<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->enum('learning_level', ['low', 'medium', 'high'])->nullable();
            $table->string('disability_type')->nullable();
            $table->float('response_time')->nullable();
            $table->float('accuracy')->nullable();
            $table->float('error_rate')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['learning_level', 'disability_type', 'response_time', 'accuracy', 'error_rate']);
        });
    }
};

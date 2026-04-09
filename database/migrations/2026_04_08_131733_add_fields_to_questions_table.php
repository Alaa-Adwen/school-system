<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->enum('type', ['mcq', 'true_false', 'essay'])->default('mcq')->after('question_text');
            $table->string('correct_answer')->nullable()->after('type');
            $table->json('options')->nullable()->after('correct_answer');
            $table->enum('difficulty', ['low', 'medium', 'high'])->default('medium')->after('options');
            $table->string('learning_type')->nullable()->after('difficulty');
        });
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn(['type', 'correct_answer', 'options', 'difficulty', 'learning_type']);
        });
    }
};

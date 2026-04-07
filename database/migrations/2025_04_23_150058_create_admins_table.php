    $table->id();
    $table->foreignId('student_exam_id')->constrained('student_exams')->onDelete('cascade');
    $table->foreignId('question_id')->constrained('questions')->onDelete('cascade');
    $table->text('answer_text')->nullable();
    $table->integer('marks_awarded')->default(0);
    $table->timestamps();<?php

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
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};

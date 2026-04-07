<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;
    protected $fillable = [
        'exam_id',
        'question_text',
        'type',
        'marks',
        'correct_answer',  // ← add
        'options',         // ← add
    ];
    protected $casts = [
        'options' => 'array', // تخزين خيارات MCQ كـ JSON
    ];


    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}

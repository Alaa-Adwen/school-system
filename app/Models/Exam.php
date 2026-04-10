<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'teacher_id',
        'start_time',
        'end_time',
        'status',
        'total_marks',
        'duration',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];


    public function questions()
    {
        return $this->hasMany(\App\Models\Question::class);
    }
    public function studentExams()
    {
        return $this->hasMany(StudentExam::class);
    }
}

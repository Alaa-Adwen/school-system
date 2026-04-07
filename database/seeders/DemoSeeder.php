<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Exam;
use App\Models\Question;
use App\Models\StudentExam;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // ==============================
        // 👑 Admin
        // ==============================
        User::create([
            'name' => 'Admin',
            'email' => 'admin@school.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        // ==============================
        // 📚 Subject
        // ==============================
        $subject = Subject::create([
            'name' => 'رياضيات',
        ]);

        // ==============================
        // 👨‍🏫 Teacher
        // ==============================
        $teacherUser = User::create([
            'name' => 'Teacher User',
            'email' => 'teacher@school.com',
            'password' => Hash::make('123456'),
            'role' => 'teacher',
        ]);

        $teacher = Teacher::create([
            'name' => 'Teacher User',
            'user_id' => $teacherUser->id,
            'national_id' => '111111111',
            'specialization' => 'رياضيات',
            'subject_id' => $subject->id,
            'job_number' => 'T-001',
            'tasks' => 'متابعة الطلاب',
        ]);

        // ==============================
        // 🎓 Students
        // ==============================
        $students = [];

        for ($i = 1; $i <= 5; $i++) {

            $user = User::create([
                'name' => "طالب $i",
                'email' => "student$i@school.com",
                'password' => Hash::make('123456'),
                'role' => 'student',
            ]);

            $student = Student::create([
                'name' => "طالب $i",
                'user_id' => $user->id,
                'national_id' => "99999$i",

                'gender' => 'ذكر',
                'birth_date' => '2015-01-01',
                'entry_date' => now(),

                'status' => 'مواطن',
                'academic_year' => '2025',

                'address' => 'Nablus',
                'phone' => '0599999999',
            ]);

            $students[] = $student;
        }

        // ==============================
        // 📝 Exams
        // ==============================
        $exam1 = Exam::create([
            'title' => 'اختبار سهل',
            'teacher_id' => $teacher->id,
            'total_marks' => 100,
            'start_time' => now(),
            'end_time' => now()->addHour(),
            'status' => 'published',
        ]);

        $exam2 = Exam::create([
            'title' => 'اختبار متوسط',
            'teacher_id' => $teacher->id,
            'total_marks' => 100,
            'start_time' => now(),
            'end_time' => now()->addHour(),
            'status' => 'published',
        ]);

        // ==============================
        // ❓ Questions
        // ==============================
        for ($i = 1; $i <= 3; $i++) {
            Question::create([
                'exam_id' => $exam1->id,
                'question_text' => "سؤال $i (سهل)",
                'marks' => 10,
            ]);

            Question::create([
                'exam_id' => $exam2->id,
                'question_text' => "سؤال $i (متوسط)",
                'marks' => 10,
            ]);
        }

        // ==============================
        // 📊 Results (مهم جداً للشارت)
        // ==============================
        $scores = [95, 80, 60, 45, 30];

        foreach ($students as $index => $student) {

            StudentExam::create([
                'student_id' => $student->id,
                'exam_id' => $exam1->id,
                'total_score' => $scores[$index],
            ]);

            StudentExam::create([
                'student_id' => $student->id,
                'exam_id' => $exam2->id,
                'total_score' => rand(40, 100),
            ]);
        }
    }
}
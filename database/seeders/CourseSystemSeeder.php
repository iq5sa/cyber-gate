<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{
    Course,
    CourseCategory,
    Lesson,
    Exam,
    Question,
    Answer,
    Enrollment,
    ExamAttempt,
    User
};
use Illuminate\Support\Str;

class CourseSystemSeeder extends Seeder
{
    public function run(): void
    {
        // 🔹 Categories
        $categories = [
            'الأمن السيبراني',
            'الشبكات',
            'البرمجة',
            'الاختراق الأخلاقي'
        ];

        foreach ($categories as $catName) {
            CourseCategory::create(['name' => $catName]);
        }

        $users = User::take(5)->get();

        // 🔹 Courses
        Course::factory()->count(3)->create()->each(function ($course) use ($users) {

            // 📖 Lessons
            for ($i = 1; $i <= 5; $i++) {
                Lesson::create([
                    'course_id' => $course->id,
                    'title' => "الدرس {$i}",
                    'content' => "محتوى الدرس {$i} - شرح مفصل حول المفاهيم الأمنية.",
                    'video_url' => 'https://example.com/video.mp4',
                    'order' => $i,
                ]);
            }

            // 🧪 Exam
            $exam = Exam::create([
                'course_id' => $course->id,
                'title' => "اختبار {$course->title}",
                'passing_score' => 60,
            ]);

            // ❓ Questions + Answers
            for ($q = 1; $q <= 5; $q++) {

                $question = Question::create([
                    'exam_id' => $exam->id,
                    'question' => "سؤال {$q} متعلق بالدورة",
                    'type' => 'mcq',
                ]);

                $correctIndex = rand(1, 4);

                for ($a = 1; $a <= 4; $a++) {
                    Answer::create([
                        'question_id' => $question->id,
                        'answer' => "إجابة {$a}",
                        'is_correct' => $a === $correctIndex,
                    ]);
                }
            }

            // 📝 Enrollments + Attempts
            foreach ($users as $user) {

                $enrollment = Enrollment::create([
                    'user_id' => $user->id,
                    'course_id' => $course->id,
                    'progress' => rand(30, 100),
                    'is_completed' => rand(0, 1),
                    'completed_at' => now(),
                ]);

                // 📊 Exam Attempt
                $score = rand(40, 100);

                $result = match (true) {
                    $score >= 90 => 'excellent',
                    $score >= 75 => 'very_good',
                    $score >= 60 => 'good',
                    default => 'failed',
                };

                ExamAttempt::create([
                    'user_id' => $user->id,
                    'exam_id' => $exam->id,
                    'score' => $score,
                    'result' => $result,
                    'submitted_at' => now(),
                ]);
            }
        });
    }
}

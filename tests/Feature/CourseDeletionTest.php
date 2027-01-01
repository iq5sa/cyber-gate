<?php

namespace Tests\Feature;

use App\Filament\Resources\CourseResource\Pages\EditCourse;
use App\Filament\Resources\CourseResource\Pages\ListCourses;
use App\Filament\Resources\ExamResource\Pages\EditExam;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Exam;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class CourseDeletionTest extends TestCase
{
    use DatabaseMigrations; // the migration tests change tables, which a wrapping transaction would block

    private const MIGRATION = 'migrations/2027_01_01_160000_add_course_foreign_keys.php';

    private function course(): Course
    {
        $category = CourseCategory::create(['name' => 'الأمن']);
        $course = Course::create(['title' => 'Phishing basics', 'category_id' => $category->id]);
        $course->lessons()->create(['title' => 'One']);
        $exam = Exam::create(['course_id' => $course->id, 'title' => 'Final exam']);
        $exam->questions()->create(['question' => 'Q'])->answers()->create(['answer' => 'A', 'is_correct' => true]);

        return $course;
    }

    private function addResult(Course $course): void
    {
        $course->exam->attempts()->create(['user_id' => User::factory()->create()->id, 'score' => 80, 'result' => 'good']);
    }

    public function test_deleting_a_course_removes_its_content(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(EditCourse::class, ['record' => $this->course()->id])->callAction(DeleteAction::class);

        foreach (['courses', 'lessons', 'exams', 'questions', 'answers'] as $table) {
            $this->assertDatabaseEmpty($table);
        }
    }

    public function test_course_and_exam_with_learner_results_cannot_be_deleted(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $course = $this->course();
        $this->addResult($course);

        Livewire::test(EditCourse::class, ['record' => $course->id])->callAction(DeleteAction::class)->assertNotified();
        Livewire::test(EditExam::class, ['record' => $course->exam->id])->callAction(DeleteAction::class)->assertNotified();
        Livewire::test(ListCourses::class)
            ->selectTableRecords([$course])
            ->callAction(TestAction::make(DeleteBulkAction::class)->table()->bulk())
            ->assertNotified();

        foreach (['courses', 'lessons', 'exams', 'questions', 'answers', 'exam_attempts'] as $table) {
            $this->assertDatabaseCount($table, 1);
        }
    }

    public function test_migration_clears_leftover_content_and_keeps_the_rest(): void
    {
        $migration = require database_path(self::MIGRATION);
        $migration->down();

        $this->addResult($this->course());
        $deleted = $this->course();
        DB::table('courses')->delete($deleted->id);

        $migration->up();

        foreach (['lessons', 'exams', 'questions', 'answers', 'exam_attempts'] as $table) {
            $this->assertDatabaseCount($table, 1);
        }
    }

    public function test_migration_stops_before_touching_stranded_results(): void
    {
        $migration = require database_path(self::MIGRATION);
        $migration->down();

        $course = $this->course();
        $this->addResult($course);
        DB::table('courses')->delete($course->id);

        try {
            $migration->up();
            $this->fail('The migration should have stopped.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('1 exam results', $exception->getMessage());
        }

        foreach (['lessons', 'exams', 'questions', 'answers', 'exam_attempts'] as $table) {
            $this->assertDatabaseCount($table, 1);
        }

        // It works once the results have their course back
        DB::table('courses')->insert($course->only(['id', 'title', 'category_id']));
        $migration->up();
        $this->assertDatabaseCount('exam_attempts', 1);
    }
}

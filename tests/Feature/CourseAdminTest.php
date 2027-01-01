<?php

namespace Tests\Feature;

use App\Filament\Resources\CourseResource\Pages\EditCourse;
use App\Filament\Resources\EnrollmentResource\Pages\CreateEnrollment;
use App\Filament\Resources\ExamAttemptResource\Pages\ListExamAttempts;
use App\Filament\Resources\ExamResource\Pages\ListExams;
use App\Filament\Resources\QuestionResource\Pages\EditQuestion;
use App\Filament\Resources\QuestionResource\RelationManagers\AnswersRelationManager;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Exam;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use MWGuerra\FileManager\Models\FileSystemItem;
use Tests\TestCase;

class CourseAdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->actingAs($this->admin);

        $category = CourseCategory::create(['name' => 'الأمن']);
        $this->course = Course::create(['title' => 'Phishing basics', 'category_id' => $category->id]);
    }

    public function test_every_course_screen_opens(): void
    {
        foreach (['courses', 'course-categories', 'lessons', 'exams', 'questions', 'enrollments', 'exam-attempts'] as $screen) {
            $this->get("/admin/$screen")->assertOk();
        }
    }

    public function test_exam_results_screen_lists_attempts(): void
    {
        $exam = Exam::create(['course_id' => $this->course->id, 'title' => 'Final exam']);
        $attempt = $exam->attempts()->create(['user_id' => $this->admin->id, 'score' => 80, 'result' => 'very_good', 'submitted_at' => now()]);

        Livewire::test(ListExamAttempts::class)->assertCanSeeTableRecords([$attempt])->assertSee('80%')->assertSee('جيد جدًا');
    }

    public function test_answers_can_be_added_to_a_question(): void
    {
        $exam = Exam::create(['course_id' => $this->course->id, 'title' => 'Final exam']);
        $question = $exam->questions()->create(['question' => 'Is it safe?']);
        Livewire::test(ListExams::class)->assertTableColumnStateSet('ready', false, $exam);

        Livewire::test(AnswersRelationManager::class, ['ownerRecord' => $question, 'pageClass' => EditQuestion::class])
            ->callAction(TestAction::make('create')->table(), ['answer' => 'No', 'is_correct' => true])
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('answers', ['question_id' => $question->id, 'answer' => 'No', 'is_correct' => true]);
        Livewire::test(ListExams::class)->assertTableColumnStateSet('ready', true, $exam);
    }

    public function test_uploaded_video_can_be_picked_for_a_lesson(): void
    {
        $lesson = $this->course->lessons()->create(['title' => 'One', 'video_url' => 'https://example.com/old.mp4', 'order' => 1]);
        FileSystemItem::create(['name' => 'intro.mp4', 'type' => 'file', 'file_type' => 'video', 'storage_path' => 'uploads/x.mp4']);

        // The outside link already on the lesson survives an unrelated save
        Livewire::test(EditCourse::class, ['record' => $this->course->id])->call('save')->assertHasNoFormErrors();
        $this->assertSame('https://example.com/old.mp4', $lesson->refresh()->video_url);

        Livewire::test(EditCourse::class, ['record' => $this->course->id])
            ->set("data.lessons.record-$lesson->id.video_url", 'uploads/x.mp4')
            ->call('save')->assertHasNoFormErrors();
        $this->assertSame('uploads/x.mp4', $lesson->refresh()->video_url);
    }

    public function test_admin_can_enroll_a_user_once(): void
    {
        $learner = User::factory()->create();
        $data = ['user_id' => $learner->id, 'course_id' => $this->course->id];

        Livewire::test(CreateEnrollment::class)->fillForm($data)->call('create')->assertHasNoFormErrors();
        $this->assertDatabaseHas('enrollments', $data);

        Livewire::test(CreateEnrollment::class)->fillForm($data)->call('create')->assertHasFormErrors(['course_id']);
    }
}

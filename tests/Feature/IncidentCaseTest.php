<?php

namespace Tests\Feature;

use App\Enums\CaseStatus;
use App\Filament\Resources\ReportResource\Pages\ListReports;
use App\Filament\Resources\ReportResource\Pages\ViewReport;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use LogicException;
use Tests\TestCase;

class IncidentCaseTest extends TestCase
{
    use RefreshDatabase;

    private function report(string $reference = 'R-20270101-ABCDEF12'): Report
    {
        return Report::create([
            'email' => 'Reporter@example.com',
            'reporter_role' => 'employee',
            'title' => 'Private title',
            'description' => 'Private description',
            'reference' => $reference,
        ]);
    }

    public function test_case_goes_from_arrival_to_closure_with_history(): void
    {
        $staff = User::factory()->responder()->create(['name' => 'Sara']);
        $report = $this->report();
        $this->actingAs($staff);

        $page = Livewire::test(ViewReport::class, ['record' => $report->id])
            ->callAction('assign', ['assigned_to' => $staff->id])->assertHasNoFormErrors()
            ->callAction('note', ['body' => 'Called the bank'])
            ->callAction('start')
            ->callAction('close', ['outcome' => ''])->assertHasFormErrors(['outcome']);
        $this->assertSame(CaseStatus::InProgress, $report->fresh()->status);

        Livewire::test(ViewReport::class, ['record' => $report->id])
            ->callAction('close', ['outcome' => 'Sender blocked'])->assertHasNoFormErrors()
            ->assertActionHidden('close');

        $report->refresh();
        $this->assertSame(CaseStatus::Closed, $report->status);
        $this->assertSame('Sender blocked', $report->outcome);
        $this->assertTrue($report->assignee->is($staff));
        $this->assertSame(
            [['status', 'closed'], ['status', 'in_progress'], ['assignment', 'Sara']],
            $report->events->map(fn ($event) => [$event->type, $event->to])->all(),
        );

        $this->get("/admin/reports/$report->id")->assertOk()
            ->assertSee(['Called the bank', 'Sender blocked', 'Sara']);

        Livewire::test(ViewReport::class, ['record' => $report->id])->callAction('reopen');
        $report->refresh();
        $this->assertSame(CaseStatus::InProgress, $report->status);
        $this->assertNull($report->outcome);

        $staff->delete();
        $this->assertSame('Sara', $report->events()->first()->actor_name);
        $this->assertNull($report->fresh()->assigned_to);
    }

    public function test_cases_cannot_be_assigned_to_other_roles(): void
    {
        $this->actingAs(User::factory()->responder()->create());
        $editor = User::factory()->editor()->create();
        $report = $this->report();

        Livewire::test(ViewReport::class, ['record' => $report->id])
            ->callAction('assign', ['assigned_to' => $editor->id])->assertHasFormErrors(['assigned_to']);

        $this->expectException(LogicException::class);
        $report->assignTo($editor, $editor);
    }

    public function test_outdated_page_cannot_repeat_a_status_change(): void
    {
        $staff = User::factory()->responder()->create();
        $report = $this->report();
        $outdated = Report::find($report->id);
        $report->changeStatus(CaseStatus::Closed, $staff, 'Done');

        $this->expectException(LogicException::class);
        $outdated->changeStatus(CaseStatus::Closed, $staff, 'Other');
    }

    public function test_list_filters_my_cases_and_unassigned_ones(): void
    {
        $staff = User::factory()->responder()->create();
        $this->actingAs($staff);
        [$mine, $free] = [$this->report('R-1'), $this->report('R-2')];
        $mine->assignTo($staff, $staff);

        Livewire::test(ListReports::class)
            ->filterTable('mine')->assertCanSeeTableRecords([$mine])->assertCanNotSeeTableRecords([$free])
            ->resetTableFilters()
            ->filterTable('unassigned')->assertCanSeeTableRecords([$free])->assertCanNotSeeTableRecords([$mine]);
    }

    public function test_editors_cannot_open_cases_or_attachments(): void
    {
        Storage::fake('local')->put('reports/1/a.pdf', 'x');
        $report = $this->report();
        $file = $report->attachments()->create(['original_name' => 'a.pdf', 'filename' => 'a.pdf', 'path' => 'reports/1/a.pdf']);

        $this->actingAs(User::factory()->editor()->create());
        $this->get("/admin/reports/$report->id")->assertForbidden();
        $this->get(route('reports.attachments.download', $file))->assertForbidden();

        $this->actingAs(User::factory()->learner()->create());
        $this->get(route('reports.attachments.download', $file))->assertForbidden();
    }

    public function test_reporter_sees_only_status_and_date(): void
    {
        $staff = User::factory()->responder()->create(['name' => 'Sara']);
        $report = $this->report();
        $report->assignTo($staff, $staff);
        $report->addNote('Secret note', $staff);
        $report->changeStatus(CaseStatus::Closed, $staff, 'Secret outcome');

        $this->get(route('reports.status'))->assertOk();
        $this->post(route('reports.status.check'), ['reference' => ' r-20270101-abcdef12 ', 'email' => 'reporter@example.com'])
            ->assertOk()
            ->assertSee([CaseStatus::Closed->getLabel(), now()->format('Y-m-d')])
            ->assertDontSee('Secret')->assertDontSee('Private')->assertDontSee('Sara');
    }

    public function test_wrong_reference_and_wrong_email_look_the_same_and_are_limited(): void
    {
        $this->report();
        $check = fn (array $data) => $this->post(route('reports.status.check'), $data);
        $right = ['reference' => 'R-20270101-ABCDEF12', 'email' => 'reporter@example.com'];

        $check(['email' => 'other@example.com'] + $right)->assertSessionHasErrors('reference');
        $wrongEmail = session('errors')->all();
        $check(['reference' => 'R-20270101-00000000'] + $right)->assertSessionHasErrors('reference');
        $this->assertSame($wrongEmail, session('errors')->all());

        foreach (range(1, 3) as $ignored) {
            $check($right)->assertOk();
        }
        $check($right)->assertRedirect()->assertSessionHasErrors('reference');
        $this->assertNotSame($wrongEmail, session('errors')->all());
    }

    public function test_migration_keeps_existing_users_and_reports(): void
    {
        $this->artisan('migrate:rollback', ['--path' => 'database/migrations/2027_01_01_140100_turn_reports_into_cases.php'])->assertSuccessful();
        $this->artisan('migrate:rollback', ['--path' => 'database/migrations/2027_01_01_140000_add_role_to_users_table.php'])->assertSuccessful();

        DB::table('users')->insert(['name' => 'Old', 'email' => 'old@example.com', 'password' => 'x']);
        foreach (['pending', 'reviewed', 'closed'] as $status) {
            DB::table('reports')->insert([
                'email' => 'a@example.com', 'reporter_role' => 'employee', 'title' => 't', 'description' => 'd',
                'reference' => $status, 'status' => $status, 'created_at' => '2026-01-01', 'updated_at' => '2026-02-02',
            ]);
        }

        $this->artisan('migrate')->assertSuccessful();

        $this->assertTrue(User::sole()->isAdmin());
        $this->assertSame(['new', 'in_progress', 'closed'], DB::table('reports')->orderBy('id')->pluck('status')->all());
        $this->assertSame('2026-02-02', Report::first()->status_changed_at->format('Y-m-d'));
    }
}

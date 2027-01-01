<?php

namespace Tests\Feature;

use App\Mail\NewReportAlert;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportSubmissionTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'email' => 'reporter@example.com',
            'reporterRole' => 'employee',
            'title' => 'رسالة تصيد',
            'category' => 'حادث أمني',
            'impact' => 'عالي',
            'ongoing' => 'نعم',
            'description' => 'وصلت رسالة مشبوهة.',
            'confirm' => 'on',
            'agreePolicy' => 'on',
        ], $overrides);
    }

    public function test_report_is_saved_with_private_attachments(): void
    {
        Storage::fake('local');

        $this->post(route('reports.store'), $this->payload([
            'attachments' => [UploadedFile::fake()->create('evidence.pdf', 50, 'application/pdf')],
        ]))->assertRedirect(route('reports.thanks'));

        $report = Report::sole();
        $attachment = $report->attachments()->sole();

        $this->assertTrue($report->ongoing);
        $this->assertSame('evidence.pdf', $attachment->original_name);
        Storage::disk('local')->assertExists($attachment->path);
        $this->get(route('reports.thanks'))->assertOk()->assertSee($report->reference);

        $download = route('reports.attachments.download', $attachment);
        $this->get($download)->assertRedirect();

        $this->actingAs(User::factory()->responder()->create());
        $this->get($download)->assertOk()->assertDownload('evidence.pdf');
        $this->get('/admin/reports')->assertOk()->assertSee($report->reference);
        $this->get("/admin/reports/$report->id")->assertOk()->assertSee('evidence.pdf');
    }

    public function test_staff_are_alerted_without_private_details(): void
    {
        Mail::fake();
        config(['reports.alert_emails' => ['soc@example.com', 'lead@example.com']]);

        $this->post(route('reports.store'), $this->payload(['title' => '<b>تصيد</b>']))
            ->assertRedirect(route('reports.thanks'));

        $report = Report::sole();

        Mail::assertQueuedCount(1);
        Mail::assertQueued(NewReportAlert::class, function (NewReportAlert $mail) use ($report) {
            $mail->assertSeeInHtml($report->reference);
            $mail->assertSeeInHtml(route('filament.admin.resources.reports.view', $report));
            $mail->assertDontSeeInHtml('<b>تصيد</b>', false);
            $mail->assertDontSeeInHtml($report->email);
            $mail->assertDontSeeInHtml($report->description);

            return $mail->hasTo('soc@example.com') && $mail->hasTo('lead@example.com');
        });
    }

    public function test_report_is_saved_when_alerts_fail_or_are_not_configured(): void
    {
        config(['reports.alert_emails' => []]);
        $this->post(route('reports.store'), $this->payload())->assertRedirect(route('reports.thanks'));

        config(['reports.alert_emails' => ['soc@example.com'], 'mail.default' => 'broken']);
        $this->post(route('reports.store'), $this->payload())->assertRedirect(route('reports.thanks'));

        $this->assertSame(2, Report::count());
    }

    public function test_invalid_reports_are_rejected(): void
    {
        $this->post(route('reports.store'), $this->payload([
            'email' => '',
            'attachments' => [UploadedFile::fake()->create('run.exe', 5)],
        ]))->assertSessionHasErrors(['email', 'attachments.0']);

        $this->assertSame(0, Report::count());
    }
}

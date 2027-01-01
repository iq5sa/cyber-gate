<?php

namespace App\Mail;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Tells staff a report arrived. The description, reporter details and
 * attachments stay in the admin panel, since email is less private.
 */
class NewReportAlert extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 5;

    /** @var list<int> Seconds between attempts */
    public array $backoff = [60, 300, 900, 3600];

    public function __construct(public Report $report)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: "بلاغ جديد {$this->report->reference}");
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-report',
            text: 'emails.new-report-text',
            with: ['url' => route('filament.admin.resources.reports.view', $this->report)],
        );
    }
}

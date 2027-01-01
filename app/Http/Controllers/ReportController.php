<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRequest;
use App\Mail\NewReportAlert;
use App\Models\Report;
use App\Models\ReportAttachment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('reports.index');
    }

    public function store(StoreReportRequest $request)
    {
        // All validation is handled by StoreReportRequest
        $data = $request->validated();

        return DB::transaction(function () use ($data, $request) {

            // Normalize boolean fields
            $ongoing = $this->normalizeBoolean($data['ongoing'] ?? null);
            $confirm = $this->normalizeBoolean($data['confirm'] ?? false);
            $agreePolicy = $this->normalizeBoolean($data['agreePolicy'] ?? false);

            // Generate unique reference
            $reference = $this->generateReference();

            // Create report
            $report = Report::create([
                'full_name'      => $data['fullName'] ?? null,
                'email'          => $data['email'],
                'phone'          => $data['phone'] ?? null,
                'reporter_role'  => $data['reporterRole'] ?? null,

                'title'          => $data['title'],
                'category'       => $data['category'] ?? null,
                'impact'         => $data['impact'] ?? null,
                'ongoing'        => $ongoing,
                'who_affected'   => $data['whoAffected'] ?? null,
                'sensitive_data' => $data['sensitiveData'] ?? null,
                'description'    => $data['description'],

                'follow_up'      => $data['followUp'] ?? null,
                'confirm'        => $confirm,
                'agree_policy'   => $agreePolicy,

                'reference'      => $reference,
            ]);

            // Evidence may be sensitive, so it goes to the private disk
            foreach ($request->file('attachments', []) as $file) {
                $path = $file->store("reports/$report->id", 'local');

                $report->attachments()->create([
                    'original_name' => $file->getClientOriginalName(),
                    'filename'      => basename($path),
                    'mime_type'     => $file->getMimeType(),
                    'size'          => $file->getSize(),
                    'path'          => $path,
                ]);
            }

            $this->alertStaff($report);

            return redirect()->route('reports.thanks')->with('reference', $reference);
        });
    }

    /**
     * Queue the staff alert once the report is committed. A mail problem
     * must never cost the reporter their submission.
     */
    protected function alertStaff(Report $report): void
    {
        $recipients = config('reports.alert_emails');

        if (! $recipients) {
            Log::warning("No REPORT_ALERT_EMAILS set, nobody was alerted about report $report->reference.");

            return;
        }

        DB::afterCommit(fn () => rescue(
            fn () => Mail::to($recipients)->send(new NewReportAlert($report))
        ));
    }

    public function show(Report $report): View
    {
        $report->load('attachments');
        return view('reports.show', compact('report'));
    }

    public function downloadAttachment(ReportAttachment $attachment): StreamedResponse
    {
        Gate::authorize('view', $attachment->report);

        abort_unless(Storage::disk('local')->exists($attachment->path), 404);

        return Storage::disk('local')->download($attachment->path, $attachment->original_name);
    }

    /**
     * Generate a unique reference number for the report.
     */
    protected function generateReference(): string
    {
        $date = now()->format('Ymd');
        $unique = strtoupper(substr(Str::uuid()->toString(), 0, 8));
        return "R-$date-$unique";
    }

    /**
     * Normalize boolean-like values.
     */
    protected function normalizeBoolean($value): bool
    {
        if (is_bool($value)) return $value;
        $trueValues = ['نعم', 'yes', 'true', '1', 'on', 'y'];
        return in_array(mb_strtolower((string)$value), array_map('mb_strtolower', $trueValues), true);
    }
}

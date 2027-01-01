<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Lets a reporter see where their report stands. It shows the status and
 * its date only, and never says which of the two fields was wrong.
 */
class ReportStatusController extends Controller
{
    private const ATTEMPTS_PER_MINUTE = 5;

    public function __invoke(Request $request): View
    {
        $data = $request->validate([
            'reference' => 'required|string|max:50',
            'email' => 'required|string|email|max:255',
        ], [
            'reference.*' => 'يرجى إدخال رقم المرجع.',
            'email.*' => 'يرجى إدخال بريد إلكتروني صالح.',
        ]);

        $key = 'report-status:'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, self::ATTEMPTS_PER_MINUTE)) {
            throw ValidationException::withMessages(['reference' => 'محاولات كثيرة. يرجى الانتظار دقيقة ثم المحاولة مجددًا.']);
        }

        RateLimiter::hit($key);

        $report = Report::where('reference', strtoupper(trim($data['reference'])))->first();

        if (! $report || mb_strtolower($report->email) !== mb_strtolower($data['email'])) {
            throw ValidationException::withMessages(['reference' => 'لم نجد بلاغًا يطابق رقم المرجع والبريد الإلكتروني.']);
        }

        return view('reports.status', [
            'status' => $report->status,
            'changedAt' => $report->status_changed_at ?? $report->created_at,
        ]);
    }
}

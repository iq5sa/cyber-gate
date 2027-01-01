<?php

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportStatusController;
use Filament\Http\Middleware\Authenticate;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'home'])->name('home');

Route::get('/legislations', [FrontendController::class, 'legislations'])->name('legislations');

Route::get('/security-tips', [FrontendController::class, 'securityTips'])->name('security_tips');
Route::get('/security-tips/{slug}', [FrontendController::class, 'showTip'])->name('show_tip');

Route::get('/report-incident', [FrontendController::class, 'reportIncident'])->name('report_incident');
Route::post('/report-incident', [ReportController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('reports.store');
Route::view('/report-incident/thanks', 'reports.thanks')->name('reports.thanks');
Route::view('/report-incident/status', 'reports.status')->name('reports.status');
Route::post('/report-incident/status', ReportStatusController::class)->name('reports.status.check');

// Report evidence is private: only staff who handle cases can download it
Route::get('/admin/report-attachments/{attachment}', [ReportController::class, 'downloadAttachment'])
    ->middleware(['panel:admin', Authenticate::class])
    ->name('reports.attachments.download');

Route::get('/get-help', [FrontendController::class, 'faq'])->name('get_help');

<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportStatusController;
use App\Http\Middleware\EnsureEnrolled;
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

// Learner accounts are created by an admin, so there is no public sign-up
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::post('/courses/{course}/enroll', [CourseController::class, 'enroll'])->middleware('auth')->name('courses.enroll');

Route::middleware(['auth', EnsureEnrolled::class])->prefix('/courses/{course}')->name('courses.')->group(function () {
    Route::get('/lessons/{lesson}', [LessonController::class, 'show'])->scopeBindings()->name('lessons.show');
    Route::post('/lessons/{lesson}/complete', [LessonController::class, 'complete'])->scopeBindings()->name('lessons.complete');
    Route::get('/exam', [ExamController::class, 'show'])->name('exam.show');
    Route::post('/exam', [ExamController::class, 'submit'])->middleware('throttle:10,1')->name('exam.submit');
    Route::get('/exam/attempts/{attempt}', [ExamController::class, 'result'])->name('exam.result');
});

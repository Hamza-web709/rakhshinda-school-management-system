<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Admin\FeeManagerUserController;
use App\Http\Controllers\Admin\SchoolBranchController;
use App\Http\Controllers\Admin\StudentImportController;
use App\Http\Controllers\Admin\StudentPhotoImportController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\MarkController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FeeManager\FeeManagerDashboardController;
use App\Http\Controllers\FeeManager\FeeManagerFeeController;
use App\Http\Controllers\FeeManager\FeeManagerPaymentController;
use App\Http\Controllers\FeeManager\FeeManagerReportController;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/

Route::view('/', 'public.home')->name('home');
Route::view('/about', 'public.about')->name('about');
Route::view('/branches', 'public.branches')->name('branches');
Route::view('/academics', 'public.academics')->name('academics');
Route::view('/admissions', 'public.admissions')->name('admissions');
// Route::view('/facilities', 'public.facilities')->name('facilities');
Route::view('/gallery', 'public.gallery')->name('gallery');
Route::view('/events', 'public.events')->name('events');
// Route::view('/staff', 'public.staff')->name('staff');
Route::view('/contact', 'public.contact')->name('contact');
Route::post('/contact/send', [ContactController::class, 'send'])
    ->middleware('throttle:5,1')
    ->name('contact.send');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/forgot-password', [AuthController::class, 'forgot'])->name('password.request');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/dashboard', [DashboardController::class, 'redirect'])->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::resource('branches', SchoolBranchController::class);
    Route::patch('/fee-managers/{user}/reset-password', [FeeManagerUserController::class, 'resetPassword'])->name('fee-managers.reset-password');
    Route::resource('fee-managers', FeeManagerUserController::class)
        ->parameters(['fee-managers' => 'user'])
        ->except(['show']);

    Route::get('/students/export', [StudentController::class, 'export'])->name('students.export');
    Route::get('/students/import', [StudentImportController::class, 'index'])->name('students.import.index');
    Route::get('/students/import/template', [StudentImportController::class, 'downloadTemplate'])->name('students.import.template');
    Route::post('/students/import/preview', [StudentImportController::class, 'preview'])->name('students.import.preview');
    Route::post('/students/import/confirm', [StudentImportController::class, 'confirm'])->name('students.import.confirm');
    Route::get('/students/import/credentials', [StudentImportController::class, 'downloadCredentials'])->name('students.import.credentials');
    Route::get('/students/import/failed', [StudentImportController::class, 'downloadFailedRows'])->name('students.import.failed');
    Route::get('/students/photos/import', [StudentPhotoImportController::class, 'index'])->name('students.photos.import.index');
    Route::post('/students/photos/import/preview', [StudentPhotoImportController::class, 'preview'])->name('students.photos.import.preview');
    Route::post('/students/photos/import/confirm', [StudentPhotoImportController::class, 'confirm'])->name('students.photos.import.confirm');
    Route::get('/students/photos/import/report', [StudentPhotoImportController::class, 'downloadReport'])->name('students.photos.import.report');
    Route::resource('students', StudentController::class);
    Route::resource('teachers', TeacherController::class);
    Route::resource('parents', ParentController::class);
    Route::resource('classes', ClassController::class);
    Route::resource('sections', SectionController::class);
    Route::resource('subjects', SubjectController::class);

    Route::get('/attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');

    Route::resource('exams', ExamController::class);
    Route::get('/marks/results', [MarkController::class, 'results'])->name('marks.results');
    Route::get('/marks', [MarkController::class, 'index'])->name('marks.index');
    Route::post('/marks', [MarkController::class, 'store'])->name('marks.store');

    Route::post('/fees/{fee}/pay', [FeeController::class, 'pay'])->name('fees.pay');
    Route::get('/fees/{fee}/receipt', [FeeController::class, 'receipt'])->name('fees.receipt');
    Route::get('/fees-generate', [FeeController::class, 'generateIndex'])->name('fees.generate.index');
    Route::post('/fees-generate', [FeeController::class, 'generateStore'])->name('fees.generate.store');
    Route::resource('fees', FeeController::class);

    Route::resource('notices', NoticeController::class);
    Route::patch('/leaves/{leave}/status', [LeaveController::class, 'updateStatus'])->name('leaves.status');
    Route::resource('leaves', LeaveController::class)->parameters(['leaves' => 'leave'])->only(['index', 'destroy']);

    Route::get('/results', [ResultController::class, 'index'])->name('results.index');
    Route::resource('timetable', TimetableController::class)->except(['show']);
    Route::get('/admissions', [AdmissionController::class, 'index'])->name('admissions.index');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/students', [ReportController::class, 'students'])->name('reports.students');
    Route::get('/reports/attendance', [ReportController::class, 'attendance'])->name('reports.attendance');
    Route::get('/reports/marks', [ReportController::class, 'marks'])->name('reports.marks');
    Route::get('/reports/fees', [ReportController::class, 'fees'])->name('reports.fees');
    Route::get('/reports/teachers', [ReportController::class, 'teachers'])->name('reports.teachers');
    Route::get('/reports/students/{student}/profile', [ReportController::class, 'studentProfile'])->name('reports.student-profile');
    Route::get('/reports/students/{student}/result-card/{exam?}', [ReportController::class, 'resultCard'])->name('reports.result-card');
    Route::get('/reports/fees/{fee}/receipt', [ReportController::class, 'feeReceipt'])->name('reports.fee-receipt');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
});

Route::prefix('fee-manager')->name('fee-manager.')->middleware(['auth', 'role:fee_manager'])->group(function () {
    Route::get('/dashboard', [FeeManagerDashboardController::class, 'index'])->name('dashboard');
    Route::resource('fees', FeeManagerFeeController::class);
    Route::get('/payments', [FeeManagerPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/create', [FeeManagerPaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [FeeManagerPaymentController::class, 'store'])->name('payments.store');
    Route::get('/payments/{payment}', [FeeManagerPaymentController::class, 'show'])->name('payments.show');
    Route::get('/payments/{payment}/receipt', [FeeManagerPaymentController::class, 'receipt'])->name('payments.receipt');
    Route::get('/reports', [FeeManagerReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/fee-summary', [FeeManagerReportController::class, 'feeSummary'])->name('reports.fee-summary');
    Route::get('/reports/paid-fees', [FeeManagerReportController::class, 'paidFees'])->name('reports.paid-fees');
    Route::get('/reports/unpaid-fees', [FeeManagerReportController::class, 'unpaidFees'])->name('reports.unpaid-fees');
});

Route::prefix('teacher')->name('teacher.')->middleware(['auth', 'role:teacher'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'teacher'])->name('dashboard');
    Route::get('/classes', [TeacherController::class, 'myClasses'])->name('classes');
    Route::get('/subjects', [TeacherController::class, 'mySubjects'])->name('subjects');
    Route::get('/students', [TeacherController::class, 'students'])->name('students');
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('/marks/results', [MarkController::class, 'results'])->name('marks.results');
    Route::get('/marks', [MarkController::class, 'index'])->name('marks.index');
    Route::post('/marks', [MarkController::class, 'store'])->name('marks.store');
    Route::resource('notices', NoticeController::class)->only(['index', 'create', 'store', 'show']);
    Route::patch('/leaves/{leave}/status', [LeaveController::class, 'updateStatus'])->name('leaves.status');
    Route::resource('leaves', LeaveController::class)->only(['index', 'create', 'store']);
});

Route::prefix('student')->name('student.')->middleware(['auth', 'role:student'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'student'])->name('dashboard');
    Route::get('/profile', [StudentController::class, 'portalProfile'])->name('profile');
    Route::get('/attendance', [StudentController::class, 'portalAttendance'])->name('attendance');
    Route::get('/marks', [StudentController::class, 'portalMarks'])->name('marks');
    Route::get('/fees', [StudentController::class, 'portalFees'])->name('fees');
    Route::get('/fees/{fee}/receipt', [FeeController::class, 'receipt'])->name('fees.receipt');
    Route::get('/notices', [StudentController::class, 'portalNotices'])->name('notices');
    Route::get('/result-card/{student}/{exam?}', [ReportController::class, 'resultCard'])->name('result-card');
    Route::resource('leaves', LeaveController::class)->only(['index', 'create', 'store']);
});

Route::prefix('parent')->name('parent.')->middleware(['auth', 'role:parent'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'parentDashboard'])->name('dashboard');
    Route::get('/children/{student}', [ParentController::class, 'childProfile'])->name('child.profile');
    Route::get('/children/{student}/attendance', [ParentController::class, 'childAttendance'])->name('child.attendance');
    Route::get('/children/{student}/result', [ParentController::class, 'childResult'])->name('child.result');
    Route::get('/children/{student}/fees', [ParentController::class, 'childFees'])->name('child.fees');
    Route::get('/fees/{fee}/receipt', [FeeController::class, 'receipt'])->name('fees.receipt');
    Route::get('/notices', [ParentController::class, 'notices'])->name('notices');
    Route::get('/result-card/{student}/{exam?}', [ReportController::class, 'resultCard'])->name('result-card');
    Route::resource('leaves', LeaveController::class)->only(['index', 'create', 'store']);
});

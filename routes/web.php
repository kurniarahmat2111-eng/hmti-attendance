
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\MemberImportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventAttendanceController;
use App\Http\Controllers\MemberDashboardController;

use App\Http\Controllers\Auth\PasswordChangeController;

use App\Http\Controllers\Admin\ManagementPeriodController;
use App\Http\Controllers\Admin\PositionController;
use App\Http\Controllers\Admin\ManagementMemberController;
use App\Http\Controllers\Admin\DutyScheduleController;
use App\Http\Controllers\Admin\DutyAttendanceSessionController;
use App\Http\Controllers\Admin\OrganizationStructureController;


// ==========================================
// DASHBOARD ADMIN
// ==========================================

Route::get('/', [AdminDashboardController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('dashboard');


// ==========================================
// VERIFIKASI QR KTA
// ==========================================

Route::get('/verify/{token}', [MemberController::class, 'verify'])
    ->name('members.verify');


// ==========================================
// ROUTE MEMBER
// ==========================================


Route::middleware([
    'auth',
    'member',
    'password.changed'
])->group(function () {

    Route::get('/member/dashboard', [MemberDashboardController::class, 'index'])
        ->name('member.dashboard');

    // Scanner Absensi Piket
    Route::get(
        '/member/duty-scanner',
        [\App\Http\Controllers\MemberDutyAttendanceController::class, 'index']
    )->name('member.duty-scanner');

    Route::post(
        '/member/duty-scanner/scan',
        [\App\Http\Controllers\MemberDutyAttendanceController::class, 'scan']
    )->name('member.duty-scanner.scan');

});



// ==========================================
// PENGGANTIAN PASSWORD MEMBER
// ==========================================

Route::middleware(['auth', 'member'])->group(function () {

    Route::get('/member/change-password', [PasswordChangeController::class, 'edit'])
        ->name('password.change');

    Route::post('/member/change-password', [PasswordChangeController::class, 'update'])
        ->name('password.change.update');

});


// ==========================================
// ADMINISTRASI HMTI
// KHUSUS AKUN ADMIN
// ==========================================

Route::middleware(['auth', 'admin'])->group(function () {

    // --------------------------------------
    // IMPOR ANGGOTA
    // --------------------------------------

    Route::get('/members/import/preview', [MemberImportController::class, 'preview'])
        ->name('members.import.preview');

    Route::post('/members/import', [MemberImportController::class, 'import'])
        ->name('members.import');


    // --------------------------------------
    // MANAJEMEN ANGGOTA
    // --------------------------------------

    Route::resource('members', MemberController::class)
        ->except(['show']);

    Route::get('/members/{member}/kta', [MemberController::class, 'kta'])
        ->name('members.kta');


    // --------------------------------------
    // MANAJEMEN KEGIATAN
    // --------------------------------------

    Route::resource('events', EventController::class)
        ->except(['show']);


    // --------------------------------------
    // PERIODE KEPENGURUSAN
    // --------------------------------------

    Route::resource('management-periods', ManagementPeriodController::class)
        ->except(['show'])
        ->names('admin.management-periods');


    // --------------------------------------
    // MANAJEMEN JABATAN
    // --------------------------------------

    Route::resource('positions', PositionController::class)
        ->except(['show'])
        ->names('admin.positions');


    // --------------------------------------
    // ANGGOTA PENGURUS
    // --------------------------------------

    Route::resource('management-members', ManagementMemberController::class)
        ->except(['show'])
        ->names('admin.management-members');


    // --------------------------------------
    // STRUKTUR ORGANISASI
    // --------------------------------------

    Route::get('/organization-structure', [
        OrganizationStructureController::class,
        'index'
    ])->name('admin.organization-structure.index');


    // --------------------------------------
    // MANAJEMEN JADWAL PIKET
    // --------------------------------------

    Route::resource('duty-schedules', DutyScheduleController::class)
        ->except(['show'])
        ->names('admin.duty-schedules');


    // --------------------------------------
    // SESI QR ABSENSI PIKET
    // --------------------------------------

    Route::get(
        '/duty-schedules/{dutySchedule}/attendance-session',
        [DutyAttendanceSessionController::class, 'show']
    )->name('admin.duty-schedules.session.show');

    Route::post(
        '/duty-schedules/{dutySchedule}/attendance-session/start',
        [DutyAttendanceSessionController::class, 'start']
    )->name('admin.duty-schedules.session.start');

    Route::post(
        '/duty-schedules/{dutySchedule}/attendance-session/refresh',
        [DutyAttendanceSessionController::class, 'refreshToken']
    )->name('admin.duty-schedules.session.refresh');

    Route::post(
        '/duty-schedules/{dutySchedule}/attendance-session/close',
        [DutyAttendanceSessionController::class, 'close']
    )->name('admin.duty-schedules.session.close');


    // --------------------------------------
    // ABSENSI KEGIATAN
    // --------------------------------------

    Route::get('/events/{event}/attendance', [EventAttendanceController::class, 'index'])
        ->name('events.attendance.index');

    Route::get('/events/{event}/scanner', [EventAttendanceController::class, 'scanner'])
        ->name('events.attendance.scanner');

    Route::post('/events/{event}/attendance/scan', [EventAttendanceController::class, 'scan'])
        ->name('events.attendance.scan');

    Route::get('/events/{event}/attendance/export', [EventAttendanceController::class, 'export'])
        ->name('events.attendance.export');


    // --------------------------------------
    // PROFIL ADMIN
    // --------------------------------------

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


// ==========================================
// AUTENTIKASI LARAVEL BREEZE
// ==========================================

require __DIR__.'/auth.php';

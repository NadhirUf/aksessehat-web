<?php

use App\Http\Controllers\Admin\CaregiverController as AdminCaregiverController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\HospitalController as AdminHospitalController;
use App\Http\Controllers\Admin\PatientUserController as AdminPatientUserController;
use App\Http\Controllers\Admin\PhraseTemplateController as AdminPhraseTemplateController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\Pasien\DashboardController as PasienDashboardController;
use App\Http\Controllers\Pasien\MessageController as PasienMessageController;
use App\Http\Controllers\Pasien\ServiceRequestController as PasienServiceRequestController;
use App\Http\Controllers\Pasien\VisitController as PasienVisitController;
use App\Http\Controllers\Pendamping\DashboardController as PendampingDashboardController;
use App\Http\Controllers\Pendamping\MessageController as PendampingMessageController;
use App\Http\Controllers\Pendamping\PatientAccountController;
use App\Http\Controllers\Pendamping\PatientController;
use App\Http\Controllers\Pendamping\ServiceRequestController;
use App\Http\Controllers\Pendamping\VisitController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\MessageController as PetugasMessageController;
use App\Http\Controllers\Petugas\ServiceRequestController as PetugasServiceRequestController;
use App\Http\Controllers\Petugas\VisitController as PetugasVisitController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function (Request $request) {
    return redirect()->route($request->user()->dashboardRoute());
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

    Route::resource('rumah-sakit', AdminHospitalController::class)
        ->except(['show'])
        ->parameters(['rumah-sakit' => 'hospital']);

    Route::resource('petugas', AdminStaffController::class)
        ->except(['show'])
        ->parameters(['petugas' => 'petugas']);

    Route::resource('frasa', AdminPhraseTemplateController::class)
        ->except(['show'])
        ->parameters(['frasa' => 'frasa']);

    Route::resource('pendamping', AdminCaregiverController::class)
        ->except(['show'])
        ->parameters(['pendamping' => 'pendamping']);

    Route::resource('pasien', AdminPatientUserController::class)
        ->except(['show'])
        ->parameters(['pasien' => 'pasien']);
});


Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', PetugasDashboardController::class)->name('dashboard');
    Route::get('/kunjungan', [PetugasVisitController::class, 'index'])->name('kunjungan.index');
    Route::get('/kunjungan/{visit}', [PetugasVisitController::class, 'show'])->name('kunjungan.show');
    Route::patch('/kunjungan/{visit}/selesai', [PetugasVisitController::class, 'complete'])->name('kunjungan.complete');
    Route::patch('/layanan/{serviceRequest}/aksi', [PetugasServiceRequestController::class, 'updateAction'])->name('layanan.action');
    Route::post('/kunjungan/{visit}/pesan', [PetugasMessageController::class, 'store'])->name('kunjungan.pesan.store');
});

Route::middleware(['auth', 'role:pendamping'])->prefix('pendamping')->name('pendamping.')->group(function () {
    Route::get('/dashboard', PendampingDashboardController::class)->name('dashboard');

    Route::resource('pasien', PatientController::class)
        ->parameters(['pasien' => 'patient']);
    Route::post('pasien/{patient}/akun', [PatientAccountController::class, 'store'])
        ->name('pasien.akun.store');
    Route::patch('pasien/{patient}/akun/password', [PatientAccountController::class, 'updatePassword'])
        ->name('pasien.akun.update-password');
    Route::delete('pasien/{patient}/akun', [PatientAccountController::class, 'destroy'])
        ->name('pasien.akun.destroy');

    Route::resource('kunjungan', VisitController::class)
        ->parameters(['kunjungan' => 'visit']);
    Route::patch('kunjungan/{visit}/batal', [VisitController::class, 'cancel'])
        ->name('kunjungan.cancel');

    Route::post('kunjungan/{visit}/layanan', [ServiceRequestController::class, 'store'])
        ->name('kunjungan.layanan.store');
    Route::patch('layanan/{serviceRequest}/batal', [ServiceRequestController::class, 'cancel'])
        ->name('layanan.cancel');
    Route::get('layanan/{serviceRequest}/ubah', [ServiceRequestController::class, 'edit'])
        ->name('layanan.edit');
    Route::put('layanan/{serviceRequest}', [ServiceRequestController::class, 'update'])
        ->name('layanan.update');

    Route::post('kunjungan/{visit}/pesan', [PendampingMessageController::class, 'store'])
        ->name('kunjungan.pesan.store');
});

Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->name('pasien.')->group(function () {
    Route::get('/dashboard', PasienDashboardController::class)->name('dashboard');
    Route::get('/kunjungan', [PasienVisitController::class, 'index'])->name('kunjungan.index');
    Route::get('/kunjungan/{visit}', [PasienVisitController::class, 'show'])->name('kunjungan.show');
    Route::post('/kunjungan/{visit}/pesan', [PasienMessageController::class, 'store'])->name('kunjungan.pesan.store');
    Route::post('/kunjungan/{visit}/layanan', [PasienServiceRequestController::class, 'store'])->name('kunjungan.layanan.store');
    Route::get('/layanan/{serviceRequest}/ubah', [PasienServiceRequestController::class, 'edit'])->name('layanan.edit');
    Route::put('/layanan/{serviceRequest}', [PasienServiceRequestController::class, 'update'])->name('layanan.update');
    Route::patch('/layanan/{serviceRequest}/batal', [PasienServiceRequestController::class, 'cancel'])->name('layanan.cancel');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

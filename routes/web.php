<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\ReportProcessController;
use App\Http\Controllers\Admin\HistoryController as AdminHistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\ReportController;
use App\Http\Controllers\Admin\ManageController;
use App\Http\Controllers\User\HistoryController;
use Illuminate\Support\Facades\Route;


//--------------------------------------------------------------------------
// Authentication
//--------------------------------------------------------------------------

Route::middleware('guest')->group(function () {

    Route::get('/login', [
        AuthenticatedSessionController::class,
        'create',
    ])->name('login');

    Route::post('/login', [
        AuthenticatedSessionController::class,
        'store',
    ])->name('login.store');

});

Route::post('/logout', [
    AuthenticatedSessionController::class,
    'destroy',
])->middleware('auth')->name('logout');


//--------------------------------------------------------------------------
// Admin Routes
//--------------------------------------------------------------------------

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin.
        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index',
        ])->name('dashboard');


        // Update status laporan.
        Route::patch('/reports/{report}/status', [
            AdminDashboardController::class,
            'updateStatus',
        ])->name('reports.status');

        // Tambah catatan perawatan.
        Route::post('/maintenance', [
            AdminDashboardController::class,
            'storeMaintenance',
        ])->name('maintenance.store');

        // Edit catatan perawatan.
        Route::put('/maintenance/{maintenanceRecord}', [
            AdminDashboardController::class,
            'updateMaintenance',
        ])->name('maintenance.update');

        // Hapus catatan perawatan.
        Route::delete('/maintenance/{maintenanceRecord}', [
            AdminDashboardController::class,
            'destroyMaintenance',
        ])->name('maintenance.destroy');


        // Profil Admin.
        Route::get('/profile', [
            ProfileController::class,
            'show',
        ])->name('profile');


        // Signed URL upload foto Admin.
        Route::post('/profile/photo-upload-url', [
            ProfileController::class,
            'createPhotoUploadUrl',
        ])->middleware('throttle:10,1')
            ->name('profile.photo-upload-url');


        // Simpan profil Admin.
        Route::patch('/profile', [
            ProfileController::class,
            'update',
        ])->name('profile.update');


        // Halaman Manage.
        Route::get('/manage', [
            ManageController::class,
            'index',
        ])->name('manage');


        // Pengelolaan kamar.
        Route::post('/manage/rooms', [
            ManageController::class,
            'storeRoom',
        ])->name('rooms.store');

        Route::put('/manage/rooms/{room}', [
            ManageController::class,
            'updateRoom',
        ])->name('rooms.update');

        Route::delete('/manage/rooms/{room}', [
            ManageController::class,
            'destroyRoom',
        ])->name('rooms.destroy');


        // Pengelolaan akun penghuni.
        Route::post('/manage/tenants', [
            ManageController::class,
            'storeTenant',
        ])->name('tenants.store');

        Route::put('/manage/tenants/{tenant}', [
            ManageController::class,
            'updateTenant',
        ])->name('tenants.update');

        // Halaman daftar seluruh laporan.
        Route::get('/proses', [
            ReportProcessController::class,
            'index',
        ])->name('process');

        // Halaman detail dan tindak lanjut laporan.
        Route::get('/proses/{report}', [
            ReportProcessController::class,
            'show',
        ])->name('process.show');

        // Simpan perubahan tindak lanjut.
        Route::patch('/proses/{report}', [
            ReportProcessController::class,
            'update',
        ])->name('process.update');

        // Halaman Riwayat Perawatan Fasilitas.
        Route::get('/riwayat', [
            AdminHistoryController::class,
            'index',
        ])->name('history');
        

    });


//--------------------------------------------------------------------------
// Tenant Routes
//--------------------------------------------------------------------------


Route::middleware(['auth', 'role:tenant'])
    ->prefix('penghuni')
    ->name('tenant.')
    ->group(function () {

        // Dashboard Penghuni.
        Route::get('/dashboard', [
            UserDashboardController::class,
            'index',
        ])->name('dashboard');


        // Profil Penghuni.
        Route::get('/profil', [
            ProfileController::class,
            'show',
        ])->name('profile');


        // Signed URL upload foto Penghuni.
        Route::post('/profil/photo-upload-url', [
            ProfileController::class,
            'createPhotoUploadUrl',
        ])->middleware('throttle:10,1')
            ->name('profile.photo-upload-url');


        // Simpan profil Penghuni.
        Route::patch('/profil', [
            ProfileController::class,
            'update',
        ])->name('profile.update');


        // Halaman form laporan.
        Route::get('/lapor', [
            ReportController::class,
            'create',
        ])->name('reports.create');


        // Membuat signed URL untuk upload foto laporan ke Supabase.
        Route::post('/lapor/photo-upload-url', [
            ReportController::class,
            'createPhotoUploadUrl',
        ])->middleware('throttle:10,1')
            ->name('reports.photo-upload-url');


        // Menyimpan laporan penghuni.
        Route::post('/lapor', [
            ReportController::class,
            'store',
        ])->name('reports.store');

        // Halaman Riwayat Laporan Penghuni.
        Route::get('/riwayat', [
            HistoryController::class,
            'index',
        ])->name('history');

    });



//--------------------------------------------------------------------------
// Compatibility Routes
//--------------------------------------------------------------------------

Route::middleware('auth')->group(function () {

    Route::get('/profil', function () {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.profile')
            : redirect()->route('tenant.profile');

    })->name('profile.show');


    Route::patch('/profil', [
        ProfileController::class,
        'update',
    ])->name('profile.update');

});


//--------------------------------------------------------------------------
// Root Redirect
//--------------------------------------------------------------------------

Route::get('/', function () {

    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $user = auth()->user();

    if (!$user->is_active) {
        auth()->logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'tenant') {
        return redirect()->route('tenant.dashboard');
    }

    auth()->logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');

});

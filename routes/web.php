<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyDashboardController;
use App\Http\Controllers\JobController;

Route::get('/', function () {
    return redirect()->route('company.dashboard');
});

Route::get('/company/dashboard', [CompanyDashboardController::class, 'index'])->name('company.dashboard');
Route::get('/company/profile', [CompanyDashboardController::class, 'profile'])->name('company.profile');
Route::get('/company/profile/edit', [CompanyDashboardController::class, 'editProfile'])->name('company.profile.edit');
Route::put('/company/profile', [CompanyDashboardController::class, 'updateProfile'])->name('company.profile.update');


// RUTE KELOLA LOWONGAN

// menampilkan halaman kelola lowongan
Route::get(
    '/company/jobs',
    [JobController::class,'index']
)->name('company.jobs');


// menyimpan lowongan baru
Route::post(
    '/company/jobs',
    [JobController::class,'store']
)->name('company.jobs.store');

// mengupdate lowongan
Route::put(
    '/company/jobs/{job}',
    [JobController::class,'update']
)->name('company.jobs.update');

// mengubah status aktif/tutup
Route::patch(
    '/company/jobs/{job}/toggle-status',
    [JobController::class,'toggleStatus']
)->name('company.jobs.toggle');

// menghapus lowongan
Route::delete(
    '/company/jobs/{job}',
    [JobController::class,'destroy']
)->name('company.jobs.delete');

// RUTE PELAMAR MASUK
Route::get('/company/applicants', [CompanyDashboardController::class, 'applicants'])->name('company.applicants');
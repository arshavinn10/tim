<?php

use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\AdmissionApplicationController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'show'])->defaults('page', 'home')->name('home');
Route::get('/profil-sekolah', [PageController::class, 'show'])->defaults('page', 'profil')->name('profil');
Route::get('/visi-misi', [PageController::class, 'show'])->defaults('page', 'visi')->name('visi');
Route::get('/sejarah', [PageController::class, 'show'])->defaults('page', 'sejarah')->name('sejarah');
Route::get('/program-studi', [PageController::class, 'show'])->defaults('page', 'program')->name('program');
Route::get('/kegiatan', [PageController::class, 'show'])->defaults('page', 'kegiatan')->name('kegiatan');
Route::get('/kegiatan/galeri-foto', [PageController::class, 'show'])->defaults('page', 'foto')->name('foto');
Route::get('/kegiatan/galeri-video', [PageController::class, 'show'])->defaults('page', 'video')->name('video');
Route::get('/kegiatan/prestasi', [PageController::class, 'show'])->defaults('page', 'prestasi')->name('prestasi');
Route::get('/ekstrakurikuler', [PageController::class, 'show'])->defaults('page', 'ekskul')->name('ekskul');
Route::get('/ekstrakurikuler/{slug}', [PageController::class, 'extracurricular'])->name('ekskul.detail');
Route::get('/kontak', [PageController::class, 'contact'])->name('kontak');
Route::post('/kontak', [ContactMessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::get('/pmb', [AdmissionApplicationController::class, 'create'])->name('pmb.create');
Route::post('/pmb', [AdmissionApplicationController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('pmb.store');

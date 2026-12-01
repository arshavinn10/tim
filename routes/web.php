<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome', ['page' => 'home'])->name('home');
Route::view('/profil-sekolah', 'welcome', ['page' => 'profil'])->name('profil');
Route::view('/visi-misi', 'welcome', ['page' => 'visi'])->name('visi');
Route::view('/sejarah', 'welcome', ['page' => 'sejarah'])->name('sejarah');
Route::view('/program-studi', 'welcome', ['page' => 'program'])->name('program');
Route::view('/kegiatan', 'welcome', ['page' => 'kegiatan'])->name('kegiatan');
Route::view('/kegiatan/galeri-foto', 'welcome', ['page' => 'foto'])->name('foto');
Route::view('/kegiatan/galeri-video', 'welcome', ['page' => 'video'])->name('video');
Route::view('/kegiatan/prestasi', 'welcome', ['page' => 'prestasi'])->name('prestasi');
Route::view('/ekstrakurikuler', 'welcome', ['page' => 'ekskul'])->name('ekskul');
Route::get('/ekstrakurikuler/{slug}', function (string $slug) {
    return view('welcome', ['page' => 'detail', 'slug' => $slug]);
})->name('ekskul.detail');
Route::view('/kontak', 'welcome', ['page' => 'kontak'])->name('kontak');

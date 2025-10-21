<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController; 

// Arahkan URL root (/) ke halaman dashboard
Route::get('/', function () {
    return redirect('/dashboard');
});

// Route untuk menampilkan halaman dashboard
Route::get('/dashboard', [DashboardController::class, 'index']);

// Route untuk menampilkan halaman jurusan
Route::view('/jurusan', 'jurusan');

// Route untuk menampilkan halaman program studi
Route::view('/program-studi', 'program_studi');

// Route untuk menampilkan halaman matakuliah
Route::view('/matakuliah', 'matakuliah');

// Route untuk menampilkan halaman dosen
Route::view('/dosen', 'dosen');

// Route untuk menampilkan halaman dosen matakuliah
Route::view('/dosen-matakuliah', 'dosen_matakuliah');

// Route untuk menampilkan halaman materi PDF
Route::view('/materi', 'materi');


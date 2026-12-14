<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/mahasiswa/dashboard', function () {
    return view('mahasiswa.dashboard', ['role' => 'mahasiswa']);
})->name('mahasiswa.dashboard');

Route::get('/dosen/dashboard', function () {
    return view('dosen.dashboard', ['role' => 'dosen']);
})->name('dosen.dashboard');

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard', ['role' => 'admin']);
})->name('admin.dashboard');

Route::get('/guest/dashboard', function () {
    return view('guest.dashboard', ['role' => 'guest']);
})->name('guest.dashboard');

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengaduanController;

Route::get('/', function () {
    return redirect('/pengaduan');
});

Route::resource('pengaduan', PengaduanController::class);
Route::get('/siswa', [PengaduanController::class, 'dashboardSiswa']);

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', [PengaduanController::class, 'login']);

Route::get('/logout', function () {

    session()->flush();

    return redirect('/login');

});
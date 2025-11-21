<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('admin.login');
}); 

Route::post('action-login', [LoginController::class, 'actionLogin'])->name('login.action');
Route::get('logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'administrator'])->group(function () {
    Route::get('dashboard-admin', function () {
        return view('admin.administrator.index');
    });
});

Route::middleware(['auth', 'operator'])->group(function () {
    Route::get('dashboard-operator', function () {
        return view('admin.operator.index');
    });
});


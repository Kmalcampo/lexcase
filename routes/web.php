<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\HearingController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('cases', CaseController::class);
    Route::get('/cases/{case}/file/download', [CaseController::class, 'downloadFile'])->name('cases.file.download');
    Route::delete('/cases/{case}/file', [CaseController::class, 'deleteFile'])->name('cases.file.delete');

    Route::resource('hearings', HearingController::class);
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
});

require __DIR__.'/auth.php';
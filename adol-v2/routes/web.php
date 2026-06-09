<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/kontak', [HomeController::class, 'kontak'])->name('kontak.submit');

Route::get('/admin/login',  [LoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/logout', [LoginController::class, 'logout'])->name('admin.logout');

Route::prefix('admin')->name('admin.')->middleware(\App\Http\Middleware\AdminAuth::class)->group(function () {
    Route::get('/',                    [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/fitur',               [AdminController::class, 'fiturIndex'])->name('fitur.index');
    Route::post('/fitur',              [AdminController::class, 'fiturStore'])->name('fitur.store');
    Route::put('/fitur/{id}',          [AdminController::class, 'fiturUpdate'])->name('fitur.update');
    Route::delete('/fitur/{id}',       [AdminController::class, 'fiturDestroy'])->name('fitur.destroy');
    Route::patch('/fitur/{id}/toggle', [AdminController::class, 'fiturToggle'])->name('fitur.toggle');
    Route::get('/faq',                 [AdminController::class, 'faqIndex'])->name('faq.index');
    Route::post('/faq',                [AdminController::class, 'faqStore'])->name('faq.store');
    Route::put('/faq/{id}',            [AdminController::class, 'faqUpdate'])->name('faq.update');
    Route::delete('/faq/{id}',         [AdminController::class, 'faqDestroy'])->name('faq.destroy');
    Route::get('/tentang',             [AdminController::class, 'tentangIndex'])->name('tentang.index');
    Route::post('/tentang',            [AdminController::class, 'tentangStore'])->name('tentang.store');
    Route::put('/tentang/{id}',        [AdminController::class, 'tentangUpdate'])->name('tentang.update');
    Route::delete('/tentang/{id}',     [AdminController::class, 'tentangDestroy'])->name('tentang.destroy');
    Route::get('/bantuan',             [AdminController::class, 'bantuanIndex'])->name('bantuan.index');
    Route::get('/ulasan',              [AdminController::class, 'ulasanIndex'])->name('ulasan.index');
    Route::post('/ulasan',             [AdminController::class, 'ulasanStore'])->name('ulasan.store');
    Route::put('/ulasan/{id}',         [AdminController::class, 'ulasanUpdate'])->name('ulasan.update');
    Route::delete('/ulasan/{id}',      [AdminController::class, 'ulasanDestroy'])->name('ulasan.destroy');
    Route::get('/kontak',              [AdminController::class, 'kontakIndex'])->name('kontak.index');
    Route::patch('/kontak/{id}/baca',  [AdminController::class, 'kontakBaca'])->name('kontak.baca');
    Route::delete('/kontak/{id}',      [AdminController::class, 'kontakDestroy'])->name('kontak.destroy');
    Route::get('/playstore',           [AdminController::class, 'playstoreIndex'])->name('playstore.index');
    Route::post('/playstore',          [AdminController::class, 'playstoreUpdate'])->name('playstore.update');
    Route::get('/settings',            [AdminController::class, 'settingsIndex'])->name('settings.index');
    Route::post('/settings',           [AdminController::class, 'settingsUpdate'])->name('settings.update');
    Route::post('/settings/background',[AdminController::class, 'uploadBackground'])->name('settings.background');
    Route::delete('/settings/background',[AdminController::class,'deleteBackground'])->name('settings.background.delete');
    Route::get('/media',               [AdminController::class, 'mediaIndex'])->name('media.index');
    Route::post('/media/upload-zip',   [AdminController::class, 'mediaUploadZip'])->name('media.upload-zip');
    Route::delete('/media/{filename}', [AdminController::class, 'mediaDelete'])->name('media.delete');
    Route::get('/instansi',            [AdminController::class, 'instansiIndex'])->name('instansi.index');
    Route::post('/instansi',           [AdminController::class, 'instansiStore'])->name('instansi.store');
    Route::put('/instansi/{id}',       [AdminController::class, 'instansiUpdate'])->name('instansi.update');
    Route::delete('/instansi/{id}',    [AdminController::class, 'instansiDestroy'])->name('instansi.destroy');
});
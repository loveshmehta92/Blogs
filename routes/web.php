<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Guestcontroller;
use App\Http\Controllers\Admincontroller;


Route::get('/',[Guestcontroller:: class ,'viewblogs'])->name('welcome');
Route::get('/blog/about',[Guestcontroller:: class ,'about'])->name('about');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/secure/adminloginblogs', [AdminController::class, 'adminlogin'])->name('admin.login');
Route::post('/secure/adminloginblogs', [AuthenticatedSessionController::class, 'store']);



Route:: middleware('auth')->group(function(){

    Route::get('/admin/dashboard',[Admincontroller ::class,'dashboard'])->name('admin.dashboard');
 Route::get('/admin/manage_blogs',[AdminController:: class,'Blog'])->name('admin.manage_blogs');


    Route::get('/admin/write_blog',[AdminController:: class,'write_blogs'])->name('admin.write_blogs');
        Route::post('/admin/write_blog',[AdminController:: class,'store_blogs'])->name('admin.store_blogs');

        Route::get('/admin/showblogs/{id}',[AdminController:: class,'show_blog'])->name('admin.show_blog');



});

require __DIR__.'/auth.php';

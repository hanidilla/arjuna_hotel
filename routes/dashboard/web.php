<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\IndexController;
use App\Http\Controllers\Website\AktivitesController;
use App\Http\Controllers\Website\KontakController;
use App\Http\Controllers\Website\RestoranController;
use App\Http\Controllers\Website\RoomController;
use App\Http\Controllers\Website\HomeController;
use App\Http\Controllers\Dashboard\ContentController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Auth\LoginController;

Route::middleware(['auth'])->group(function () {
    //admin
    Route::get('/home', [IndexController::class, 'index'])->name('home_admin');
    //ini routenya dari content
    Route::get('/content/{id_category_content?}', [ContentController::class, 'index'])->name('content');
    Route::get('/content/create/{id_category_content}', [ContentController::class, 'create'])->name('content_create');
    Route::post('/content_manager/store', [ContentController::class, 'store'])->name('content_store');
    Route::get('/content_manager/edit/{id_content}', [ContentController::class, 'edit'])->name('content_edit');
    Route::patch('/content_manager/update/{id_content}', [ContentController::class, 'update'])->name('content_update');
    Route::delete('/content_manager/delete/{id}', [ContentController::class, 'destroy'])->name('content_delete');
    Route::post('/contact/store', [ContentController::class, 'storeCont'])->name('contact_store');
    Route::patch('/contact/update/{id}', [ContentController::class, 'updateCont'])->name('contact_update');
    Route::get('/contact', [ContentController::class, 'contact'])->name('contact');
    Route::get('/contact/create', [ContentController::class, 'contactcreate'])->name('contact_create');
    Route::get('/contact/edit/{id}', [ContentController::class, 'contactedit'])->name('contact_edit');
    Route::delete('/contact/delete/{id}', [ContentController::class, 'contactdelete'])->name('contact_delete');
    Route::get('/Category', [CategoryController::class, 'index'])->name('category');
    Route::get('/category/create', [CategoryController::class, 'create'])->name('category_create');
    Route::post('/category/store', [CategoryController::class, 'store'])->name('category_store');
    Route::get('/category/delete/{id}', [CategoryController::class, 'destroy'])->name('category_delete');
    //Route::post('/upload-image/{name_category_content}', [ContentController::class, 'uploadImage'])->name('image_upload');
});
//login admin
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

//front page
Route::get('/', [HomeController::class, 'index'])->name('home_front');
Route::get('/rooms', [RoomController::class, 'index']);
Route::get('/resto', [RestoranController::class, 'index']);
Route::get('/aktiv', [AktivitesController::class, 'index']);
Route::get('/kontak', [KontakController::class, 'index']);



<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

// require __DIR__ . '/frontend/web.php'; //Dilla
require __DIR__ . '/dashboard/web.php'; //Dilla
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/test-db', function () {
    try {
        DB::connection()->getPdo();
        return "Koneksi ke database berhasil!";
    } catch (\Exception $e) {
        return "Tidak bisa terhubung ke database. Error: " . $e->getMessage();
    }
});

Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');





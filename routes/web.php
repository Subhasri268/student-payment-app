<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
// Route::resource('courses', CourseController::class);


Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/create', [CourseController::class, 'create']);
Route::post('/courses', [CourseController::class, 'store']);
// Edit (Form)
Route::get('/courses/{id}/edit', [CourseController::class, 'edit']);

// Update
Route::put('/courses/{id}', [CourseController::class, 'update']);

// Delete
Route::delete('/courses/{id}', [CourseController::class, 'destroy']);


Route::post('/buy/{course_id}', [OrderController::class, 'buy']);
Route::get('/checkout/{order_id}', [OrderController::class, 'checkout'])->middleware('auth');
Route::get('/payment-success', [OrderController::class, 'paymentSuccess']);
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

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
    return redirect()->route('users.index');
});

/**
 * User CRUD Routes
 * 
 * These routes handle all CRUD operations for users:
 * - GET /users: Main interface (form + table)
 * - GET /users/list: AJAX endpoint to fetch all users
 * - GET /users/{id}: AJAX endpoint to fetch single user
 * - POST /users: Create new user
 * - PUT /users/{id}: Update existing user
 * - DELETE /users/{id}: Delete user
 */
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/users/list', [UserController::class, 'getUsers'])->name('users.list');
Route::get('/users/{id}', [UserController::class, 'getUser'])->name('users.get');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

<?php

use Illuminate\Support\Facades\Route;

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

use App\Http\Controllers\ToDoTaskController;

Route::get('/', function () {
    return redirect('/todotask'); // redirect home to ToDoTask
});

Route::get('/todotask', [ToDoTaskController::class, 'singlePage'])->name('todotask.index');

Route::resource('/todotask', ToDoTaskController::class);

Route::resource('task', TaskController::class);

<?php

use App\Http\Controllers\FavoritesController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\ProfilesController;
use App\Http\Controllers\RepliesController;
use App\Http\Controllers\ThreadsController;
use App\Http\Controllers\ThreadSubscriptionsController;
use App\Http\Controllers\Api\UsersController;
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

Route::get('/', function () {
    return view('dashboard');
});

Route::resource('threads', ThreadsController::class)->except(['show', 'index', 'destroy']);
Route::get('threads/{channel?}', [ThreadsController::class, 'index'])->name('threads.index');
Route::get('threads/{channel}/{thread}', [ThreadsController::class, 'show'])->name('threads.show');
Route::delete('threads/{channel}/{thread}', [ThreadsController::class, 'destroy'])->name('threads.destory');
Route::get('threads/{channel}/{thread}/replies', [RepliesController::class, 'index'])->name('reply.index');
Route::post('threads/{channel}/{thread}/replies', [RepliesController::class, 'store'])->name('reply.store');
Route::patch('/replies/{reply}', [RepliesController::class, 'update'])->name('reply.update');
Route::delete('/replies/{reply}', [RepliesController::class, 'destroy'])->name('reply.destroy');
Route::post('replies/{reply}/favorites', [FavoritesController::class, 'store'])->name('reply.favorite');
Route::delete('replies/{reply}/favorites', [FavoritesController::class, 'destroy'])->name('reply.unfavorite');
Route::post('/threads/{channel}/{thread}/subscriptions', [ThreadSubscriptionsController::class, 'store']);
Route::delete('/threads/{channel}/{thread}/subscriptions', [ThreadSubscriptionsController::class, 'destroy']);

Route::get('profiles/{user}', [ProfilesController::class, 'show'])->name('profile');
Route::get('profiles/{user}/notifications', [NotificationsController::class, 'index']);
Route::delete('profiles/{user}/notifications/{notification}', [NotificationsController::class, 'destroy']);

Route::get('api/users', [UsersController::class, 'index']);

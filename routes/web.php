<?php

use App\Http\Controllers\FavoritesController;
use App\Http\Controllers\LockedThreadsController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\ProfilesController;
use App\Http\Controllers\RepliesController;
use App\Http\Controllers\ThreadsController;
use App\Http\Controllers\ThreadSubscriptionsController;
use App\Http\Controllers\Api\UsersController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\Api\AvatarController;
use App\Http\Controllers\BestRepliesController;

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

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware(['guest'])
    ->name('login');

$limiter = config('fortify.limiters.login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware(array_filter([
        'guest',
        $limiter ? 'throttle:'.$limiter : null,
    ]));

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

Route::get('/', function () {
    return view('dashboard');
});
Route::get('/register', [RegisteredUserController::class, 'create'])
    ->middleware(['guest'])
    ->name('register');

Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware(['guest']);

Route::get('threads/search', [\App\Http\Controllers\SearchController::class, 'show'])->name('search');
Route::resource('threads', ThreadsController::class)->except(['show', 'index', 'destroy']);
Route::get('threads/{channel?}', [ThreadsController::class, 'index'])->name('threads.index');
Route::get('threads/{channel}/{thread}', [ThreadsController::class, 'show'])->name('threads.show');
Route::patch('threads/{channel}/{thread}', [ThreadsController::class, 'update'])->name('threads.update');
Route::post('locked-threads/{thread}', [LockedThreadsController::class, 'store'])->name('locked-threads.store');
Route::delete('locked-threads/{thread}', [LockedThreadsController::class, 'destroy'])->name('locked-threads.destroy');
Route::delete('threads/{channel}/{thread}', [ThreadsController::class, 'destroy'])->name('threads.destory');
Route::get('threads/{channel}/{thread}/replies', [RepliesController::class, 'index'])->name('reply.index');
Route::post('threads/{channel}/{thread}/replies', [RepliesController::class, 'store'])->name('reply.store');
Route::patch('/replies/{reply}', [RepliesController::class, 'update'])->name('reply.update');
Route::delete('/replies/{reply}', [RepliesController::class, 'destroy'])->name('reply.destroy');
Route::post('/replies/{reply}/best', [BestRepliesController::class, 'store'])->name('best-replies.store');
Route::post('replies/{reply}/favorites', [FavoritesController::class, 'store'])->name('reply.favorite');
Route::delete('replies/{reply}/favorites', [FavoritesController::class, 'destroy'])->name('reply.unfavorite');
Route::post('/threads/{channel}/{thread}/subscriptions', [ThreadSubscriptionsController::class, 'store']);
Route::delete('/threads/{channel}/{thread}/subscriptions', [ThreadSubscriptionsController::class, 'destroy']);

Route::get('profiles/{user}', [ProfilesController::class, 'show'])->name('profile');
Route::get('profiles/{user}/notifications', [NotificationsController::class, 'index']);
Route::delete('profiles/{user}/notifications/{notification}', [NotificationsController::class, 'destroy']);

Route::get('api/users', [UsersController::class, 'index']);
Route::post('api/users/{user}/avatar', [AvatarController::class, 'store']);

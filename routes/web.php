<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;

use App\Http\Controllers\MasterListController;
use App\Http\Controllers\MasterIndependentController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\VotingDashboardController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();
Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard.index');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/public-surveys/{survey}/start', [VoteController::class, 'welcome'])
    ->name('public-survey.start');



Route::get('/dashboard-voting/{survey}', [VotingDashboardController::class, 'show'])
    ->name('dashboard.voting.show');

Route::get('/dashboard-voting/{survey}/hourly', [\App\Http\Controllers\VotingDashboardController::class, 'hourly'])
    ->name('dashboard.voting.hourly');

    Route::get('/dashboard-voting/{survey}/stats',
    [\App\Http\Controllers\VotingDashboardController::class, 'stats']
)->name('dashboard.voting.stats');


Route::group(['middleware' => ['auth']], function() {
    Route::resource('permissions', PermissionController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);

    Route::resource('master-lists', MasterListController::class);
    Route::resource('master-independents', MasterIndependentController::class);
    Route::resource('surveys', SurveyController::class);

    Route::patch('/surveys/{survey}/close', [SurveyController::class, 'close'])->name('surveys.close');

});

Route::middleware('survey.cookie')->group(function () {
    Route::get('/public-surveys/{survey}', [VoteController::class, 'show'])->name('public-survey.show');
    Route::post('/public-surveys/{survey}', [VoteController::class, 'store'])->name('public-survey.store');

});



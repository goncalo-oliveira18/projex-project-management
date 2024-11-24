<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TaskTableController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;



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

// Home
Route::redirect('/', '/mainPage');

// Cards
Route::controller(CardController::class)->group(function () {
    Route::get('/cards', 'list')->name('cards');
    Route::get('/cards/{id}', 'show');
});

//Projects
Route::controller(ProjectController::class)->group(function () {
    Route::get('/projects', 'list')->name('projects');
    Route::get('/projects/search', 'searchAjax')->name('projects.search.ajax');
    Route::get('/project/{id}', 'show')->name('projects.show');
    Route::get('/projects/createProject', 'create')->name('projects.create');
    Route::post('/projects', 'store')->name('projects.store');
    Route::delete('/projects/{project}/remove-user/{user}', 'removeUserFromProject')->name('projects.removeUser');
});




// API
Route::controller(CardController::class)->group(function () {
    Route::put('/api/cards', 'create');
    Route::delete('/api/cards/{card_id}', 'delete');
});

Route::controller(ItemController::class)->group(function () {
    Route::put('/api/cards/{card_id}', 'create');
    Route::post('/api/item/{id}', 'update');
    Route::delete('/api/item/{id}', 'delete');
});


// Authentication
Route::controller(LoginController::class)->group(function () {
    Route::get('/mainPage', 'mainPage')->name('main.page');
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
    Route::get('/logout', 'logout')->name('logout');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register');
    Route::get('/get-cities/{country}', 'getCitiesByCountry')->name('getCities'); 
});

Route::controller(AccountController::class)->group(function () {
    Route::get('/account', 'showAccountPage')->name('account.show');
    Route::get('edit-account', 'showEditAccountPage');
    //Route::put('/account/update', 'update')->name('account.update');
    Route::put('/account/update/{id?}', 'update')->name('account.update');
    Route::put('/account/updatePassword/{id?}', 'updatePassword')->name('account.update.password');
    //Route::get('/admin', 'listUsers')->name('admin.show');

});

// Invitations
Route::controller(InvitationController::class)->group(function () {
    Route::post('/invitations/{invitation}/accept', 'accept')->name('invitation.accept');
    Route::delete('/invitations/{invitation}/decline', 'decline')->name('invitation.decline');
    Route::get('/invite/account/{account}/project/{project}/show', 'show')->name('invitation.show');
    Route::post('/projects/{project}/invite',  'invite')->name('invitation.invite');
});


Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::post('/admin', [RegisterController::class, 'register']);
    Route::get('/admin', [AdminController::class, 'listUsers'])->name('admin.users');
    //Route::get('/account/manage/{id}', [AccountController::class, 'manage'])->name('account.manage');
    Route::delete('/admin/delete/{id}', [AdminController::class, 'delete'])->name('admin.delete');
    Route::patch('/admin/block/{id}', [AdminController::class, 'blockAccount'])->name('admin.block');
    Route::get('/account/manage/{id}', [AccountController::class, 'manageAccount'])->name('manageAccount.show');
    Route::get('/admin/search',  [AdminController::class,'searchAjax'])->name('users.search.ajax');
});

// TaskTables
Route::controller(TaskTableController::class)->group(function () {
    Route::get('/projects/{project}/task-tables', 'show')->name('taskTables.show');
    Route::get('/projects/{project}/task-tables/search', 'searchAjax')->name('task.search.ajax');
    Route::get('/project/{project}/task-tables', 'create')->name('taskTable.create');
    Route::get('/project/{project}/task-tables/{pos}', 'id_by_pos')->name('taskTable.id_by_pos');
    Route::post('/project/{project}/task-tables', 'store')->name('taskTable.store');
});


//Tasks
Route::controller(TaskController::class)->group(function () {
    Route::get('/task/{id}', 'show')->name('task');
    Route::put('/task/{id}', 'update')->name('task.update');
    Route::post('/task/{id}/delete', 'delete')->name('task.delete');
    Route::post('/task/{id}/complete', 'complete')->name('task.complete');
    Route::post('/task/{id}/incomplete', 'incomplete')->name('task.incomplete');
    Route::post('/taskTable/{taskTable}/storeTask', 'store')->name('task.store');
    Route::delete('/tasks/{task}/remove-user/{user}', 'removeUser')->name('tasks.removeUser');
    Route::post('/task/{id}/change-position/{posDest}/{tableDest}', 'changeTaskPosition')->name('tasks.changePosition');
});

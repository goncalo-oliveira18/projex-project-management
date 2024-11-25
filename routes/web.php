<?php

use Illuminate\Support\Facades\Route;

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
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('projects'); 
    }
    return redirect()->route('main.page');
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
});


//Routes that require authentication
Route::middleware('auth')->group(function () {
    //Account
    Route::controller(AccountController::class)->group(function () {
        Route::get('/account', 'showAccountPage')->name('account.show');
        Route::get('edit-account', 'showEditAccountPage');
        Route::put('/account/update/{id?}', 'update')->where('id', '[0-9]+')->name('account.update');
        Route::put('/account/updatePassword/{id?}', 'updatePassword')->where('id', '[0-9]+')->name('account.update.password');
    });

    // Invitations
    Route::controller(InvitationController::class)->group(function () {
        Route::post('/invitations/{invitation}/accept', 'accept')->where('invitation', '[0-9]+')->name('invitation.accept');
        Route::delete('/invitations/{invitation}/decline', 'decline')->where('invitation', '[0-9]+')->name('invitation.decline');
        Route::get('/invite/account/{account}/project/{project}/show', 'show')->where('account', '[0-9]+')->where('project', '[0-9]+')->name('invitation.show'); //ToDo
    });
    //Projects
    Route::controller(ProjectController::class)->group(function () {
        Route::get('/projects', 'list')->name('projects');
        Route::get('/projects/search', 'searchAjax')->name('projects.search.ajax');
        Route::post('/projects', 'store')->name('projects.store');
    });
});
//Routes that require authentication and being a project member
Route::middleware(['auth', 'project.member'])->group(function () {
    //Projects
    Route::controller(ProjectController::class)->group(function () {
        Route::get('/project/{project}', 'show')->where('project', '[0-9]+')->name('project.show');
    });

    // TaskTables
    Route::controller(TaskTableController::class)->group(function () {
        Route::get('/project/{project}/task-tables', 'show')->name('taskTables.show');
        Route::get('/project/{project}/task-tables/search', 'searchAjax')->name('task.search.ajax');
        Route::get('/project/{project}/task-tables/{pos}', 'id_by_pos')->name('taskTable.id_by_pos');
    })->where(['project' => '[0-9]+']);

    //Tasks
    Route::controller(TaskController::class)->group(function () {
        Route::get('/task/{task}', 'show')->name('task');
        Route::put('/task/{task}', 'update')->where('task', '[0-9]+')->name('task.update');
        Route::post('/task/{task}/delete', 'delete')->where('task', '[0-9]+')->name('task.delete');
        Route::post('/task/{task}/complete', 'complete')->where('task', '[0-9]+')->name('task.complete');
        Route::post('/task/{task}/incomplete', 'incomplete')->where('task', '[0-9]+')->name('task.incomplete');
        Route::post('/taskTable/{taskTable}/storeTask', 'store')->where('taskTable', '[0-9]+')->name('task.store');
        Route::delete('/tasks/{task}/remove-user/{user}', 'removeUser')->where('task', '[0-9]+')->where('user', '[0-9]+')->name('tasks.removeUser');
        Route::post('/task/{task}/change-position/{posDest}/{tableDest}', 'changeTaskPosition')->where('task', '[0-9]+')->where('posDest', '[0-9]+')->where('tableDest', '[0-9]+')->name('tasks.changePosition');
    });

});

//Routes that require authentication and being a project member
Route::middleware(['auth', 'project.coordinator'])->group(function () {
    //Project
    Route::controller(ProjectController::class)->group(function () {
        Route::post('/project/{project}/task-tables', 'store')->name('taskTable.store');
    });
    // TaskTables
    Route::controller(TaskTableController::class)->group(function () {
        Route::post('/project/{project}/task-tables', 'store')->name('taskTable.store');
    });
    Route::controller(InvitationController::class)->group(function () {
        Route::post('/project/{project}/invite',  'invite')->name('invitation.invite');
    });
})->where(['project' => '[0-9]+']);

Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::post('/admin', [RegisterController::class, 'register']);
    Route::get('/admin', [AdminController::class, 'listUsers'])->name('admin.users');
    Route::delete('/admin/delete/{id}', [AdminController::class, 'delete'])->where('id', '[0-9]+')->name('admin.delete');
    Route::patch('/admin/block/{id}', [AdminController::class, 'blockAccount'])->where('id', '[0-9]+')->name('admin.block');
    Route::get('/account/manage/{id}', [AccountController::class, 'manageAccount'])->where('id', '[0-9]+')->name('manageAccount.show');
    Route::get('/admin/search',  [AdminController::class,'searchAjax'])->name('users.search.ajax');
});

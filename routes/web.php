<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// ADMIN CONTROLLERS
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\GlobalSearchController;
// USER CONTROLLERS
use App\Http\Controllers\User\ProjectController as UserProjectController;
use App\Http\Controllers\User\TaskController as UserTaskController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;


// ---------------------------------------------------------
// PAGE D'ACCUEIL
// ---------------------------------------------------------
// Route::get('/', function () {
//     return Inertia::render('Welcome', [
//         'canLogin' => Route::has('login'),
//         'canRegister' => Route::has('register'),
//         'laravelVersion' => Application::VERSION,
//         'phpVersion' => PHP_VERSION,
//     ]);
// });

Route::get('/',function() {
    return Inertia::render('Auth/Login');
});

// Route::get('/profil', function() {
//     return Inertia::render('Profile/Edit2');
// })->name('profil');



// ---------------------------------------------------------
// ADMIN
// ---------------------------------------------------------
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {

    // Route::get('/dashboard', function () {
    //     return Inertia::render('Admin/Dashboard');
    // })->name('dashboard');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', UserController::class);
    Route::resource('projects', ProjectController::class);
    //possibllité de modifié une tache
    Route::resource('tasks', TaskController::class);
    // Créer et supprimer des tâches pour un projet
Route::post('projects/{project}/tasks', [TaskController::class, 'store'])->name('projects.tasks.store');
Route::delete('tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
Route::get('/tasks', [TaskController::class, 'index'])->name('admin.tasks.index');
Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
Route::post('/projects/{project}/tasks/bulk', [TaskController::class, 'storeBulk']);

//planifier
Route::get('projects/{project}/planning', [ProjectController::class, 'planning'])
    ->name('projects.planning');
    //Détails
Route::get(
  '/projects/{project}/details',
  [ProjectController::class, 'details']
)->name('admin.projects.details');    
//replanifié
Route::post('/projects/{project}/replanifier', [ProjectController::class, 'replanifier'])->name('admin.projects.replanifier');

    // Route::resource('members', MemberController::class);
  // Membres : ajout et suppression
    Route::post('projects/{project}/members', [MemberController::class, 'store'])->name('projects.members.store');
    Route::delete('members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');

    // Route::resource('notifications', NotificationController::class);
    Route::delete('/notifications/{notification}', [\App\Http\Controllers\Admin\NotificationController::class, 'destroy'])
    ->name('admin.notifications.destroy');

    Route::get('/admin/notifications', [\App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('admin.notifications');

Route::post('/notifications', [\App\Http\Controllers\Admin\NotificationController::class, 'store'])->name('admin.notifications.store');
Route::post('/notifications/{notification}/read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('admin.notifications.read');
});


// ---------------------------------------------------------
// USER (ne pas changer)
// ---------------------------------------------------------
// Route::middleware(['auth', 'verified'])->group(function () {

//     // Dashboard utilisateur
//     // Route::get('/dashboard', function () {
//     //     return Inertia::render('User/Dashboard');
//     // })->name('dashboard');
//     Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');


//     //  ROUTES UTILISATEUR
//     Route::get('/projects', [UserProjectController::class, 'index'])->name('user.projects.index');
//     Route::get('/tasks', [UserTaskController::class, 'index'])->name('user.tasks.index');
//     //  Notifications utilisateur
// Route::get('/notifications', [\App\Http\Controllers\User\NotificationController::class, 'index'])
//     ->name('user.notifications.index');

// Route::patch('/notifications/{notification}/read', [\App\Http\Controllers\User\NotificationController::class, 'markAsRead'])
//     ->name('user.notifications.read');
// });
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\User\DashboardController::class, 'index'])->name('dashboard');

    // Mes projets
    Route::get('/projects', [\App\Http\Controllers\User\ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [\App\Http\Controllers\User\ProjectController::class, 'show'])->name('projects.show');
    


    // Mes tâches
    Route::get('/tasks', [\App\Http\Controllers\User\TaskController::class, 'index'])->name('tasks.index');

    // Ajouter une tâche dans un projet
    Route::post('/projects/{project}/tasks', [\App\Http\Controllers\User\TaskController::class, 'store'])->name('tasks.store');


     Route::post('/tasks/{task}/report', [\App\Http\Controllers\User\TaskController::class, 'report'])->name('tasks.report');
    
    
    // Changer statut d'une tâche
    Route::put('/tasks/{task}/status', [\App\Http\Controllers\User\TaskController::class, 'update'])->name('tasks.updateStatus');
  
   
   
    // Notifications
    // Route::get('/notifications', [\App\Http\Controllers\User\NotificationController::class, 'index'])->name('notifications.index');
    // Route::patch('/notifications/{notification}/read', [\App\Http\Controllers\User\NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Route::get('/notifications', [\App\Http\Controllers\User\NotificationController::class, 'index'])->name('user.notifications');
    // Route::post('/notifications/{notification}/read', [\App\Http\Controllers\User\NotificationController::class, 'markAsRead'])->name('user.notifications.read');
Route::get('/notifications', [\App\Http\Controllers\User\NotificationController::class, 'index'])
        ->name('user.notifications');
// routes/web.php ou route Inertia côté user
Route::delete('/notifications/{notification}', [\App\Http\Controllers\User\NotificationController::class, 'destroy'])
    ->name('user.notifications.destroy');

    // Ajouter une notification
    Route::post('/notifications', [\App\Http\Controllers\User\NotificationController::class, 'store'])
        ->name('user.notifications.store');

    // Marquer comme lue
    Route::post('/notifications/{notification}/read', [\App\Http\Controllers\User\NotificationController::class, 'markAsRead'])
        ->name('user.notifications.read');


});

// ---------------------------------------------------------
// PROFILE
// ---------------------------------------------------------


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profil', [ProfileController::class, 'edituser'])->name('profil.edituser');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/search', [GlobalSearchController::class, 'index'])->name('search.index');
});


require __DIR__.'/auth.php';

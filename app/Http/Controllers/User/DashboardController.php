<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
   public function index()
{
    $user = Auth::user();

    // 5 derniers projets où l'utilisateur a au moins une tâche
    $lastProjects = Project::whereHas('taches', function($q) use ($user) {
            $q->where('assigned_to', $user->id);
        })
        ->latest()
        ->take(5)
        ->get();

    // 5 dernières tâches assignées
    $lastTasks = $user->tachesAssignees()->latest()->take(5)->get();

    // Tâches en retard (date_fin passée et statut != terminee)
    $overdueTasks = $user->tachesAssignees()
                         ->where('date_fin', '<', now())
                         ->where('statut', '!=', 'terminee')
                         ->latest()
                         ->take(5)
                         ->get();

    // Notifications non lues
    $notifications = $user->notificationsCustom()
                          ->whereNull('read_at')
                          ->latest()
                          ->get();

    // Stats
    $stats = [
        'projects' => Project::whereHas('taches', function($q) use ($user) {
            $q->where('assigned_to', $user->id);
        })->count(),
        'tasks' => $user->tachesAssignees()->count(),
        'overdue' => $overdueTasks->count(), // Nombre de tâches en retard
    ];

    return Inertia::render('User/Dashboard', [
        'stats' => $stats,
        'lastProjects' => $lastProjects,
        'lastTasks' => $lastTasks,
        'overdueTasks' => $overdueTasks, // On passe les tâches en retard à la vue
        'notifications' => $notifications
    ]);
}

    
}

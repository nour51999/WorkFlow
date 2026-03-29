<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Project;
use App\Models\User;
use App\Models\Task;
use Illuminate\Http\Request;

use Inertia\Inertia;

class ProjectController extends Controller
{
   

// public function index()
// {
//     $user = Auth::user();

//     // Projets où l'utilisateur a des tâches
//     $projects = Project::whereHas('taches', function ($q) use ($user) {
//             $q->where('assigned_to', $user->id);
//         })
//         ->with(['taches' => function ($q) use ($user) {
//             $q->where('assigned_to', $user->id)
//               ->orderBy('created_at', 'desc')
//               ->select([
//                   'id',
//                   'project_id',
//                   'titre',
//                   'priorite',
//                   'statut',
//                   'section',
//                   'assigned_to'
//               ]);
//         }])
//         ->orderBy('created_at', 'desc')
//         ->get();

//     // Met à jour l'état de chaque projet avant d'envoyer à la vue
//     foreach ($projects as $project) {
//         $project->updateEtat();
//     }

//     return Inertia::render('User/Projects/Index', [
//         'projects' => $projects
//     ]);
// }
public function index()
{
    $user = Auth::user();

    // Pagination : 5 projets par page (modifiable)
    $projects = Project::whereHas('taches', function ($q) use ($user) {
            $q->where('assigned_to', $user->id);
        })
        ->with(['taches' => function ($q) use ($user) {
            $q->where('assigned_to', $user->id)
              ->orderBy('created_at', 'desc')
              ->select([
                  'id',
                  'project_id',
                  'titre',
                  'priorite',
                  'statut',
                  'section',
                  'assigned_to',
                  'date_fin'
              ]);
        }])
        ->orderBy('created_at', 'desc')
        ->paginate(5); // 👈 Pagination activée

    // Vérifier les tâches en retard
    foreach ($projects as $project) {
        foreach ($project->taches as $task) {
            $task->checkAndUpdateRetard();
        }
    }

    return Inertia::render('User/Projects/Index', [
        'projects' => $projects
    ]);
}



public function show(Project $project)
{
    $user = Auth::user();

    // Charger uniquement les tâches assignées à l'utilisateur avec relation assigneA
    $project->load(['taches' => function ($query) use ($user) {
        $query->where('assigned_to', $user->id)
              ->with('assigneA')       // relation de l'utilisateur assigné
              ->orderBy('created_at', 'desc'); // optionnel : trier par date de création
    }]);

    return Inertia::render('User/Projects/Show', [
        'project' => $project,
   
        'authUser' => $user
    ]);
}

   
}

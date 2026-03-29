<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
    use App\Models\Notification;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
//     public function index(Request $request)
// {
//     // Construire la requête AVANT les filtres
//     $query = Project::with(['createur'])
//         ->orderBy('created_at', 'desc');

//     // Recherche par titre
//     if ($request->search) {
//         $query->where('titre', 'like', '%' . $request->search . '%');
//     }

//     // Filtre par priorité
//     if ($request->priorite) {
//         $query->where('priorite', $request->priorite);
//     }

//     // Exécuter la requête
//     $projects = $query->get();

//     return inertia('Admin/Projects/Index', [
//         'projects' => $projects,
//         'filters' => $request->only(['priorite', 'search']),
//     ]);
// }



// public function index(Request $request)
// {
//     // Construire la requête AVANT les filtres
//     $query = Project::with(['createur'])
//         ->orderBy('created_at', 'desc');

//     // Recherche par titre
//     if ($request->search) {
//         $query->where('titre', 'like', '%' . $request->search . '%');
//     }

//     // Filtre par priorité
//     if ($request->priorite) {
//         $query->where('priorite', $request->priorite);
//     }

//     // Exécuter la requête
//     $projects = $query->get();

//     //  AJOUT ESSENTIEL : détection retard
//     foreach ($projects as $project) {

//         if (
//             $project->date_fin &&
//             Carbon::now()->gt($project->date_fin) &&
//             $project->etat !== 'termine' &&
//             $project->etat !== 'en_retard'
//         ) {
//             // Mettre le projet en retard
//             $project->update(['etat' => 'en_retard']);

//             // Notifier les admins
//             $admins = User::where('role', 'admin')->get();

//             foreach ($admins as $admin) {
//                 Notification::create([
//                     'user_id' => $admin->id,
//                     'message' => "Le projet '{$project->titre}' est en retard.",
//                     'type' => 'project_retard'
//                 ]);
//             }
//         }
//     }

//     return inertia('Admin/Projects/Index', [
//         'projects' => $projects,
//         'filters' => $request->only(['priorite', 'search']),
//     ]);
// }
public function index(Request $request)
{
    // Construire la requête de base
    $query = Project::with(['createur', 'taches'])
        ->orderBy('created_at', 'desc');

    // Filtre par recherche
    if ($request->search) {
        $query->where('titre', 'like', '%' . $request->search . '%');
    }

    // Filtre par priorité
    if ($request->priorite) {
        $query->where('priorite', $request->priorite);
    }

    $projects = $query->paginate(10)->withQueryString();
    // Récupérer les projets
   

    // Mettre à jour l'état de chaque projet selon les tâches
    foreach ($projects as $project) {
        $project->updateEtat(); // <-- logique dans le modèle Project
    }

    return inertia('Admin/Projects/Index', [
        'projects' => $projects,
        'filters' => $request->only(['priorite', 'search']),
    ]);
}


    public function create()
    {
        return inertia('Admin/Projects/Create');
    }


public function store(Request $request)
{
    $request->validate([
        'titre' => 'required',
        'description' => 'nullable',
        'date_debut' => 'nullable|date',
        'date_fin' => 'nullable|date',
        'priorite' => 'required|in:faible,moyenne,elevee'
    ]);

    $project = Project::create([
        'titre' => $request->titre,
        'description' => $request->description,
        'date_debut' => $request->date_debut,
        'date_fin' => $request->date_fin,
        'priorite' => $request->priorite,
        'created_by' => auth()->id(),
    ]);

    Member::create([
        'project_id' => $project->id,
        'user_id' => auth()->id(),
        'type' => 'owner'
    ]);

    //  Notifier tous les utilisateurs sauf l'admin
    
return redirect()->route('admin.projects.index')
                 ->with('flash', ['success' => 'Projet créé avec succès !']);

}


    public function show(Project $project)
    {
        $allUsers = User::all(); // tous les users pour pouvoir les assigner

    return inertia('Admin/Projects/Show', [
        'project' => $project->load(['membres.user', 'taches.assigneA']),
        'allUsers' => $allUsers,
    ]);
    }


    public function edit(Project $project)
{
    return inertia('Admin/Projects/Edit', [
        'project' => $project,
        'authUser' => auth()->user(),
        // 'notifications' => Notification::where('user_id', auth()->id())->get()

       
    ]);
    
}

public function update(Request $request, Project $project)
{
    $request->validate([
        'titre' => 'required|string|max:255',
        'description' => 'nullable|string',
        'date_debut' => 'nullable|date',
        'date_fin' => 'nullable|date|after_or_equal:date_debut',
        'priorite' => 'required|in:faible,moyenne,elevee',
    ]);

    $project->update([
        'titre' => $request->titre,
        'description' => $request->description,
        'date_debut' => $request->date_debut,
        'date_fin' => $request->date_fin,
        'priorite' => $request->priorite,
    ]);

    return redirect()->route('admin.projects.index')
                     ->with('flash', ['success' => 'Projet mis à jour avec succès !']);
}


 
public function destroy(Project $project)
{
    $project->delete();

    //  Correct : clé "success" directement
    

                     return redirect()->route('admin.projects.index')
                 ->with('flash', ['success' => 'Projet supprimé avec succès !']);

}
public function planning(Project $project)
{
    // Charger les tâches du projet
    $project->load('taches');

    return Inertia::render('Admin/Projects/Planning', [
        'project' => $project,
        'tasks' => $project->taches,
        'authUser' => Auth::user(), 
        'allUsers' => User::select('id', 'name')->get(),
        'notifications' => [],
    ]);
}

public function replanifier(Project $project)
{
    $tasks = $project->taches;

    // Exemple : simplement trier par priorité et remettre des dates
    $date = now();
    foreach ($tasks->sortByDesc('priorite') as $task) {
        $task->date_debut = $date;
        $task->date_fin = $date->addDays(2); // exemple : chaque tâche dure 2 jours
        $task->save();
        $date = $task->date_fin->addDay();
    }

    return redirect()->back()->with('flash', ['success' => 'Planification recalculée !']);
}

public function details(Project $project)
{
    $project->load(['taches.assigneA']);


    return Inertia::render('Admin/Projects/Details', [
        'project' => $project
    ]);
}




}

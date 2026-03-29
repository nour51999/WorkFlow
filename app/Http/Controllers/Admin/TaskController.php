<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Mail\TacheNotificationMail;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;

class TaskController extends Controller
{
  public function index(Request $request)
{
    $query = Task::with(['projet', 'assigneA'])
        ->orderBy('created_at', 'desc');

    if ($request->user_id) {
        $query->where('assigned_to', $request->user_id);
    }

    if ($request->statut) {
        $query->where('statut', $request->statut);
    }

    if ($request->search) {
        $query->where('titre', 'like', '%' . $request->search . '%');
    }

    $tasks = $query->paginate(10)->withQueryString();

    $users = User::orderBy('name')->get();

    return inertia('Admin/Tasks/Index', [
        'tasks' => $tasks->through(function($task) {
            return [
                'id' => $task->id,
                'titre' => $task->titre,
                  'section' => $task->section,
                'projet' => $task->projet ? [
                    'id' => $task->projet->id,
                    'titre' => $task->projet->titre
                ] : null,
                'assigneA' => $task->assigneA ? [
                    'id' => $task->assigneA->id,
                    'name' => $task->assigneA->name
                ] : null,
                'priorite' => $task->priorite,
                'statut' => $task->statut,
                'created_at' => $task->created_at->toDateTimeString(),
                'date_fin' => $task->date_fin,
            ];
        }),
        'users' => $users,
        'filters' => $request->only(['user_id', 'statut', 'search']),
    ]);
}


   
public function store(Request $request, Project $project)
{
    // Validation des champs
    $request->validate([
        'titre' => 'required|string|max:255',
        'description' => 'nullable|string',
        'assigned_to' => 'nullable|exists:users,id',
        'priorite' => 'required|in:faible,moyenne,elevee',
        'statut' => 'required|in:a_faire,en_cours,en_attente,terminee,annulee',
         'date_fin' => 'nullable|date',
         'section'=>'nullable|string',
    ]);

    // Création de la tâche
    $task = Task::create([
        'project_id' => $project->id,
        'titre' => $request->titre,
        'description' => $request->description,
        'assigned_to' => $request->assigned_to,
        'priorite' => $request->priorite,
        'statut' => $request->statut,
        'section'=>$request->section,
        'date_fin' => $request->date_fin,
    ]);

    //  Notification pour l'utilisateur assigné
   if ($task->assigned_to) {

    $user = User::find($task->assigned_to);

    if ($user && $user->email) {

        $message = "Une nouvelle tâche '{$task->titre}' vous a été assignée dans le projet '{$project->titre}'.";

        Mail::to($user->email)
            ->send(new TacheNotificationMail($message));
    }
}

   return redirect()->route('admin.projects.show', $project->id)
                 ->with('flash', [
                     'success' => "Tâche '{$task->titre}' créée avec succès !"
                 ]);

                     
}


public function storeBulk(Request $request, Project $project)
{
    $request->validate([
        'section' => 'required|string',
        'tasks' => 'required|array',
        'tasks.*.titre' => 'required|string',
        'tasks.*.priorite' => 'required|string',
        'tasks.*.statut' => 'required|string',
        'tasks.*.date_fin' => 'nullable|date',
        'tasks.*.assigned_to' => 'nullable|exists:users,id',
    ]);

    // ✅ Charger une seule fois
    $users = User::all();

    foreach ($request->tasks as $taskData) {

        $task = $project->taches()->create([
            'titre' => $taskData['titre'],
            'assigned_to' => $taskData['assigned_to'] ?? null,
            'priorite' => $taskData['priorite'],
            'statut' => $taskData['statut'],
            'date_fin' => $taskData['date_fin'] ?? null,
            'section' => $request->section,
        ]);

        // 🔔 Notification DB (tous les users)
        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
                'message' => "Nouvelle tâche '{$task->titre}' créée dans le projet '{$project->titre}'.",
                'type' => 'task',
            ]);
        }

        // 📧 EMAIL (assigné seulement)
        if (!empty($taskData['assigned_to'])) {

            $assignedUser = $users->firstWhere('id', $taskData['assigned_to']);

            if ($assignedUser && $assignedUser->email) {

                $message = "Bonjour {$assignedUser->name},\n\nUne nouvelle tâche '{$task->titre}' vous a été assignée dans le projet '{$project->titre}'.";

                Mail::to($assignedUser->email)
                    ->queue(new TacheNotificationMail($message));
            }
        }
    }

    return redirect()->back()->with('flash', [
        'success' => 'Toutes les tâches ont été créées!'
    ]);
}




public function update(Request $request, Task $task)
{
    $request->validate([
        'titre' => 'required|string|max:255',
        'date_fin' => 'nullable|date',
        'assigned_to' => 'nullable|exists:users,id',
        'priorite' => 'required|in:faible,moyenne,elevee',
        'statut' => 'required|in:a_faire,en_cours,en_attente,terminee,annulee',
    ]);

    $task->update([
        'titre' => $request->titre,
        'date_fin' => $request->date_fin,
        'assigned_to' => $request->assigned_to,
        'priorite' => $request->priorite,
        'statut' => $request->statut,
    ]);

     if ($task->assigned_to) {
        Notification::create([
            'user_id' => $task->assigned_to,
            'message' => "La tâche '{$task->titre}' a été modifiée.",
            'type' => 'task',
        ]);

        //  EMAIL
        $user = User::find($task->assigned_to);

        if ($user && $user->email) {
              $projectName = $task->projet->titre ?? 'Projet inconnu';

            $message = "Bonjour {$user->name},\n\nLa tâche '{$task->titre}' du projet '{$projectName}' a été modifiée.";


            Mail::to($user->email)
                ->send(new TacheNotificationMail($message));
        }
    }

    return redirect()
        ->route('admin.projects.show', $task->project_id)
        ->with('flash', [
            'success' => "Tâche '{$task->titre}' modifiée avec succès !"
        ]);
}











public function destroy(Project $project, Task $task)
{
    $projectId = $task->project_id;

    // Charger la relation projet (important)
    $task->load('projet');

    // Vérifier si la tâche est assignée
    if ($task->assigned_to) {

        $user = User::find($task->assigned_to);

        if ($user) {

            // 🔔 Notification DB
            Notification::create([
                'user_id' => $user->id,
                'message' => "La tâche '{$task->titre}' a été supprimée par l'admin.",
                'type' => 'task_deleted',
            ]);

            // 📧 Email
            if ($user->email) {

                $projectName = $task->projet->titre ?? 'Projet inconnu';

                $message = "Bonjour {$user->name},\n\nLa tâche '{$task->titre}' du projet '{$projectName}' a été supprimée par l'administrateur.";

                Mail::to($user->email)
                    ->queue(new TacheNotificationMail($message)); // ⚡ queue recommandé
            }
        }
    }

    // 🗑️ Suppression
    $task->delete();

    return redirect()
        ->route('admin.projects.show', $projectId)
        ->with('flash', [
            'success' => "Tâche supprimée avec succès !"
        ]);
}
}

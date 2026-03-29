<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\TacheNotificationMail;
use Inertia\Inertia;
class TaskController extends Controller
{

   
   public function index(Request $request)
{
    $user = Auth::user(); // l'utilisateur connecté

    // Construire la requête pour récupérer les tâches assignées à cet utilisateur
    $query = Task::with(['projet', 'assigneA'])
        ->where('assigned_to', $user->id) // ← filtre pour l'utilisateur connecté
        ->orderBy('created_at', 'desc');

    // Filtrage supplémentaire si demandé
    if ($request->statut) {
        $query->where('statut', $request->statut);
    }

    if ($request->search) {
        $query->where('titre', 'like', '%' . $request->search . '%');
    }

    $tasks = $query->paginate(10)->withQueryString();

    // Récupérer tous les utilisateurs pour le filtre dropdown
    $users = User::orderBy('name')->get();

    // Renvoyer les données à Inertia
    return inertia('User/Tasks/Index', [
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
        'filters' => $request->only(['statut', 'search']), // plus besoin de user_id
    ]);
}


    // Ajouter une tâche à un projet dont l'utilisateur est membre
    // public function store(Request $request, $projectId)
    // {
    //     $request->validate([
    //         'titre' => 'required|string|max:255',
    //         'priorite' => 'required|in:faible,moyenne,elevee'
    //     ]);

    //     $task = Task::create([
    //         'project_id' => $projectId,
    //         'assigned_to' => auth()->id(),
    //         'titre' => $request->titre,
    //         'priorite' => $request->priorite,
    //         'statut' => 'a_faire',
    //     ]);

    //     // Notification à tous les admins
    //     $this->notifyAdmins("Nouvelle tâche créée : '{$task->titre}' par " . auth()->user()->name);

    //     return redirect()->back();
    // }
public function store(Request $request, $projectId)
{
    $request->validate([
        'titre' => 'required|string|max:255',
        'priorite' => 'required|in:faible,moyenne,elevee',
        'section' => 'required|string|max:255',
    ]);

    $task = Task::create([
        'project_id' => $projectId,
        'assigned_to' => auth()->id(),
        'titre' => $request->titre,
        'priorite' => $request->priorite,
        'statut' => 'a_faire',
        'section' => $request->section,
    ]);
      //  Charger la relation projet
    $task->load('projet');


    //+Notifications admins
    $this->notifyAdmins("Nouvelle tâche '{$task->titre}' créée dans le projet '{$task->projet->titre}' par " 
        . auth()->user()->name);

    return redirect()->back()->with('flash', [
        'success' => 'Tâche ajoutée avec succès !'
    ]);
}


    public function update(Request $request, Task $task)
{
    if ($task->assigned_to !== auth()->id()) {
        abort(403, "Vous n'êtes pas autorisé à modifier cette tâche.");
    }

    $request->validate([
        'statut' => 'required|in:a_faire,en_cours,en_attente,terminee,annulee',
    ]);

    $task->update([
        'statut' => $request->statut
    ]);

    //  +  Notifications admins
        $task->load('projet');
    $this->notifyAdmins(
        auth()->user()->name 
        . " a modifié la tâche '{$task->titre}' → nouveau statut : {$task->statut} créée dans le projet '{$task->projet->titre}'"
    );

    return redirect()->back()->with('flash', [
        'success' => 'Statut modifié avec succès !'
    ]);
}
    
    // Signaler un problème sur une tâche
public function report(Request $request, Task $task)
{
    $request->validate([
        'message' => 'required|string|max:500'
    ]);

    // Charger la relation projet si elle n'est pas déjà chargée
    $task->load('projet');

    // Construire le message avec le nom du projet
    $message = auth()->user()->name
        . " a signalé un problème sur la tâche « {$task->titre} »"
        . " dans le projet '{$task->projet->titre}' : "
        . $request->message;

    // Notifications + email pour les admins
    $this->notifyAdmins($message);

    return redirect()->back()->with('flash', [
        'success' => 'Le problème a été envoyé à l’admin.'
    ]);
}


   


    // Fonction helper pour notifier tous les admins
 protected function notifyAdmins(string $message)
{
    $admins = User::where('role', 'admin')->get();

    foreach ($admins as $admin) {

        // Notification DB
        Notification::create([
            'user_id' => $admin->id,
            'message' => $message,
            'type' => 'tache',
        ]);

        // MAIL
        if ($admin->email) {
            Mail::to($admin->email)
                ->queue(new TacheNotificationMail($message)); //  queue recommandé
        }
    }
}
}

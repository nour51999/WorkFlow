<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
//     protected $fillable = [
//         'titre','description','date_debut','date_fin',
//         'priorite','created_by','etat'
//     ];

//     public function createur()
//     {
//         return $this->belongsTo(User::class, 'created_by');
//     }

//     public function membres()
//     {
//         return $this->hasMany(Member::class);
//     }

//     public function taches()
//     {
//         return $this->hasMany(Task::class);
//     }


// public function isEnRetard()
// {
//     return $this->date_fin
//         && Carbon::now()->gt(Carbon::parse($this->date_fin))
//         && $this->etat !== 'termine';
// }

// public function checkAndUpdateRetard()
// {
//     // Si le projet est en retard et pas encore marqué
//     if ($this->isEnRetard() && $this->etat !== 'en_retard') {

//         // 1 Mettre à jour l'état
//         $this->update([
//             'etat' => 'en_retard'
//         ]);

//         // 2 Notifier tous les admins
//         $admins = User::where('role', 'admin')->get();

//         foreach ($admins as $admin) {
//             Notification::create([
//                 'user_id' => $admin->id,
//                 'message' => " Le projet '{$this->titre}' est en retard.",
//                 'type' => 'project_retard',
//             ]);
//         }
//     }
// }

    protected $fillable = [
        'titre','description','date_debut','date_fin',
        'priorite','created_by','etat'
    ];

    public function createur()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function membres()
    {
        return $this->hasMany(Member::class);
    }

    public function taches()
    {
        return $this->hasMany(Task::class);
    }

    // Vérifie si le projet est en retard
    public function isEnRetard()
{
    return $this->date_fin
        && Carbon::now()->gt(Carbon::parse($this->date_fin));
}

public function updateEtat()
{
    $totalTaches = $this->taches()->count();
    $tachesTerminees = $this->taches()->where('statut', 'terminee')->count();
    $tachesEnRetard = $this->taches()->where('statut', 'en_retard')->count();

    // 1 Si toutes les tâches sont terminées → projet terminé
    if ($totalTaches > 0 && $totalTaches === $tachesTerminees) {
        $newEtat = 'termine';
    }
    // 2 Si au moins une tâche est en retard → projet en_retard
    elseif ($tachesEnRetard > 0) {
        $newEtat = 'en_retard';
    }
    // 3 Sinon → projet en_cours
    else {
        $newEtat = 'en_cours';
    }

    // Mettre à jour seulement si l'état change
    if ($this->etat !== $newEtat) {
        $this->update(['etat' => $newEtat]);

        // Notification admins uniquement si projet devient en_retard
        if ($newEtat === 'en_retard') {
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'message' => "Le projet '{$this->titre}' est en retard.",
                    'type' => 'project_retard',
                ]);
            }
        }
    }
}


}

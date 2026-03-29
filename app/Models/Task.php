<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
  use Carbon\Carbon;
class Task extends Model
{
  protected $fillable = [
        'project_id','assigned_to','titre','description',
        'date_debut','date_fin','statut','section','priorite'
    ];

    public function projet()
{
    return $this->belongsTo(Project::class, 'project_id');
}


    public function assigneA()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    protected $appends = ['assignee'];

    public function getAssigneeAttribute()
    {
        return $this->assigneA;
    }



 public function isEnRetard()
    {
        return $this->date_fin
            && Carbon::now()->gt(Carbon::parse($this->date_fin))
            && $this->statut !== 'terminee'
            && $this->statut !== 'en_retard';
    }

    

public function checkAndUpdateRetard()
{
    // Ne pas mettre en retard si déjà terminée
    if ($this->statut === 'terminee') {
        return;
    }

    // Vérifie si la tâche est en retard
    if (! $this->isEnRetard()) {
        return;
    }

    // Met à jour le statut en retard
    $this->update(['statut' => 'en_retard']);

    // Notifie l'utilisateur assigné
    if ($this->assigned_to) {
        Notification::create([
            'user_id' => $this->assigned_to,
            'message' => "La tâche '{$this->titre}' est en retard (échéance dépassée).",
            'type' => 'task_retard',
        ]);
    }

    // Met à jour l'état du projet
    $this->projet?->updateEtat();
}









    
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

//  AJOUTER CECI sinon ton IDE souligne en rouge
use App\Models\Project;
use App\Models\Member;
use App\Models\Task;
use App\Models\Notification;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    //  Vérifier si admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    //  Projets créés par un admin
    public function projetsCrees()
    {
        return $this->hasMany(Project::class, 'created_by');
    }

    //  Lien avec la table members
    public function memberships()
    {
        return $this->hasMany(Member::class, 'user_id');
    }

    //  PROJETS dont l’utilisateur est membre
    public function projets()
    {
        return $this->belongsToMany(Project::class, 'members', 'user_id', 'project_id')
                    ->withPivot('type')
                    ->withTimestamps();
    }

    //  Tâches assignées
    public function tachesAssignees()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    //  Notifications custom
    public function notificationsCustom()
    {
        return $this->hasMany(Notification::class, 'user_id');
    }
}

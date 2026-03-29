<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    

    protected $fillable = ['user_id','message','type','read_at'];

    public function utilisateur()
    {
        return $this->belongsTo(User::class);
    }


}

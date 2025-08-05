<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'number',
        'added_at',
        'equipment',
        'fault_type',
        'problem_description',
        'client',
        'status',
        'responsible_user_id'
    ];
    
    public function responsible()
    {
        return $this->belongsTo(User::class, 'responsible_user_id');
    }
    
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}

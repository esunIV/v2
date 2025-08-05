<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    

    protected $fillable = [
        'request_number',
        'date',
        'equipment',
        'malfunction_type',
        'description',
        'client',
        'status',
        'assigned_to',
    ];

    public function responsible()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Connection extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'connected_user_id',
        'status', // pending, accepted, rejected
    ];

    // Request sender
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Request receiver
    public function connectedUser()
    {
        return $this->belongsTo(User::class, 'connected_user_id');
    }

    /**
     * Scope to get only accepted connections
     */
    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }
}

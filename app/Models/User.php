<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // 🔹 User er nijer post
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // 🔹 Accepted friend connections
    public function friends()
    {
        return $this->belongsToMany(
            User::class,
            'connections',       // pivot table
            'user_id',           // local key
            'connected_user_id'  // related key
        )
        ->withPivot('status')
        ->wherePivot('status', 'accepted');
    }

    // 🔹 Friends er post gulo
    public function friendsPosts()
    {
        return Post::whereIn('user_id', $this->friends()->pluck('connected_user_id'))->get();
    }

    // 🔹 Optional: combined feed (nijer + friends' posts)
    public function feed()
    {
        $myPosts = $this->posts()->get();
        $friendsPosts = $this->friendsPosts();

        return $myPosts->merge($friendsPosts)->sortByDesc('created_at');
    }
}

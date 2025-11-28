<?php

// app/Http/Controllers/PostController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;

class PostController extends Controller
{
    // Create a post
public function store(Request $request)
{
    $request->validate([
        'content' => 'required|string',
    ]);

    $content = $request->validate([
    'content' => 'required|string',
]);

$post = Post::create([
    'user_id' => $request->user()->id,
    'content' => $content['content'], // validated data
]);


    return response()->json($post, 201);
}

// Feed: self + accepted friends
public function feed($userId)
    {
        // Find the user
        $user = User::findOrFail($userId);

        // User's own posts
        $myPosts = $user->posts;

        // Friends' posts
        $friendsPosts = $user->friendsPosts();

        // Merge and sort by latest
        $feed = $myPosts->merge($friendsPosts)->sortByDesc('created_at')->values();

        // Return as JSON
        return response()->json($feed);
    }






    
}

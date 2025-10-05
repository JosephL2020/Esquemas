<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user','tags'])->latest()->get();
        return view('posts', compact('posts'));
    }
}

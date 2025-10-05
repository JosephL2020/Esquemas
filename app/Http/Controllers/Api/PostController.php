<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{
    public function index(): JsonResponse
    {
        $posts = Post::with(['user','tags'])->latest()->get();
        return response()->json([
            'success' => true,
            'data' => $posts
        ]);
    }
}

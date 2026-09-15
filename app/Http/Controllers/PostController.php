<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Post/Index', [
            'posts' => Post::published()->latest()->with('user')->paginate(10)->withQueryString(),
        ]);
    }

    public function show(Post $post): Response
    {
        abort_unless($post->is_published && $post->published_at && $post->published_at->lte(now()), 404);

        return Inertia::render('Post/Show', [
            'post' => $post->load('user'),
        ]);
    }
}
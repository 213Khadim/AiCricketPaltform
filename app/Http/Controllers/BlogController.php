<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Inertia\Inertia;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Post::with('category')
            ->where('status', 'published')
            ->latest()
            ->paginate(12);

        $categories = Category::all();

        $trending = Post::where('status', 'published')
            ->orderByDesc('views')
            ->take(5)
            ->get(['id', 'title', 'slug', 'views']);

        return Inertia::render('Blog/Index', [
            'posts'      => $posts,
            'categories' => $categories,
            'trending'   => $trending,
        ]);
    }

    public function show(string $slug)
    {
        $post = Post::with('category')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $post->incrementViews();

        $related = Post::with('category')
            ->where('status', 'published')
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->take(3)
            ->get();

        return Inertia::render('Blog/Show', [
            'post'    => $post,
            'related' => $related,
        ]);
    }
}

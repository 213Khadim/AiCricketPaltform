<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Post::with('category')
            ->where('status', 'published')
            ->where('is_featured', true)
            ->latest()
            ->first();

        $latestPosts = Post::with('category')
            ->where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        $categories = Category::withCount(['posts' => fn($q) => $q->where('status', 'published')])->get();

        return Inertia::render('Home', [
            'featuredPost' => $featured,
            'latestPosts'  => $latestPosts,
            'categories'   => $categories,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Inertia\Inertia;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('category')
            ->latest()
            ->paginate(15);

        $categories = Category::all();

        return Inertia::render('Admin/Posts/Index', [
            'posts'      => $posts,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'category_id'      => 'nullable|exists:categories,id',
            'excerpt'          => 'required|string',
            'body'             => 'nullable|string',
            'emoji'            => 'nullable|string|max:10',
            'status'           => 'required|in:published,draft',
            'is_featured'      => 'boolean',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:300',
        ]);

        $data['slug']     = Str::slug($data['title']);
        $data['admin_id'] = Auth::guard('admin')->id();
        $data['read_time'] = ceil(str_word_count($data['body'] ?? $data['excerpt']) / 200) . ' min';

        Post::create($data);

        return back()->with('success', 'Post created successfully!');
    }

    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'category_id'      => 'nullable|exists:categories,id',
            'excerpt'          => 'required|string',
            'body'             => 'nullable|string',
            'emoji'            => 'nullable|string|max:10',
            'status'           => 'required|in:published,draft',
            'is_featured'      => 'boolean',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:300',
        ]);

        $post->update($data);

        return back()->with('success', 'Post updated!');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return back()->with('success', 'Post deleted.');
    }
}

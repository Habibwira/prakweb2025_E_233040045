<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Tampilkan semua post
    public function index()
    {
        $posts = Post::with('category')->get();
        return view('posts.index', compact('posts'));
    }

    // Form create
    public function create()
    {
        $categories = Category::all();
        return view('posts.create', compact('categories'));
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required',
            'body'        => 'required',
            'category_id' => 'required'
        ]);

        Post::create([
            'title'       => $request->title,
            'body'        => $request->body,
            'category_id' => $request->category_id,
            'user_id'     => 1
        ]);

        return redirect()->route('posts.index');
    }

    // Form edit
    public function edit(Post $post)
    {
        $categories = Category::all();
        return view('posts.edit', compact('post', 'categories'));
    }

    // Update data post
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title'       => 'required',
            'body'        => 'required',
            'category_id' => 'required'
        ]);

        $post->update([
            'title'       => $request->title,
            'body'        => $request->body,
            'category_id' => $request->category_id
        ]);

        return redirect()->route('posts.index');
    }

    // Hapus post
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index');
    }
}

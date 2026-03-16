<?php

namespace App\Http\Controllers;

use App\Http\Requests\Post\StoreRequest;
use App\Http\Requests\Post\UpdateRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PostController extends Controller {
    public function index(Request $request) {
        dd($request);
//        $posts = Post::paginate(8);
//        return view('index', compact('posts'));
    }

    public function create() {
        $categories = Category::all();
        $tags = Tag::all();
        return view('create', compact('categories', 'tags'));
    }

    public function store(StoreRequest $request) {
        $data = $request->validated();
        $tags = $data['tags_id'] ?? [];
        unset($data['tags_id']);

        $post = Post::create($data);

        $post->tags()->attach($tags);

        return redirect()->route('posts.index');
    }

    public function show(Post $post) {
        return view('show', compact('post'));
    }

    public function edit(Post $post) {
        $categories = Category::all();
        $tags = Tag::all();
        return view('edit', compact('post'), compact('categories', 'tags'));
    }

    public function update(UpdateRequest $request, Post $post) {
        $data = $request->validated();
        $tags = $data['tags_id'] ?? [];
        unset($data['tags_id']);

        $post->update($data);

        $post->tags()->sync($tags);

        return redirect()->route('posts.show', $post);
    }

    public function destroy(Post $post) {
        $post->delete();
        return redirect()->route('posts.index');
    }

}


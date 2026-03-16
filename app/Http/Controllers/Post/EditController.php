<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class EditController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, Post $post) {

        dd($this->authorize('update', $post));

        dd(request()->user());

//        if (request()->user()) {
//            abort(403);
//        }

        $categories = Category::all();
        $tags = Tag::all();
        return view('edit', compact('post'), compact('categories', 'tags'));
    }
}

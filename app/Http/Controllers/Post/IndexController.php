<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request) {
        $posts = Post::IsPublished()->paginate(8, $columns = ['id', 'title']);
        return view('index', compact('posts'));
//        dump($posts);
//        dump($request->all());

    }
}

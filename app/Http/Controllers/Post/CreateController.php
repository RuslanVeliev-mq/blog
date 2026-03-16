<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class CreateController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke() {
        $categories = Category::all();
        $tags = Tag::all();
        return view('create', compact('categories', 'tags'));
    }
}

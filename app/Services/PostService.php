<?php

namespace App\Services;

use App\Models\Post;

class PostService {
    public function store(array $data) {
        $tags = $data['tags_id'] ?? [];
        unset($data['tags_id']);

        $post['user_id'] = auth()->id();

        $post = Post::create($data);

        $post->tags()->attach($tags);
    }

    public function update(array $data, Post $post) {
        $tags = $data['tags_id'] ?? [];
        unset($data['tags_id']);

        $post->update($data);

        $post->tags()->sync($tags);
    }
}

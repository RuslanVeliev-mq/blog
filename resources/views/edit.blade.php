<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<form action="{{ route('posts.update', $post->id) }}" method="post">
    @method('PATCH')
    @csrf
    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control" id="title" name="title" value="{{ $post->title }}">
    </div>
    <div class="mb-3">
        <label for="content" class="form-label">Content</label>
        <input type="text" class="form-control" id="content" name="content" value="{{ $post->content }}">
    </div>
    <div class="mb-3">
        <label for="likes" class="form-label">Likes</label>
        <input type="number" class="form-control" id="likes" name="likes" value="{{ $post->likes }}">
    </div>
    <div class="mb-3">
        <label for="published" class="form-label">Published</label>
        <input type="hidden" class="form-control" id="published" name="is_published" value="0">
        <input type="checkbox" class="form-control" id="published" name="is_published"
               {{ $post->is_published == 1 ? 'checked' : '' }}
               value="1">
    </div>
    <div class="mb-3">
        <label for="category_id">Category</label>
        <select class="form-select" id="category_id" name="category_id">
            <option>Select...</option>
            @foreach($categories as $category)
                <option {{ 'p'.$post->category_id }} {{ 'c'.$category->id }}
                        {{ $category->id == $post->category_id ? 'selected' : '' }}
                        value="{{ $category->id }}">{{ $category->title }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="tag_id">Tags</label>
        <select class="form-select" id="tag_id" multiple size="3" name="tags_id[]">
            @foreach($tags as $tag)
                <option
                    @foreach($post->tags as $postTag)
                        {{ $postTag->id == $tag->id ? 'selected' : ''}}
                    @endforeach
                    value="{{ $tag->id }}">{{ $tag->title }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
</form>
</body>
</html>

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
    <h1>{{ $post->id.'. '.$post->title }}</h1>
    <br>
    <p>{{ $post->content }}</p>
    <p>Likes: {{ $post->likes }}</p>
    @can('update', $post)
        <form action="{{ route('posts.edit', $post->id) }}" method="get">
            @csrf
            <button type="submit">upd</button>
        </form>
        <form action="{{ route('posts.destroy', $post->id) }}" method="post">
            @method('DELETE')
            @csrf
            <button type="submit">del</button>
        </form>
    @endcan
    <a href="{{ route('posts.index') }}">back</a>
</body>
</html>

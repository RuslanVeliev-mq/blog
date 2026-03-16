<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
{{--{{ dd($posts) }}--}}
    <div class="container-fluid">
        <div class="row text-start">
            @foreach($posts as $post)
                <div class="col-3 mb-4">
                    <a href="{{ route('posts.show', $post->id) }}">
                        {{ $post->id.'. '.$post->title  }}
                    </a>
                    <form action="{{ route('posts.destroy', $post->id) }}" method="post">
                        @method('DELETE')
                        @csrf
                        <button type="submit">delete</button>
                    </form>
                </div>
            @endforeach
        </div>
        <div>
            {{ $posts->currentPage() }}
            {{ $posts->lastPage() }}
        </div>
    </div>
</body>
</html>

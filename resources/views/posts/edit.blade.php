<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Formulario para editar un post</title>
</head>
<body>
    <h1>Formulario para editar un post</h1>

    @if ($errors->any())

        <div>
            <h2>Errores:</h2>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>
                        {{$error}}
                    </li>
                @endforeach
            </ul>
        </div>
    
    @endif

    <form action="{{route('posts.update', $post)}}" method="post">
        @csrf
        @method('PUT')
        <label for="title">Titulo</label>
        <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}">

        <label for="slug">Slug</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $post->slug) }}">

        <label for="content">Contenido</label>
        <textarea name="content" id="content">{{ old('content', $post->content) }}</textarea>

        <label for="category">Categoria</label>
        <input type="text" name="category" id="category" value="{{ old('category', $post->category) }}">

        <button type="submit">Editar post</button>
    </form>
</body>
</html>
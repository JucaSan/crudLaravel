<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Show Post</title>
</head>
<body>
    <a href="{{route('posts.index')}}">Volver a la lista de posts</a>
    <h1>Titulo: {{ $post->title }}</h1>

    <p>Contenido: {{ $post->content }}</p>

    <p><b>Categoria:</b> {{ $post->category }}</p>

    <p>Fecha de publicación: {{ $post->published_at }}</p>

    <a href="{{route('posts.edit', $post)}}">Editar post</a>
    
    <form action="{{route('posts.destroy', $post)}}" method="POST">
        @csrf
        @method('DELETE')

        <button type="submit">
            Eliminar Posts
        </button>
    </form>

</body>
</html>
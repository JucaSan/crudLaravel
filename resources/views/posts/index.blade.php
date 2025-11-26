<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Inicio Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

    


    @if(session('success'))
        <p style="color:green;">Bienvenido usuario {{ auth()->user()->name }}</p>
    @endif
    
    <h1 class="text-2xl">Listado de Posts</h1>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>

    

    <ul>
        @foreach ($posts as $post)
            <li>
                <a href="{{route('posts.show', $post)}}">
                    {{$post->title}}    
                </a>
            </li>    
        @endforeach
    </ul>

    <a href={{route('posts.create')}}>Crear nuevo post</a>

    @if(session('success'))
        <p>{{session('success')}}</p>
    @endif

    {{$posts->links()}}
</body>
</html>
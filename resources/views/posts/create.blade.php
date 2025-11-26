<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Crear nuevo Post</title>
</head>
<body>
    <h1>Crea un nuevo Post</h1>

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

    @if(session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif

    <form action="{{route('posts.store')}}" method="POST">
        @csrf
        <label for="title">Titulo</label>
        <input type="text" id="title" name="title" value="{{old('title')}}">
        {{-- @error('title')
            <p>{{$message}}</p>
        @enderror --}}
        <br>
        <label for="slug">Slug</label>
        <input type="text" id="slug" name="slug" value="{{old('slug')}}">
        <br>
        <label for="content">Contenido</label>
        <textarea id="content" cols="30" rows="10" name="content" value="{{old('content')}}"></textarea>
        <br>
        <label for="category">Categoría</label>
        <input type="text" id="category" name="category" value="{{old('category')}}">
        <br>
        <button type="submit">Crear Post</button>
    </form>
</body>
</html>
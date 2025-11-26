<!DOCTYPE html>
<html>
<head>
    <title>Iniciar Sesión</title>
</head>
<body>

<h1>Login</h1>

<form action="{{ route('login.post') }}" method="POST">
    @csrf
    <label>Email:</label>
    <input type="email" name="email" required><br><br>

    <label>Password:</label>
    <input type="password" name="password" required><br><br>

    <button type="submit">Entrar</button>
</form>

@if(session('error'))
    <p style="color:red;">{{ session('error') }}</p>
@endif

</body>
</html>

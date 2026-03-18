<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Main</title>
</head>
<body>
    <h1>Página Principal</h1>

    <nav>
        <ul>
            <li><a href="{{ url('/books') }}">Books</a></li>
            <li><a href="{{ url('/authors') }}">Authors</a></li>
            <li><a href="{{ url('/publishers') }}">Publishers</a></li>
        </ul>
    </nav>

    <br>
    <label for="main_input">Texto:</label>
    <input type="text" id="main_input" name="main_input" placeholder="Escribe aquí...">
</body>
</html>
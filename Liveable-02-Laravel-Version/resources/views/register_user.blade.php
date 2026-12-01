<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="/register_user" method="post">
        @csrf
        <label for="name">Nome:</label>
        <input type="text" id="name" name="name">
        <label for="last_name">Sobrenome:</label>
        <input type="text" id="last_name" name="last_name">
        <label for="email">E-mail:</label>
        <input type="text" id="email" name="email">
        <label for="password">Senha:</label>
        <input type="text" id="password" name="password">
        <button type="submit">Cadastrar</button>
    </form>
    <a href="auth/google"><button>Google</button></a>
</body>

</html>
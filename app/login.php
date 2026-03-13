<?php
require 'config.php';

if ($method === "POST") {
    $email = trim($dado['email'] ?? '');
    $password = trim($dado['password'] ?? '');

    if (empty($email) || empty($password)) {
        $response = "<h1>HTTP 400</h1> | Error: Bad Request <hr> Campos inválidos";
        header('Location: response.php', $response);
        exit();
    }
    $stmt = $pdo->prepare("SELECT * from users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    $verif = password_verify($password, $user['password']);

    if ($user && $verif === true) {
        $response = "<h1>HTTP 200</h1> | Success: Logged Succesfully <hr> Login bem sucedido";
        header('Location: index.php', $response);
        exit();
    } else {
        $response = "<h1> HTTP 401</h1> | Unauthorized <hr> E-mail ou senha invalidos";
        header('Location: response.php', $response);
        exit();
    }
}

?>
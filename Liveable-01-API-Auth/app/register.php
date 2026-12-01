<?php
// pagina de cadastro -> se caracteriza como usuário.
require 'config.php';
if ($method === "POST") {
    $name = trim($dado['name'] ?? ''); // trim() retira os espaços desnecessarios do campo
    $email = trim($dado['email'] ?? '');
    $password = trim($dado['password'] ?? '');
    $confirmPassword = trim($dado['confirmPassword'] ?? '');
    $userType = "user";

    if (
    empty($name)  ||
    empty($email) ||
    empty($password) ||
    empty($confirmPassword) ||
    empty($userType)
    ) {
        $response = "<h1>HTTP 400</h1> | Error: Bad Request <hr> Campos inválidos";
        header('Location: response.php', $response);
        exit();
    }
    $passHash = password_hash($senha, PASSWORD_DEFAULT); // criptografando a senha
    $stmt = $pdo->prepare("SELECT * from users WHERE email=?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) { // se fetch = true, existe um email
        $response = "<h1>HTTP 409</h1> | Error: Conflict <hr> E-mail já cadastrado";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, userType) VALUES (:name, :email, :password, :userType)");
        if ($stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $passHash,
            'userType' => $userType,
        ])) {
            $response = "<h1>HTTP 200</h1> | Success: Created <hr> Usuário criado com sucesso!";
            header('Location: login.php', $response);
        }
    } 
}

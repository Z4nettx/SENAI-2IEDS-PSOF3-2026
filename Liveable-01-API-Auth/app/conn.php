<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "loveable";

$pdo = new PDO("mysql:host=$servername; dbname=$dbname;charset=UTF8", $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
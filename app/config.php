<?php
session_start();
include 'conn.php';

$method = $_SERVER['REQUEST_METHOD'];
$dado = $_POST;

// caminhos
$assets = "../assets/";
$resources_bs = "../resources/css/bootstrap.min.css";
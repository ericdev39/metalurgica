<?php

$host = "localhost";
$usuario = "root";
$pasword = "";
$baseDeDatos = "metalbrix";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$baseDeDatos;charset=utf8", $usuario, $pasword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
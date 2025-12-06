<?php

$host = "";
$usuario = "root";
$pasword = "";
$baseDeDatos = "metalbrix";

$conexion = new mysqli($host, $usuario, $pasword, $baseDeDatos);

if ($conexion->connect_error) {
    die("error de conexion: " . $conexion->connect_error);
}
?>
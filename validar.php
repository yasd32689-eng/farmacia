<?php
include "conexion.php";

$usuario = $_POST['usuario'];
$password = $_POST['password'];

if ($usuario == "admin" && $password == "1234") {
    $_SESSION['usuario'] = $usuario;
    header("Location: index.html");
} else {
    echo "Usuario o contraseña incorrectos";
}
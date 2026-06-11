<?php
require_once 'Usuario.php';

$usuario = new Usuario;
$usuario->nombre = "Lucas Farias";
$usuario->dni = "46218496";
$usuario->edad = 21;
$usuario->password = "123456";
$usuario->crear();

$usuario = Usuario::obtenerPorId(1);
$usuario->crear();

// var_dump($usuario);
?>
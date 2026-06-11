<?php

include_once 'Persona.php';

$persona = new Persona;
$persona->nombre = "Lucas";
$persona->setearEdad = (32);
$persona2 = new Persona;
$persona2 ->nombre = "Samu";
$persona2->setearEdad = (20);
var_dump($persona);
var_dump($persona2);


?>
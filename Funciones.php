<?php

// function bienvenida ($usuario = 'Invitado'){
//     echo "Bienvenido $usuario";
// }
// bienvenida();
// $saludo = bienvenida();
// echo $saludo;

// declare(strict_types=1);
// function bienvenida (string $usuario = 'Invitado'):string{
//     return "Bienvenido $usuario";
// }
// echo bienvenida('Nico');

// function mult ($num1, $num2){
//     return $num1*$num2;
// }
// echo mult (2,5);

// function pot($base, $exp){
//     return $base**$exp;
// }
// echo pot (2,3);

// $base = rand(0, 10);
// $exp = rand(0, 10);
// $resul = 1;

// for ($i=0; $i < $exp ; $i++) { 
//     $resul *= $base;
//     //$resul = $resul * $base
// }
// echo "$base elevado a la $exp es $resul";

// declare(strict_types=1);
// function sumar (int ...$numeros):int{
//     return array_sum($numeros);
// }
// echo sumar(1,2,3,4,5);

// declare(strict_types=1);
// function sumar (...$numeros){
//     $resulado = 0;
//     foreach ($numeros as $numero) {
//         $resulado += $numero;
//         };
//     return $resulado;
// }
// echo sumar(1,2,3,4,5);


// $varlocal = "Hola<br>";
// function miFuncion(){
//     $varlocal = "Hola desde funcion <br>";
//     echo $varlocal;
// }
// miFuncion();
// echo $varlocal;

// $varglobal = "Hola<br>";
// echo $varglobal;
// function miFuncion2(){
//     //$GLOBALS ['varglobal'] = "Hola desde funcion <br>";
//     global $varglobal;
//     $varglobal = "Hola desde funcion";
// }
// miFuncion2();
// echo $varglobal;

function test ()
{
    static $a = 0;
    echo $a++;
}
test();
test();
test();

?>
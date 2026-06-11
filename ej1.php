<?php

//Según notas, decir si aprobó, regularizo o está promovido.
// Si la nota es menor que 6, esta libre, si es mayor o igual a 6 y menor que 8, esta regular, y si es mayor o igual a 8 esta promovido

$nota = rand(1,10);
echo "tu nota es: $nota ";

if ($nota <6){
    echo "esta libre";
    } elseif ($nota >=6 && $nota<8){
        echo "esta regular";
        } else {
            echo "esta promovido";
        }

$resultado = ($nota <6) ? "esta libre <br>":
(($nota >=6 && $nota <8) ? "esta regular <br>" : "esta promovido <br>");
echo $resultado;
?>
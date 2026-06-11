<?php

//Mostras una lista del 0 al 50

for ($i=0; $i <= 50 ; $i++) { 
    // echo "$i <br>";

    //Si el número que se escribe es multiplo de 3, escribir por pantalla "fizz"
    // if ($i % 3 == 0) {
    //     echo "fizz <br>";
    // } else { 
    //     // echo $i . "<br>";
    // }

    //Si el número que se escribe es multiplo de 5, reemplazar por "buzz" y si es multiplo tanto de 3 como de 5 reemplazar por "fizz buzz"
    if ($i % 3 == 0 && $i % 5 == 0) {
        echo "fizz buzz <br>";
    } elseif ($i % 3 == 0) {
        echo "fizz <br>";
    } elseif ($i % 5 == 0) {
        echo "buzz <br>";
    } else {
        echo $i . "<br>";
    }
    
}



?>
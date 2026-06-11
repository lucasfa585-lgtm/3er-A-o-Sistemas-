<?php

$numeritos = [];
//$numeritos = array();

for ($i=1; $i <= 50 ; $i++) { 
    $numeritos[] = rand(1,50);
    // array_push($numerito,rand(1,50));
}

// foreach ($numeritos as $numerito) {
    // echo $numerito; 
//     if ($numerito == 5){
//         echo "Se encontro el número 5";
//     }
// }

foreach ($numeritos as $key => $numerito) {
    if ($numerito == 5){
        echo "Se encontro el número 5 en la posición $key";
    }
}
//El $key es la posición aleatoria dentro del array
var_dump($numeritos);
?>
<?php

$M = [];
for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        $M[$i][$j] = (int) readline("Entrer la valeur du tableau [".$i."][".$j."] : ");
    }
}

$val = (int) readline ("Veillez saisir la valeur à rechercher : ");
$trouve = false;


for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        if ( $M[$i][$j] == $val ) {
            echo "La valeur est trouve à la position : [".$i."][".$j."] "."\n";
            $trouve = true ;
        }
    }
}

if (!$trouve) {
echo"La valeur est introuvable. ";
}



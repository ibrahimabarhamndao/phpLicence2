<?php
$A =  [[2,5,3],
       [4,1,6],
       [7,8,2]]; 

echo"\n";

$somme = 0;
$moyenne = 0;

for ($i=0; $i < 3 ; $i++) { 
    for ($j=0; $j < 3 ; $j++) { 
        $somme += $A[$i][$j];
    }
}

$moyenne = $somme / 9;
echo "\n--- Les Résultats ---\n";
echo "La somme de tous les elements est de: ".$somme."\n";
echo "La moyenne de tous les elements est de: ".$moyenne."\n";

echo"\n";



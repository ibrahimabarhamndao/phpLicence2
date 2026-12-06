<?php

$M = [
    [2, 4, 6],
    [1, 5, 8],
    [7, 3, 9]
];

$sommePrincipale = 0;
$sommeSecondaire = 0;

// 1. et 2. Diagonale principale
echo "Elements de la diagonale principale : ";
for ($i = 0; $i < 3; $i++) {
    echo $M[$i][$i] . " ";
    $sommePrincipale = $sommePrincipale + $M[$i][$i];
}
echo "\n";
echo "Somme de la diagonale principale : " . $sommePrincipale . "\n";

// 3. et 4. Diagonale secondaire
echo "Elements de la diagonale secondaire : ";
for ($i = 0; $i < 3; $i++) {
    echo $M[$i][2 - $i] . " ";
    $sommeSecondaire = $sommeSecondaire + $M[$i][2 - $i];
}
echo "\n";
echo "Somme de la diagonale secondaire : " . $sommeSecondaire . "\n";
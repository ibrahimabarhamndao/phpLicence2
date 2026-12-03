<?php

$M = [];
$L = [[0, 0, 0]]; 
$C = [[0], [0], [0]]; 

echo "--- Saisie de la matrice 3x3 ---\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $M[$i][$j] = (int) readline("M[$i][$j] : ");
    }
}

echo "\n--- Ma matrice ---\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo $M[$i][$j] . "\t";
        
        $L[0][$i] += $M[$i][$j];
        $C[$j][0] += $M[$i][$j];
    }
    echo "\n";
}

echo "\n--- Tableau L (1x3 : Sommes des lignes) ---\n";
for ($j = 0; $j < 3; $j++) {
    echo "L[0][$j] = " . $L[0][$j] . "\t";
}
echo "\n";

echo "\n--- Tableau C (3x1 : Sommes des colonnes) ---\n";
for ($i = 0; $i < 3; $i++) {
    echo "C[$i][0] = " . $C[$i][0] . "\n";
}

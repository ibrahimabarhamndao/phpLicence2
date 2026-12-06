<?php

// 1. Déclaration des matrices A et B (2x2)
$A = [
    [1, 2],
    [3, 4]
];

$B = [
    [5, 6],
    [7, 8]
];

// 2., 3. et 4. Création de C et multiplication matricielle avec trois boucles imbriquées
$C = [];
for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        $C[$i][$j] = 0;
        for ($k = 0; $k < 2; $k++) {
            $C[$i][$j] = $C[$i][$j] + ($A[$i][$k] * $B[$k][$j]);
        }
    }
}

// 5. Affichage de la matrice résultat C
echo "Matrice C (A * B) :\n";
for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        echo $C[$i][$j] . " ";
    }
    echo "\n";
}
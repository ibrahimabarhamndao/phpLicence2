<?php

// 1. Déclaration de la matrice A (2 lignes x 3 colonnes)
$A = [
    [1, 2, 3],
    [4, 5, 6]
];

// 2. Création de la transposée B (3 lignes x 2 colonnes)
$B = [];
for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $B[$j][$i] = $A[$i][$j];
    }
}

// 3. Affichage de la matrice B
echo "Matrice B :\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 2; $j++) {
        echo $B[$i][$j] . " ";
    }
    echo "\n";
}

// 4. Affichage des dimensions de B
echo "Dimensions de B : 3 lignes et 2 colonnes\n";
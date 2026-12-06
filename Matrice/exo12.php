<?php

// 1. Déclaration de la matrice A (2x2)
$A = [
    [2, 4],
    [3, 5]
];

// 2. Demander à l'utilisateur de saisir un nombre K
echo "Entrez le nombre K : ";
$K = (int) trim(fgets(STDIN));

// 3. et 4. Multiplier chaque élément de A par K et stocker dans B
$B = [];
for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        $B[$i][$j] = $A[$i][$j] * $K;
    }
}

// 5. Affichage de la matrice B
echo "Matrice B (A * " . $K . ") :\n";
for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        echo $B[$i][$j] . " ";
    }
    echo "\n";
}
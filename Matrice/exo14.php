<?php

// 1. Déclaration de la matrice (3x3)
$M = [
    [1, 2, 3],
    [2, 4, 5],
    [3, 5, 6]
];

// 2. Vérification de la symétrie
$estSymetrique = true;
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        if ($M[$i][$j] !== $M[$j][$i]) {
            $estSymetrique = false;
        }
    }
}

// 3. Affichage du résultat
if ($estSymetrique) {
    echo "La matrice est symetrique.\n";
} else {
    echo "La matrice n'est pas symetrique.\n";
}

// 4. Test avec une matrice non symétrique
$M2 = [
    [1, 2, 3],
    [9, 4, 5],
    [3, 5, 6]
];

$estSymetrique2 = true;
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        if ($M2[$i][$j] !== $M2[$j][$i]) {
            $estSymetrique2 = false;
        }
    }
}

if ($estSymetrique2) {
    echo "Deuxieme matrice : La matrice est symetrique.\n";
} else {
    echo "Deuxieme matrice : La matrice n'est pas symetrique.\n";
}
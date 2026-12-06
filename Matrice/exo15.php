<?php

// Matrice initiale 3x3
$M = [
    [9, 2, 7],
    [4, 1, 8],
    [6, 3, 5]
];

// 1. Extraction dans un tableau à une dimension
$tab = [];
$idx = 0;
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $tab[$idx] = $M[$i][$j];
        $idx = $idx + 1;
    }
}

// 2. et 3. Tri par ordre croissant avec le tri à bulles (sans sort())
$n = 9;
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - 1 - $i; $j++) {
        if ($tab[$j] > $tab[$j + 1]) {
            $temp = $tab[$j];
            $tab[$j] = $tab[$j + 1];
            $tab[$j + 1] = $temp;
        }
    }
}

// 4. Reconstruction d'une matrice de mêmes dimensions (3x3)
$MTriee = [];
$idx = 0;
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $MTriee[$i][$j] = $tab[$idx];
        $idx = $idx + 1;
    }
}

// 5. Affichage de la nouvelle matrice
echo "Nouvelle matrice triee :\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo $MTriee[$i][$j] . " ";
    }
    echo "\n";
}
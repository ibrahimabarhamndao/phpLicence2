<?php

$M = [
    [2, 4, 6, 8],
    [1, 3, 5, 7],
    [10, 20, 30, 40]
];

$sommeCol = [];
$moyCol = [];

// 1. Calcul de la somme et 4. de la moyenne de chaque colonne
for ($j = 0; $j < 4; $j++) {
    $somme = 0;
    for ($i = 0; $i < 3; $i++) {
        $somme = $somme + $M[$i][$j];
    }
    $sommeCol[$j] = $somme;
    $moyCol[$j] = $somme / 3;
}

// 2. Affichage des résultats
for ($j = 0; $j < 4; $j++) {
    echo "Colonne " . ($j + 1) . " -> Somme : " . $sommeCol[$j] . " | Moyenne : " . round($moyCol[$j], 2) . "\n";
}

// 3. Colonne ayant la plus grande somme
$maxSomme = $sommeCol[0];
$colMax = 0;

for ($j = 1; $j < 4; $j++) {
    if ($sommeCol[$j] > $maxSomme) {
        $maxSomme = $sommeCol[$j];
        $colMax = $j;
    }
}

echo "La colonne ayant la plus grande somme est la colonne " . ($colMax + 1) . " (somme = " . $maxSomme . ")\n";
<?php

$M = [
    [2, 4, 6, 8],
    [1, 3, 5, 7],
    [10, 20, 30, 40]
];

$sommeLignes = [];

// 1. Calcul et 2. Affichage de la somme de chaque ligne
for ($i = 0; $i < 3; $i++) {
    $somme = 0;
    for ($j = 0; $j < 4; $j++) {
        $somme = $somme + $M[$i][$j];
    }
    $sommeLignes[$i] = $somme;
    echo "Somme de la ligne " . ($i + 1) . " : " . $sommeLignes[$i] . "\n";
}

// 3. Ligne ayant la plus grande somme
$maxSomme = $sommeLignes[0];
$ligneMax = 0;

for ($i = 1; $i < 3; $i++) {
    if ($sommeLignes[$i] > $maxSomme) {
        $maxSomme = $sommeLignes[$i];
        $ligneMax = $i;
    }
}

echo "La ligne ayant la plus grande somme est la ligne " . ($ligneMax + 1) . " (somme = " . $maxSomme . ")\n";
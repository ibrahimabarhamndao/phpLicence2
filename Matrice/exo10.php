<?php

// 1. Remplir la matrice (4 lignes x 4 colonnes)
$M = [];
for ($i = 0; $i < 4; $i++) {
    for ($j = 0; $j < 4; $j++) {
        echo "Entrez l'element [" . ($i + 1) . "][" . ($j + 1) . "] : ";
        $M[$i][$j] = (int) trim(fgets(STDIN));
    }
}

// 2. Demander à l'utilisateur la valeur à rechercher
echo "Entrez la valeur a rechercher : ";
$valeur = (int) trim(fgets(STDIN));

// 3., 4., 5. et 6. Parcours, existence et affichage de toutes les positions
$trouve = false;

for ($i = 0; $i < 4; $i++) {
    for ($j = 0; $j < 4; $j++) {
        if ($M[$i][$j] === $valeur) {
            if ($trouve === false) {
                echo "La valeur " . $valeur . " existe dans la matrice aux positions :\n";
                $trouve = true;
            }
            echo "- Ligne " . ($i + 1) . ", Colonne " . ($j + 1) . "\n";
        }
    }
}

if ($trouve === false) {
    echo "La valeur " . $valeur . " n'existe pas dans la matrice.\n";
}
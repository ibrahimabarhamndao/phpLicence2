<?php

$M = [];
$nbPairs = 0;
$nbImpairs = 0;
$sommePairs = 0;
$sommeImpairs = 0;

for ($i = 0; $i < 4; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $M[$i][$j] = (int) readline("Entrez l'entier l'element : [$i][$j] : ");
    }
}

for ($i = 0; $i < 4; $i++) {
    for ($j = 0; $j < 3; $j++) {
        if ($M[$i][$j] % 2 == 0) {
            $nbPairs++;
            $sommePairs += $M[$i][$j];
        } else {
            $nbImpairs++;
            $sommeImpairs += $M[$i][$j];
        }
    }
}

echo "\n--- Les Résultats ---\n";
echo "\nNombre de valeurs paires : $nbPairs\n";
echo "Nombre de valeurs impaires : $nbImpairs\n";
echo "Somme des nombres pairs : $sommePairs\n";
echo "Somme des nombres impairs : $sommeImpairs\n";

?>

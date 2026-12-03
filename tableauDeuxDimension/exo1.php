<?php
$M = [];
$nbPos = 0;
$nbNeg = 0;
$nbPair = 0;


for ($i = 0; $i < 5; $i++) {
    for ($j = 0; $j < 4; $j++) {
        $M[$i][$j] = (int) readline("Entrez l'élément M[" . $i . "][" . $j. "] : ");
    }
}

for ($i = 0; $i < 5; $i++) {
    for ($j = 0; $j < 4; $j++) {
        if ($M[$i][$j] > 0) {
            $nbPos++;
        }elseif ($M[$i][$j]< 0 ) {
            $nbNeg++;

        }
        if ($M[$i][$j] % 2 == 0) {
            $nbPair++;
        }
    }
}

echo "Nombre de valeurs positives : " . $nbPos . "\n";
echo "Nombre de valeurs négatives : " . $nbNeg . "\n";
echo "Nombre de valeurs paires : " . $nbPair . "\n";


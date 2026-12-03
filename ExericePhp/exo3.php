<?php

$n = (int) readline("Combien de nombres (N) ? ");

$sommePairs = 0;
$nbParfaits = 0;
$sommePremiers = 0;
$nbPremiers = 0;

for ($i = 1; $i <= $n; $i++) {
    $x = (int) readline("Nombre $i : ");

    // 1. Somme des pairs
    if ($x % 2 == 0) {
        $sommePairs = $sommePairs + $x;
    }

    // 2. Nombre parfait (ex: 6 = 1 + 2 + 3)
    $sommeDiv = 0;
    for ($d = 1; $d < $x; $d++) {
        if ($x % $d == 0) {
            $sommeDiv = $sommeDiv + $d;
        }
    }
    if ($x > 0 && $sommeDiv == $x) {
        $nbParfaits++;
    }

    // 3. Nombre premier (divisible seulement par 1 et lui-même)
    $diviseurs = 0;
    for ($d = 1; $d <= $x; $d++) {
        if ($x % $d == 0) {
            $diviseurs++;
        }
    }
    if ($diviseurs == 2) {
        $sommePremiers = $sommePremiers + $x;
        $nbPremiers++;
    }
}

$pnp = ($nbParfaits * 100) / $n;

echo "\nSomme des nombres pairs : $sommePairs\n";
echo "Pourcentage des nombres parfaits (PNP) : $pnp%\n";

if ($nbPremiers > 0) {
    $moyPremiers = $sommePremiers / $nbPremiers;
    echo "Moyenne des nombres premiers : $moyPremiers\n";
} else {
    echo "Moyenne des nombres premiers : 0 (aucun nombre premier)\n";
}
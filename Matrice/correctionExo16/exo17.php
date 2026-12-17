<?php

$ventes = [];

// Création de la matrice et saisie
for ($i = 0; $i < 4; $i++) {
    for ($j = 0; $j < 5; $j++) {
        $saisie = readline("Produit " . ($i + 1) . " - Jour " . ($j + 1) . " : ");
        $val = (int)$saisie;
        if ($val < 0) {
            $val = 0;
        }
        $ventes[$i][$j] = $val;
    }
}

// Total vendu pour chaque produit
echo "\n--- Total par produit ---\n";
for ($i = 0; $i < 4; $i++) {
    $sommeProduit = 0;
    for ($j = 0; $j < 5; $j++) {
        $sommeProduit = $sommeProduit + $ventes[$i][$j];
    }
    echo "Produit " . ($i + 1) . " : " . $sommeProduit . "\n";
}

// Total des ventes de chaque jour
echo "\n--- Total par jour ---\n";
$totalGeneral = 0;
for ($j = 0; $j < 5; $j++) {
    $sommeJour = 0;
    for ($i = 0; $i < 4; $i++) {
        $sommeJour = $sommeJour + $ventes[$i][$j];
    }
    $totalGeneral = $totalGeneral + $sommeJour;
    echo "Jour " . ($j + 1) . " : " . $sommeJour . "\n";
}

//  Produit le plus vendu
$maxProduit = -1;
$numProduitMax = 1;
for ($i = 0; $i < 4; $i++) {
    $sommeProduit = 0;
    for ($j = 0; $j < 5; $j++) {
        $sommeProduit = $sommeProduit + $ventes[$i][$j];
    }
    if ($sommeProduit > $maxProduit) {
        $maxProduit = $sommeProduit;
        $numProduitMax = $i + 1;
    }
}
echo "\nProduit le plus vendu : Produit " . $numProduitMax . " (" . $maxProduit . ")\n";

//  Jour ayant enregistré le plus de ventes
$maxJour = -1;
$numJourMax = 1;
for ($j = 0; $j < 5; $j++) {
    $sommeJour = 0;
    for ($i = 0; $i < 4; $i++) {
        $sommeJour = $sommeJour + $ventes[$i][$j];
    }
    if ($sommeJour > $maxJour) {
        $maxJour = $sommeJour;
        $numJourMax = $j + 1;
    }
}
echo "Jour avec le plus de ventes : Jour " . $numJourMax . " (" . $maxJour . ")\n";

//  Moyenne des ventes quotidiennes
$moyenne = $totalGeneral / 5;
echo "Moyenne des ventes quotidiennes : " . $moyenne . "\n";

//  Produits dont les ventes totales sont inférieures à 10 unités
echo "\n--- Produits avec moins de 10 ventes ---\n";
$aMoinsDe10 = false;
for ($i = 0; $i < 4; $i++) {
    $sommeProduit = 0;
    for ($j = 0; $j < 5; $j++) {
        $sommeProduit = $sommeProduit + $ventes[$i][$j];
    }
    if ($sommeProduit < 10) {
        echo "Produit " . ($i + 1) . " (" . $sommeProduit . ")\n";
        $aMoinsDe10 = true;
    }
}

if ($aMoinsDe10 == false) {
    echo "Aucun produit n'a moins de 10 ventes.\n";
}
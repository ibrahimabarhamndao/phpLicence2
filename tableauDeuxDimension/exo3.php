<?php
$M = [];
$L = [];
$C = [];

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $M[$i][$j] = (int) readline("Entrer le nombre  [" . $i . "][" . $j . "] :");
    }
}
echo "========LES MATRICES========\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo $M[$i][$j]. "\t" ;
        
    }
    echo "\n";
}
// Pour les lignes
$sL1 = 0;
$sL2 = 0;
$sL3 = 0;
for ($i = 0; $i < 3; $i++) {
    $sL1 = $sL1 + $M[$i][0];
    $sL2 = $sL2 + $M[$i][1];
    $sL3 = $sL3 + $M[$i][2];
}
// Pour les colones
echo "\n";
$sC1 = 0;
$sC2 = 0;
$sC3 = 0;
for ($j = 0; $j < 3; $j++) {
    $sC1 = $sC1 + $M[0][$j];
    $sC2 = $sC2 + $M[1][$j];
    $sC3 = $sC3 + $M[2][$j];
}
echo "\n";
$L[0]= $sL1;
$L[1]= $sL2;
$L[2]= $sL3;
$C[0]= $sC1;
$C[1]= $sC2;
$C[2]= $sC3;

echo("la somme L1 est : ". $sL1. "\n");
echo("la somme L2 est : ". $sL2. "\n");
echo("la somme L3 est : ". $sL3. "\n");
echo("la somme C1 est : ". $sC1. "\n");
echo("la somme C2 est : ". $sC2. "\n");
echo("la somme C3 est : ". $sC3. "\n");

echo "========Tableau des sommes des lignes========\n";
for ($i = 0; $i < 3; $i++) {
    echo $L[$i]. "\t";
}
echo "\n";

echo "========Tableau des sommes colone========\n";
for ($j = 0; $j < 3; $j++) {
    echo $C[$j]. "\t";
}
echo "\n";
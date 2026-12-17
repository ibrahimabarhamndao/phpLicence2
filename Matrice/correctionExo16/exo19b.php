<?php

$etudiants = [];
$matieres = [];
$notes = [];


$N = (int)readline("Entrer le nombre d'etudiant : ");
$M = (int)readline("Entrer le nombre de de matiere : "); 


// Noms des étudiants
for ($i = 0; $i < $N; $i++) {
    $etudiants[$i] = readline("Étudiant " . ($i + 1) . " : ");
}

//  Noms des matières
for ($j = 0; $j < $M; $j++) {
    $matieres[$j] = readline("Matière " . ($j + 1) . " : ");
}
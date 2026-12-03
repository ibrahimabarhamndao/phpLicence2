<?php
$nom = [];
$nom = ["Sylla", "Toumany", "Abdoul"];
$nom[1] = "Sidy"; 

echo "Nombre d'éléments : " . count($nom) . "\n"; 

if (in_array("Sidy", $nom)) {
    echo "Sidy est bien dans le tableau.\n";
}

array_push($nom, "Fatou", "Moussa");

$dernier = array_pop($nom); 
echo "Élément retiré : " . $dernier . "\n";

$cles = array_keys($nom);
print_r($cles); 

$valeurs = array_values($nom);
print_r($valeurs); 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice Fonctions Tableaux PHP</title>
</head>
<body>
<?php
$cours = [
    "HTML" => "20h",
    "CSS" => "25h",
    "PHP" => "30h"
];

echo "<p>Nombre de cours : " . count($cours) . "</p>";

array_push($cours, "20h"); 
$cours["SQL"] = "20h";

if (in_array("30h", $cours)) {
    echo "<p>La durée 30h existe bien dans le tableau.</p>";
} else {
    echo "<p>La durée 30h n'existe pas dans le tableau.</p>";
}

$dernierElement = array_pop($cours);
echo "<p>Élément retiré : " . htmlspecialchars($dernierElement) . "</p>";

$cles = array_keys($cours);
$valeurs = array_values($cours);

echo "<p>Clés (modules) : " . htmlspecialchars(implode(", ", $cles)) . "</p>";
echo "<p>Valeurs (durées) : " . htmlspecialchars(implode(", ", $valeurs)) . "</p>";
?>
</body>
</html>
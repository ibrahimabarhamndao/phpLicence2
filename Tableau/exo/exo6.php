<?php
$notes = [10, 12, 14];

$nombreElements = count($notes);
echo "Nombre d'éléments : " . $nombreElements . "<br>";

if (in_array(12, $notes)) {
    echo "La note 12 existe dans le tableau.";
} else {
    echo "La note 12 n'existe pas dans le tableau.";
}
?>
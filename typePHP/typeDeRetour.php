<?php
function moyenne(array $notes): float {
    return array_sum($notes) / count($notes);
}

$note = [12,5,12,13];
$resultat = moyenne($note);
echo $resultat;
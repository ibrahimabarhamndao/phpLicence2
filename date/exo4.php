<?php
date_default_timezone_set('Africa/Dakar');

$dateAujour = time(); 
$hier = strtotime("-1 day");
$demain = strtotime("+1 day");
$DansSeptjours = strtotime("+7 day");

echo "Aujourd'hui : " . date("d/m/Y", $dateAujour) . "\n";
echo "Hier : " . date("d/m/Y", $hier) . "\n";
echo "Demain : " . date("d/m/Y", $demain) . "\n";
echo "Dans 7 jours : " . date("d/m/Y", $DansSeptjours) . "\n";
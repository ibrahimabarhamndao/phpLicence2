<?php

$jours = ["Dimanche", "Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi"];
$mois = [
    1 => "janvier", 2 => "fevrier", 3 => "mars", 4 => "avril",
    5 => "mai", 6 => "juin", 7 => "juillet", 8 => "aout",
    9 => "septembre", 10 => "octobre", 11 => "novembre", 12 => "decembre"
];

$numJour = date("w");
$jour = date("d");
$numMois = date("n");
$annee = date("Y");
$heure = date("H\hi");

echo "Francais long : " . $jours[$numJour] . " " . $jour . " " . $mois[$numMois] . " " . $annee . ", " . $heure . "\n";
echo "Francais abrege : " . date("d/m/Y") . "\n";
echo "Anglais long : " . date("l, F j, Y, g:i A") . "\n";
echo "Anglais abrege : " . date("m/d/Y") . "\n";

// Jours écoulés depuis le 1er janvier
$debut = strtotime("$annee-01-01");
$maintenant = time();
$ecoules = floor(($maintenant - $debut) / 86400);

// Jours restants jusqu'au 31 décembre
$fin = strtotime("$annee-12-31");
$restants = floor(($fin - $maintenant) / 86400);

echo "Jours ecoules depuis le 1er janvier : $ecoules\n";
echo "Jours restants jusqu'a la fin de l'annee : $restants\n";
echo "Annee bissextile : " . (date("L") == 1 ? "Oui" : "Non") . "\n";
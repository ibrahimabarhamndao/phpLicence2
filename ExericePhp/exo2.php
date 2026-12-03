<?php

$j = (int) readline("Jour : ");
$m = (int) readline("Mois : ");
$a = (int) readline("Annee : ");

$bissextile = ($a % 4 == 0 && $a % 100 != 0) || ($a % 400 == 0);

if ($m == 2) {
    $nbJours = $bissextile ? 29 : 28;
} elseif ($m == 4 || $m == 6 || $m == 9 || $m == 11) {
    $nbJours = 30;
} else {
    $nbJours = 31;
}

if ($m < 1 || $m > 12 || $j < 1 || $j > $nbJours) {
    echo "Date invalide\n";
    exit;
}

echo "Date valide\n";

$js = $j + 1;
$ms = $m;
$as = $a;

if ($js > $nbJours) {
    $js = 1;
    $ms++;
    if ($ms > 12) {
        $ms = 1;
        $as++;
    }
}
echo "Date suivante : $js/$ms/$as\n";

$jp = $j - 1;
$mp = $m;
$ap = $a;

if ($jp < 1) {
    $mp--;
    if ($mp < 1) {
        $mp = 12;
        $ap--;
    }

    $bissPrec = ($ap % 4 == 0 && $ap % 100 != 0) || ($ap % 400 == 0);
    if ($mp == 2) {
        $jp = $bissPrec ? 29 : 28;
    } elseif ($mp == 4 || $mp == 6 || $mp == 9 || $mp == 11) {
        $jp = 30;
    } else {
        $jp = 31;
    }
}
echo "Date precedente : $jp/$mp/$ap\n";
<?php
$M = [];
$moyEtud = [];

// Saisie et controle des notes (5 etudiants, 3 matieres)
for ($i = 0; $i < 5; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $note = (float) readline("Entrer une note [" . $i . "][" . $j . "] : ");

        while ($note < 0 || $note > 20) {
            $note = (float) readline("ERROR : Veuillez resaisir une note [" . $i . "][" . $j . "] : ");
        }

        $M[$i][$j] = $note;
    }
}

// Affichage de toutes les notes
echo "\n--- Toutes les notes ---\n";
for ($i = 0; $i < 5; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo $M[$i][$j] . "\t";
    }
    echo "\n";
}

// Moyenne de chaque etudiant et stockage dans $moyEtud
echo "\n--- Moyenne de chaque etudiant ---\n";
for ($i = 0; $i < 5; $i++) {
    $Snote = 0;
    for ($j = 0; $j < 3; $j++) {
        $Snote += $M[$i][$j];
    }
    $metud = $Snote / 3;
    $moyEtud[$i] = $metud;
    echo "La moyenne de l'etudiant [" . $i . "] est : " . $metud . "\n";
}

// Moyenne de chaque matiere
echo "\n--- Moyenne de chaque matiere ---\n";
for ($j = 0; $j < 3; $j++) {
    $Smat = 0;
    for ($i = 0; $i < 5; $i++) {
        $Smat += $M[$i][$j];
    }
    $moymat = $Smat / 5;
    echo "La moyenne de la matiere [" . $j . "] est : " . $moymat . "\n";
}

// Meilleure note de la classe
$notemax = $M[0][0];
for ($i = 0; $i < 5; $i++) {
    for ($j = 0; $j < 3; $j++) {
        if ($notemax < $M[$i][$j]) {
            $notemax = $M[$i][$j];
        }
    }
}
echo "\nLa meilleure note est : " . $notemax . "\n";

// Meilleure moyenne
$mmax = $moyEtud[0];
$indMeilleur = 0;
for ($i = 1; $i < 5; $i++) {
    if ($moyEtud[$i] > $mmax) {
        $mmax = $moyEtud[$i];
        $indMeilleur = $i;
    }
}
echo "Meilleure moyenne : etudiant [" . $indMeilleur . "] (" . $mmax . ")\n";

// Nombre d'etudiants admis (moyenne >= 10)
$compt = 0;
for ($i = 0; $i < 5; $i++) {
    if ($moyEtud[$i] >= 10) {
        $compt++;
    }
}
echo "Nombre d'etudiants admis : " . $compt . "\n";

// Etudiants avec moyenne inferieure a 10
echo "\n--- Etudiants avec moyenne inferieure a 10 ---\n";
for ($i = 0; $i < 5; $i++) {
    if ($moyEtud[$i] < 10) {
        echo "Etudiant [" . $i . "] (moyenne : " . $moyEtud[$i] . ")\n";
    }
}
?>
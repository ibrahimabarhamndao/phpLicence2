<?php

//  Saisir un entier strictement positif (N ou M)
function saisirEntierPositif($message) {
    do {
        $valeur = trim(readline($message));
        if (!is_numeric($valeur) || intval($valeur) <= 0) {
            echo "Erreur : veuillez entrer un nombre entier supérieur à 0.\n";
            $valide = false;
        } else {
            $valide = true;
        }
    } while (!$valide);

    return intval($valeur);
}

// Saisir les noms (étudiants ou matières)
function saisirNoms($taille, $label) {
    $tab = [];
    for ($i = 0; $i < $taille; $i++) {
        do {
            $nom = trim(readline("Entrez le nom de $label " . ($i + 1) . " : "));
            if ($nom === "") {
                echo "Erreur : le nom ne peut pas être vide.\n";
            }
        } while ($nom === "");
        $tab[$i] = $nom;
    }
    return $tab;
}

//  Remplir la matrice des notes avec contrôle (0 à 20)
function saisirNotes($etudiants, $matieres, $n, $m) {
    $notes = [];
    for ($i = 0; $i < $n; $i++) {
        echo "\n--- Notes de " . $etudiants[$i] . " ---\n";
        for ($j = 0; $j < $m; $j++) {
            do {
                $note = trim(readline("Note en " . $matieres[$j] . " (0 à 20) : "));
                if (!is_numeric($note) || $note < 0 || $note > 20) {
                    echo "Erreur : la note doit être un nombre entre 0 et 20.\n";
                    $valide = false;
                } else {
                    $valide = true;
                }
            } while (!$valide);
            $notes[$i][$j] = floatval($note);
        }
    }
    return $notes;
}

//  Afficher le tableau général des notes
function afficherTableau($etudiants, $matieres, $notes, $n, $m) {
    echo "\n=== TABLEAU GÉNÉRAL DES NOTES ===\n";
    echo "Étudiant\t";
    for ($j = 0; $j < $m; $j++) {
        echo $matieres[$j] . "\t";
    }
    echo "\n";

    for ($i = 0; $i < $n; $i++) {
        echo $etudiants[$i] . "\t\t";
        for ($j = 0; $j < $m; $j++) {
            echo $notes[$i][$j] . "\t";
        }
        echo "\n";
    }
}

// Calculer la moyenne de chaque étudiant
function calculerMoyennesEtudiants($notes, $n, $m) {
    $moyennes = [];
    for ($i = 0; $i < $n; $i++) {
        $somme = 0;
        for ($j = 0; $j < $m; $j++) {
            $somme += $notes[$i][$j];
        }
        $moyennes[$i] = round($somme / $m, 2);
    }
    return $moyennes;
}

//  Calculer la moyenne de chaque matière
function calculerMoyennesMatieres($notes, $n, $m) {
    $moyMat = [];
    for ($j = 0; $j < $m; $j++) {
        $somme = 0;
        for ($i = 0; $i < $n; $i++) {
            $somme += $notes[$i][$j];
        }
        $moyMat[$j] = round($somme / $n, 2);
    }
    return $moyMat;
}

// Afficher les étudiants admis (>= 10) et non admis (< 10)
function afficherAdmissions($etudiants, $moyennes, $n) {
    echo "\n=== ADMIS ET NON ADMIS ===\n";
    for ($i = 0; $i < $n; $i++) {
        if ($moyennes[$i] >= 10) {
            echo $etudiants[$i] . " : " . $moyennes[$i] . "/20 -> ADMIS\n";
        } else {
            echo $etudiants[$i] . " : " . $moyennes[$i] . "/20 -> NON ADMIS\n";
        }
    }
}

//  Identifier le meilleur étudiant
function afficherMeilleurEtudiant($etudiants, $moyennes, $n) {
    $indiceMax = 0;
    for ($i = 1; $i < $n; $i++) {
        if ($moyennes[$i] > $moyennes[$indiceMax]) {
            $indiceMax = $i;
        }
    }
    echo "\nMeilleur étudiant : " . $etudiants[$indiceMax] . " (" . $moyennes[$indiceMax] . "/20)\n";
}

//  Identifier la matière ayant la meilleure moyenne
function afficherMeilleureMatiere($matieres, $moyMat, $m) {
    $indiceMax = 0;
    for ($j = 1; $j < $m; $j++) {
        if ($moyMat[$j] > $moyMat[$indiceMax]) {
            $indiceMax = $j;
        }
    }
    echo "Meilleure matière : " . $matieres[$indiceMax] . " (" . $moyMat[$indiceMax] . "/20)\n";
}

// Rechercher un étudiant et afficher ses notes et sa moyenne
function rechercherEtudiant($etudiants, $matieres, $notes, $moyennes, $n, $m) {
    echo "\n=== RECHERCHE D'ÉTUDIANT ===\n";
    $nomRecherche = trim(readline("Entrez le nom de l'étudiant à rechercher : "));
    $trouve = false;

    for ($i = 0; $i < $n; $i++) {
        if (strtolower($etudiants[$i]) === strtolower($nomRecherche)) {
            $trouve = true;
            echo "Résultats de " . $etudiants[$i] . " :\n";
            for ($j = 0; $j < $m; $j++) {
                echo "- " . $matieres[$j] . " : " . $notes[$i][$j] . "/20\n";
            }
            echo "Moyenne générale : " . $moyennes[$i] . "/20\n";
        }
    }

    if (!$trouve) {
        echo "Étudiant introuvable.\n";
    }
}

// --- PROGRAMME PRINCIPAL ---
$n = saisirEntierPositif("Entrez le nombre d'étudiants (N) : ");
$m = saisirEntierPositif("Entrez le nombre de matières (M) : ");

$etudiants = saisirNoms($n, "l'étudiant");
$matieres = saisirNoms($m, "la matière");

$notes = saisirNotes($etudiants, $matieres, $n, $m);

afficherTableau($etudiants, $matieres, $notes, $n, $m);

$moyennesEtudiants = calculerMoyennesEtudiants($notes, $n, $m);
$moyennesMatieres = calculerMoyennesMatieres($notes, $n, $m);

afficherAdmissions($etudiants, $moyennesEtudiants, $n);
afficherMeilleurEtudiant($etudiants, $moyennesEtudiants, $n);
afficherMeilleureMatiere($matieres, $moyennesMatieres, $m);

rechercherEtudiant($etudiants, $matieres, $notes, $moyennesEtudiants, $n, $m);
?>
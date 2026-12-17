<?php

function saisirEntierPositif($message) {
    do {
        $saisie = trim(readline($message));
        $valide = is_numeric($saisie) && (int)$saisie > 0 && (float)$saisie == (int)$saisie;
        if (!$valide) {
            echo "Erreur : entrez un entier supérieur à 0.\n";
        }
    } while (!$valide);

    return (int)$saisie;
}

function saisirNoms($nb, $type) {
    $noms = [];
    for ($i = 0; $i < $nb; $i++) {
        do {
            $nom = trim(readline("Nom de $type " . ($i + 1) . " : "));
            if ($nom === "") {
                echo "Erreur : le nom ne peut pas être vide.\n";
            }
        } while ($nom === "");
        $noms[$i] = $nom;
    }
    return $noms;
}

function saisirNotes($etudiants, $matieres, $nbEtudiants, $nbMatieres) {
    $notes = [];
    for ($i = 0; $i < $nbEtudiants; $i++) {
        echo "\nSaisir les notes de " . $etudiants[$i] . " :\n";
        for ($j = 0; $j < $nbMatieres; $j++) {
            do {
                $saisie = trim(readline("  Note en " . $matieres[$j] . " (0 à 20) : "));
                $valide = is_numeric($saisie) && (float)$saisie >= 0 && (float)$saisie <= 20;
                if (!$valide) {
                    echo "  Erreur : la note doit être un nombre entre 0 et 20.\n";
                }
            } while (!$valide);
            $notes[$i][$j] = (float)$saisie;
        }
    }
    return $notes;
}

function afficherTableau($etudiants, $matieres, $notes, $nbEtudiants, $nbMatieres) {
    echo "\n=======================================================\n";
    echo "Tableau général des notes :\n";
    for ($i = 0; $i < $nbEtudiants; $i++) {
        echo $etudiants[$i] . " : ";
        for ($j = 0; $j < $nbMatieres; $j++) {
            echo $matieres[$j] . " = " . $notes[$i][$j];
            if ($j < $nbMatieres - 1) {
                echo " | ";
            }
        }
        echo "\n";
    }
}

function calculerMoyennesEtudiants($notes, $nbEtudiants, $nbMatieres) {
    $moyennes = [];
    for ($i = 0; $i < $nbEtudiants; $i++) {
        $somme = 0;
        for ($j = 0; $j < $nbMatieres; $j++) {
            $somme += $notes[$i][$j];
        }
        $moyennes[$i] = round($somme / $nbMatieres, 2);
    }
    return $moyennes;
}

function calculerMoyennesMatieres($notes, $nbEtudiants, $nbMatieres) {
    $moyMat = [];
    for ($j = 0; $j < $nbMatieres; $j++) {
        $somme = 0;
        for ($i = 0; $i < $nbEtudiants; $i++) {
            $somme += $notes[$i][$j];
        }
        $moyMat[$j] = round($somme / $nbEtudiants, 2);
    }
    return $moyMat;
}

function afficherResultatsAdmissions($etudiants, $moyennes, $nbEtudiants) {
    $nbrAdmis = 0;
    echo "\n=======================================================\n";
    for ($i = 0; $i < $nbEtudiants; $i++) {
        echo "Moyenne de " . $etudiants[$i] . " : " . $moyennes[$i] . "/20\n";
        if ($moyennes[$i] >= 10) {
            $nbrAdmis++;
        } else {
            echo "  -> " . $etudiants[$i] . " a une moyenne inférieure à 10 (Non admis)\n";
        }
    }
    echo "Nombre d'étudiants admis : " . $nbrAdmis . "\n";
}

function afficherMeilleurs($etudiants, $moyennes, $matieres, $moyMat, $notes, $nbEtudiants, $nbMatieres) {
    $noteMax = $notes[0][0];
    for ($i = 0; $i < $nbEtudiants; $i++) {
        for ($j = 0; $j < $nbMatieres; $j++) {
            if ($notes[$i][$j] > $noteMax) {
                $noteMax = $notes[$i][$j];
            }
        }
    }

    $indiceMeilleurEtudiant = 0;
    for ($i = 1; $i < $nbEtudiants; $i++) {
        if ($moyennes[$i] > $moyennes[$indiceMeilleurEtudiant]) {
            $indiceMeilleurEtudiant = $i;
        }
    }

    $indiceMeilleureMatiere = 0;
    for ($j = 1; $j < $nbMatieres; $j++) {
        if ($moyMat[$j] > $moyMat[$indiceMeilleureMatiere]) {
            $indiceMeilleureMatiere = $j;
        }
    }

    echo "\n=======================================================\n";
    echo "Meilleure note isolée : " . $noteMax . "/20\n";
    echo "Meilleur étudiant : " . $etudiants[$indiceMeilleurEtudiant] . " (" . $moyennes[$indiceMeilleurEtudiant] . "/20)\n";
    echo "Meilleure matière : " . $matieres[$indiceMeilleureMatiere] . " (" . $moyMat[$indiceMeilleureMatiere] . "/20)\n";
}

function rechercherEtudiant($etudiants, $matieres, $notes, $moyennes, $nbEtudiants, $nbMatieres) {
    echo "\n=======================================================\n";
    $recherche = trim(readline("Rechercher un étudiant (nom) : "));
    $trouve = false;

    for ($i = 0; $i < $nbEtudiants; $i++) {
        if (strtolower($etudiants[$i]) === strtolower($recherche)) {
            $trouve = true;
            echo "Notes de " . $etudiants[$i] . " :\n";
            for ($j = 0; $j < $nbMatieres; $j++) {
                echo "  - " . $matieres[$j] . " : " . $notes[$i][$j] . "/20\n";
            }
            echo "Moyenne : " . $moyennes[$i] . "/20\n";
        }
    }

    if (!$trouve) {
        echo "Aucun étudiant trouvé avec le nom \"$recherche\".\n";
    }
}

// --- PROGRAMME PRINCIPAL ---
$nbEtudiants = saisirEntierPositif("Nombre d'étudiants (N) : ");
$nbMatieres = saisirEntierPositif("Nombre de matières (M) : ");

$etudiants = saisirNoms($nbEtudiants, "l'étudiant");
$matieres = saisirNoms($nbMatieres, "la matière");

$notes = saisirNotes($etudiants, $matieres, $nbEtudiants, $nbMatieres);
afficherTableau($etudiants, $matieres, $notes, $nbEtudiants, $nbMatieres);

$moyennesEtu = calculerMoyennesEtudiants($notes, $nbEtudiants, $nbMatieres);
$moyMat = calculerMoyennesMatieres($notes, $nbEtudiants, $nbMatieres);

echo "\n=======================================================\n";
for ($j = 0; $j < $nbMatieres; $j++) {
    echo "Moyenne de " . $matieres[$j] . " : " . $moyMat[$j] . "/20\n";
}

afficherResultatsAdmissions($etudiants, $moyennesEtu, $nbEtudiants);
afficherMeilleurs($etudiants, $moyennesEtu, $matieres, $moyMat, $notes, $nbEtudiants, $nbMatieres);
rechercherEtudiant($etudiants, $matieres, $notes, $moyennesEtu, $nbEtudiants, $nbMatieres);
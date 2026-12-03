<?php
do {
    $etudiant =  readline("Entrez le nombre d'étudiants : ");
} while ($etudiant <= 0);

$avecM = 0;
$sansM = 0;

for ($i=1; $i <= $etudiant ; $i++) { 
do {
    $note =  readline("Entrer la note: ");
    if ($note  < 0 || $note > 20) {
        echo "Erreur : La note est invalide";
    }
} while ($note < 0 || $note > 20  );

if ($note >= 10) {
    $avecM++;
}else {
    $sansM++;
}

}
echo "Le nombre d'etudiant est de  : $etudiant \n";
echo "Le nombre d'etudiant qui ont la moyenne sont : $avecM \n";
echo "Le nombre d'etudiant qui n'ont pas la moyenne sont : $sansM";

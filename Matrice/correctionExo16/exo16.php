<?php
$note = [];
$matiere = ["Algorithme", "PHP", "Base de donnees"];
$moyenneEtu = [];
$moyMat = [];
$ligne = 3;
$colonne = 3;


for ($i=0; $i < $ligne; $i++) { 
    echo"Saisir les notes de l'etudiant ".($i+1)."\n";
  for ($j=0; $j < $colonne; $j++) { 
    do {
        $note[$i][$j] = (float)readline("veillez entrer la note ".$matiere[$j]." : ");
    } while ( $note[$i][$j] < 0 || $note[$i][$j] > 20 );
  }
}
echo"=======================================================\n";

echo"Les notes sont : "."\n";

for ($i=0; $i < $ligne ; $i++) { 
    echo"Etudiant ".$i." : \n";

  for ($j=0; $j < $colonne; $j++) { 
        echo "\t".$matiere[$j].":".$note[$i][$j];
  }
  echo "\n";
}
echo"=======================================================\n";

for ($i=0; $i < $ligne ; $i++) { 
   $somme = 0;
  for ($j=0; $j < $colonne; $j++) { 
    $somme += $note[$i][$j]; 
  }
  $moyenneEtu[$i] = $somme / 3; 
  echo"La moyenne de l'etudiant ".($i+1)." est "." : ".$moyenneEtu[$i]."\n";
}

echo"=======================================================\n";
for ($j=0; $j < $colonne ; $j++) { 
   $somme = 0;
  for ($i=0; $i < $ligne; $i++) { 
    $somme += $note[$i][$j]; 
  }
  $moyMat[$j] = $somme / 5; 
  echo"La moyenne de ".$matiere[$j]." est "." : ".$moyMat[$j] ."\n";
}

echo"=======================================================\n";

$noteMax = $note[0][0];

for ($i=0; $i < $colonne ; $i++) { 
  for ($j=0; $j < $ligne; $j++) { 
    if ($note[$i][$j] > $noteMax) {
        $noteMax = $note[$i][$j];
    }
  }
}
echo"La meilleur note de la classe est : ".$noteMax."\n";

echo"=======================================================\n";

$maxMoyenne = $moyenneEtu[0];

for ($i=0; $i < $ligne; $i++) { 
    if ($moyenneEtu[$i] > $maxMoyenne) {
        $maxMoyenne = $i;
    }
}
echo"Le meilleur etudiant de la classe est l'etudiant : ".$maxMoyenne."\n";

$nbrAdmis = 0;
echo"=======================================================\n";
for ($i=0; $i < $ligne; $i++) { 
    if ($moyenneEtu[$i] >= 10) {
        $nbrAdmis++;
    }
}
echo"Le nombre d'etudiant admis est de : ".$nbrAdmis."\n";

echo"=======================================================\n";
for ($i=0; $i < $ligne; $i++) { 
    if ($moyenneEtu[$i] < 10) {
        echo"L'etudiant ".$i." a une note inférieur à 10 \n";
    }
}



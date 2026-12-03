<?php
$A = [];

echo "\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $A[$i][$j] = (int) readline("Entrez l'élément M[" . $i . "][" . $j. "] : ");
    }
        echo "\n";

}

echo "L'affichage des elements sous forme de tableau: "."\n"."\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo $A[$i][$j]."\t";
    }
    echo "\n";
}

echo "\n";

$nbreElements = 0;
for ($i=0; $i < 3; $i++) { 
    for ($j=0; $j < 3 ; $j++) { 
    $nbreElements = $nbreElements + 1;
    }
}
echo"Le nombre d'elements est de :\n".$nbreElements;


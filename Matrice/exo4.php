<?php 
$A = [[12, 5, 18],
      [7, 25, 3],
      [14, 9, 20]];  
 
$max = $A[0][0]; 
$min = $A[0][0]; 
$ligneMax = 0;
$colonneMax = 0;
$ligneMin = 0;
$colonneMin = 0; 

for ($i = 0; $i < 3; $i++) { 
    for ($j = 0; $j < 3; $j++) { 
        if ($A[$i][$j] > $max) { 
            $max = $A[$i][$j];
            $ligneMax = $i;
            $colonneMax = $j;
        } elseif ($A[$i][$j] < $min) {
            $min = $A[$i][$j]; 
            $ligneMin = $i;
            $colonneMin = $j;
        }
    } 
} 

echo "\n--- Les Résultats ---\n";
echo "La plus grande valeur de la matrice est : " . $max . "\n"; 
echo "Sa position est : ligne " . $ligneMax . ", colonne " . $colonneMax . "\n\n"; 

echo "La plus petite valeur de la matrice est : " . $min . "\n"; 
echo "Sa position est : ligne " . $ligneMin . ", colonne " . $colonneMin . "\n"; 
?>

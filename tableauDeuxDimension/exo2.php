<?php 
$M = []; 
$nbPos = 0; 
$nbNeg = 0; 
$nbPair = 0; 

echo "--- Saisie de la matrice 3x3 ---\n";

for ($i = 0; $i < 3; $i++) { 
    for ($j = 0; $j < 3; $j++) { 
        $M[$i][$j] = (int) readline("M[$i][$j] : "); 
    } 
} 

$max = $M[0][0]; 

for ($i = 0; $i < 3; $i++) { 
    for ($j = 0; $j < 3; $j++) { 
        if ($M[$i][$j] > 0) { 
            $nbPos++; 
        } elseif ($M[$i][$j] < 0) { 
            $nbNeg++; 
        } 
        
        if ($M[$i][$j] % 2 == 0) { 
            $nbPair++; 
        } 
        
        if ($M[$i][$j] > $max) { 
            $max = $M[$i][$j]; 
        } 
    } 
} 

echo "\n--- Ma matrice ---\n";
for ($i = 0; $i < 3; $i++) { 
    for ($j = 0; $j < 3; $j++) { 
        echo $M[$i][$j] . "\t"; 
    } 
    echo "\n"; 
} 

echo "\n--- Les Résultats ---\n";
echo "Valeurs positives : " . $nbPos . "\n"; 
echo "Valeurs négatives : " . $nbNeg . "\n"; 
echo "Valeurs paires    : " . $nbPair . "\n"; 
echo "Valeur maximum    : " . $max . "\n"; 
?>
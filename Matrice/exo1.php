<?php
$A =  [[12,8,5],
       [4,15,9],
       [7,3,11]]; 

echo"\n";

echo "Les elements du tableau sont: "."\n"."\n";

for ($i=0; $i < 3 ; $i++) { 
   for ($j=0; $j < 3 ; $j++) { 
    echo $A[$i][$j]."\t";
   }
   echo "\n"."\n";
}

echo "Les elements du premier ligne sont: "."\n"."\n";

for ($j=0; $j < 3 ; $j++) { 
   echo $A[0][$j]."\t";
}
   echo "\n"."\n";

echo "Les elements du deuxieme colone sont: "."\n"."\n";

for ($i=0; $i < 3 ; $i++) { 
   echo $A[$i][1]."\n"."\n";
}

$nbreLigne = 0;
$nbreColone = 0;

echo "le nombre de ligne et de colonne : "."\n"."\n";

for ($i=0; $i < 3 ; $i++) { 
        $nbreLigne++;
        $nbreColone++; 
}
echo "Le nombre de ligne est de : ".$nbreLigne."\n";
echo "Le nombre de colonne est de : ".$nbreColone."\n"."\n";

echo "L'elements situe a la troisième ligne et à la première colonne: "."\n"."\n";
echo $A[2][0]."\t";

echo"\n"."\n";






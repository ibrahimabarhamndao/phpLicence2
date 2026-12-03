<?php
function calculMoyenne($n1, $n2, $n3) {
    return ($n1 + $n2 + $n3) / 3;
}

$moyenne = calculMoyenne(14, 16, 15);
echo "La moyenne est : " . $moyenne;
?>
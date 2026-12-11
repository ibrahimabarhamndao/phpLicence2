<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Diagonale Matrice</title>
    <style>
       
        table {
            border-collapse: collapse;
            margin-left: 500px;
            margin-top: 50px;

        }
        td {
            border: 5px solid black;
            width: 150px;
            height: 150px;
            text-align: center;
            font-size: 80px;
        }
        .jaune {
            background-color: yellow;
        }
        .bleu {
            background-color: lightblue;
        }
        .vert {
            background-color: lightgreen;
        }
        .p{
            font-size: 20px;
        }
    </style>
</head>
<body>

<?php

$M = [
    [2, 4, 6],
    [1, 5, 8],
    [7, 3, 9]
];


$sommePrincipale = 0;
$sommeSecondaire = 0;

echo "<table>";
for ($i = 0; $i < 3; $i++) {
    echo "<tr>";
    for ($j = 0; $j < 3; $j++) {

        if ($i == $j && $j == 2 - $i) {
            echo "<td class='vert'>" . $M[$i][$j] . "</td>";
        } elseif ($i == $j) {
            echo "<td class='jaune'>" . $M[$i][$j] . "</td>";
        } elseif ($j == 2 - $i) {
            echo "<td class='bleu'>" . $M[$i][$j] . "</td>";
        } else {
            echo "<td>" . $M[$i][$j] . "</td>";
        }
    }
    echo "</tr>";
}
echo "</table>";

echo "<p style='font-size: 28px;'>Elements de la diagonale principale : ";

for ($i = 0; $i < 3; $i++) {
    echo $M[$i][$i] . " ";
    $sommePrincipale = $sommePrincipale + $M[$i][$i];
}

echo "<br>Somme de la diagonale principale : " . $sommePrincipale . "</p>";

echo "<p style='font-size: 28px;'>Elements de la diagonale secondaire : ";

for ($i = 0; $i < 3; $i++) {
    echo $M[$i][2 - $i] . " ";
    $sommeSecondaire = $sommeSecondaire + $M[$i][2 - $i];
}

echo "<br>Somme de la diagonale secondaire : " . $sommeSecondaire . "</p>";
?>

</body>
</html>

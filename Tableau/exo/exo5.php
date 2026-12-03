<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
$etudiants = [
    [
        "nom" => "Ndao",
        "prenom" => "Sidy",
        "moyenne" => 15.5
    ],
    [
        "nom" => "Diallo",
        "prenom" => "Toumany",
        "moyenne" => 14.0
    ],
    [
        "nom" => "Sow",
        "prenom" => "Amina",
        "moyenne" => 16.5
    ]
];

echo "<ul>";
foreach ($etudiants as $etudiant) {
    echo "<li>" . $etudiant["prenom"] . " " . $etudiant["nom"] . " - Moyenne : " . $etudiant["moyenne"] . "</li>";
}
echo "</ul>";
?>
</body>
</html>
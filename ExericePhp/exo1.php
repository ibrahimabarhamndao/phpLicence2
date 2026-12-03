<?php

// Version de PHP
echo "Version PHP : " . phpversion() . "\n";

// Extensions activées
$extensions = get_loaded_extensions();
echo "Extensions : " . implode(", ", $extensions) . "\n";

// Limite de mémoire
echo "Limite memoire : " . ini_get("memory_limit") . "\n";

// Taille max d'upload
echo "Taille max upload : " . ini_get("upload_max_filesize") . "\n";

// Temps max d'exécution
echo "Temps max execution : " . ini_get("max_execution_time") . "s\n";
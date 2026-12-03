<?php

function verifierValeur($valeur) {
    echo "Type : " . gettype($valeur) . "\n";

    if ($valeur !== null && $valeur !== "" && $valeur !== 0) {
        echo "Valide \n\n";
    } else {
        echo "Invalide\n\n";
    }
}

verifierValeur(10);      
verifierValeur("Salut"); 
verifierValeur("0");     
verifierValeur(null);    
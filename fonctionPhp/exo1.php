<?php
function nbreMax () {
    $max = -1;
    
    $nbre = (int) readline(" Entrer les nombres : ");
    if ( $nbre > $max) {
        $max = $nbre;
    }
}

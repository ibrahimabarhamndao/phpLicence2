<?php
function compteur(){
     static $count = -1;
    $count++;
    echo $count."\n";
}
compteur();
compteur();
compteur();
compteur();
compteur();




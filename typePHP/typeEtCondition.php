<?php

/*
Valeurs considérées comme false en PHP :
false
0
0.0
""
null
[]
*/

//===================================================
if ("0") {
    echo "Ne s'affiche pas";
} else {
    echo "Évalué comme false";
}
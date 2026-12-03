<?php
function afficherPays($pays = "Sénégal") {
    echo "Pays : " . $pays . "<br>";
}

afficherPays();

afficherPays("Canada");
afficherPays("Mali");
?>
<?php
$date1 = strtotime("2026-02-10");
$date2 = strtotime("2026-02-15");

$diff = ($date1 - $date2) / 86400 ;
echo "La difference est de : ".$diff ;
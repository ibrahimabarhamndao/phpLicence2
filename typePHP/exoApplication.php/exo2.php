<?php

declare(strict_types=1);

function calculerAge(int $age): string {
    return "Vous avez " . $age . " ans.";
}

echo calculerAge(25);
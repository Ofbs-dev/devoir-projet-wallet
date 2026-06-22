<?php
function dump(mixed $data): void {
    echo "<pre>";
    var_dump($data);
    echo "</pre>";
}

function dd(mixed $data): void {
    echo "<pre>";
    var_dump($data);
    die;
    echo "</pre>";
}

// Génère un code unique basé sur la date et un nombre aléatoire
function genererCode(string $prefix = "TXN"): string {
    return $prefix . "-" . date("Ymd") . "-" . strtoupper(substr(uniqid(), -5));
}

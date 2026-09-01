<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Http\CommandeController;

$_POST = [
    'panier' => [
        ['prix' => 5000, 'quantite' => 2],
        ['prix' => 1500, 'quantite' => 1],
    ],
    'codePromo' => 'PROMO10',
];

$controller = new CommandeController();
echo $controller->enregistrer($_POST) . PHP_EOL;

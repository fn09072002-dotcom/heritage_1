<?php

require __DIR__ . '/vendor/autoload.php';

use App\Dto\CommandeDTO;
use App\Repository\CommandeRepository;
use App\Service\CommandeService;

$panier = [
    ['prix' => 5000, 'quantite' => 2],
    ['prix' => 1500, 'quantite' => 1],
];

$dto = new CommandeDTO($panier, 'PROMO10');

$service = new CommandeService(new CommandeRepository());
$commande = $service->creerCommande($dto);

echo "Prix final : " . $commande->getPrixFinal() . PHP_EOL;
echo "Réduction appliquée : " . ($commande->isReductionAppliquee() ? 'oui' : 'non') . PHP_EOL;

<?php

require __DIR__ . '/vendor/autoload.php';

use App\Entity\Commande;
use App\Repository\CommandeRepository;

$commande = new Commande(230000.99, false);

$repository = new CommandeRepository();
$id = $repository->save($commande);

echo "Commande insérée avec l'id : " . $id . PHP_EOL;

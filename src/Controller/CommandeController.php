<?php

namespace App\Http;

use App\Dto\CommandeDTO;
use App\Repository\CommandeRepository;
use App\Service\CommandeService;

class CommandeController
{
    private CommandeService $service;

    public function __construct()
    {
        $this->service = new CommandeService(new CommandeRepository());
    }

    public function enregistrer(array $post): string
    {
        $panier = $this->extrairePanier($post['panier'] ?? []);
        $codePromo = isset($post['codePromo']) && $post['codePromo'] !== ''
            ? (string) $post['codePromo']
            : null;

        $dto = new CommandeDTO($panier, $codePromo);
        $commande = $this->service->creerCommande($dto);

        return $this->formaterReponse($commande);
    }

    private function extrairePanier(array $panierBrut): array
    {
        $panier = [];

        foreach ($panierBrut as $article) {
            if (!isset($article['prix']) || $article['prix'] === '') {
                continue;
            }

            $panier[] = [
                'prix' => (float) $article['prix'],
                'quantite' => (int) ($article['quantite'] ?? 1),
            ];
        }

        return $panier;
    }

    private function formaterReponse($commande): string
    {
        $reduction = $commande->isReductionAppliquee() ? 'oui' : 'non';

        return sprintf(
            "Commande enregistrée.\nPrix final : %.2f\nRéduction appliquée : %s",
            $commande->getPrixFinal(),
            $reduction
        );
    }
}

<?php

namespace App\Service;

use App\Dto\CommandeDTO;
use App\Entity\Commande;
use App\Repository\CommandeRepository;

class CommandeService
{
    private const CODE_PROMO = 'PROMO10';
    private const TAUX_REDUCTION = 0.10;

    private CommandeRepository $repository;

    public function __construct(CommandeRepository $repository)
    {
        $this->repository = $repository;
    }

    public function creerCommande(CommandeDTO $dto): Commande
    {
        $montantBrut = $this->calculerMontantBrut($dto->panier);
        $reductionAppliquee = $this->codePromoValide($dto->codePromo);

        $prixFinal = $reductionAppliquee
            ? $montantBrut * (1 - self::TAUX_REDUCTION)
            : $montantBrut;

        $commande = new Commande($prixFinal, $reductionAppliquee);
        $this->repository->save($commande);

        return $commande;
    }

    private function calculerMontantBrut(array $panier): float
    {
        $total = 0.0;

        foreach ($panier as $article) {
            $prix = (float) ($article['prix'] ?? 0);
            $quantite = (int) ($article['quantite'] ?? 1);
            $total += $prix * $quantite;
        }

        return $total;
    }

    private function codePromoValide(?string $codePromo): bool
    {
        return $codePromo !== null
            && strtoupper(trim($codePromo)) === self::CODE_PROMO;
    }
}

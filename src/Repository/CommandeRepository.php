<?php

namespace App\Repository;

use App\Core\Connexion;
use App\Entity\Commande;
use PDO;

class CommandeRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Connexion::getInstance()->getPdo();
    }

    public function save(Commande $commande): int
    {
        $sql = "INSERT INTO commande (prix_final, reduction_appliquee)
                VALUES (:prix_final, :reduction_appliquee)
                RETURNING id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':prix_final', $commande->getPrixFinal(), PDO::PARAM_STR);
        $stmt->bindValue(':reduction_appliquee', $commande->isReductionAppliquee(), PDO::PARAM_BOOL);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }
}

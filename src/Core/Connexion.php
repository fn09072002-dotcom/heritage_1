<?php

namespace App\Core;

use PDO;
use PDOException;

class Connexion
{
    private static ?Connexion $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        $dsn = 'pgsql:host=localhost;port=5432;dbname=heritage_1';
        $user = 'postgres';
        $password = '1234';

        try {
            $this->pdo = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
        } catch (PDOException $e) {
            die('Erreur de connexion : ' . $e->getMessage());
        }
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function getPdo(): PDO
    {
        return $this->pdo;
    }

    private function __clone(): void
    {
    }
}

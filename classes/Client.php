<?php

require_once __DIR__ . '/Utilisateur.php';

class Client extends Utilisateur
{
    const TAUX_SIMPLE  = 0.05;
    const TAUX_PREMIUM = 0.15;

    private string $typeClient; // 'simple' | 'premium'

    public function __construct(
        int $id, string $nom, string $email,
        string $login, string $motDePasse,
        string $typeClient = 'simple'
    ) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
        $this->typeClient = $typeClient;
    }

    public function getTypeClient(): string         { return $this->typeClient; }
    public function setTypeClient(string $t): void  { $this->typeClient = $t; }

    public function calculerReduction(float $montant): float
    {
        $taux = ($this->typeClient === 'premium')
            ? self::TAUX_PREMIUM
            : self::TAUX_SIMPLE;
        return $montant * $taux;
    }

    public function afficherInfos(): void
    {
        parent::afficherInfos();
        echo "Type client : {$this->typeClient}\n";
    }

    public function afficherRole(): void
    {
        echo "Rôle : Client ({$this->typeClient})\n";
    }

    public function afficher(): void
    {
        echo "=== CLIENT ===\n";
        $this->afficherInfos();
        $this->afficherRole();
    }
}
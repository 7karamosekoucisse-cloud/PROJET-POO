<?php

require_once __DIR__ . '/Utilisateur.php';

class Employe extends Utilisateur
{
    private float $salaire;

    public function __construct(
        int $id, string $nom, string $email,
        string $login, string $motDePasse,
        float $salaire
    ) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
        $this->salaire = $salaire;
    }

    public function getSalaire(): float        { return $this->salaire; }
    public function setSalaire(float $s): void { $this->salaire = $s; }

    public function calculerSalaireAnnuel(): float
    {
        return $this->salaire * 12;
    }

    public function afficherRole(): void
    {
        echo "Rôle : Employé\n";
    }

    public function afficher(): void
    {
        echo "=== EMPLOYÉ ===\n";
        $this->afficherInfos();
        $this->afficherRole();
        echo "Salaire mensuel : {$this->salaire} €\n";
    }
}
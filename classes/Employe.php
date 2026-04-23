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

    // ── Getter / Setter ───────────────────────────────
    public function getSalaire(): float        { return $this->salaire; }
    public function setSalaire(float $s): void { $this->salaire = $s; }

    // ── Partie 3 : calculerSalaireAnnuel ─────────────
    public function calculerSalaireAnnuel(): float
    {
        return $this->salaire * 12;
    }

    // ── Partie 5 : afficherRole ───────────────────────
    public function afficherRole(): void
    {
        echo "Rôle : Employé\n";
    }

    // ── Partie 7 : afficher (interface Affichable) ───
    public function afficher(): void
    {
        echo "=== EMPLOYÉ ===\n";
        $this->afficherInfos();
        $this->afficherRole();
        echo "Salaire mensuel : {$this->salaire} €\n";
    }
}
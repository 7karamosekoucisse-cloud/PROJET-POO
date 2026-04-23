<?php

require_once __DIR__ . '/../interfaces/Authentifiable.php';
require_once __DIR__ . '/../interfaces/Affichable.php';
require_once __DIR__ . '/Personne.php';

abstract class Utilisateur extends Personne
    implements Authentifiable, Affichable
{
    // ── Partie 9 : attribut statique ──────────────────
    private static int $nombreUtilisateurs = 0;

    private string $login;
    private string $motDePasse;

    public function __construct(
        int $id, string $nom, string $email,
        string $login, string $motDePasse
    ) {
        parent::__construct($id, $nom, $email);
        $this->login      = $login;
        $this->motDePasse = $motDePasse;

        self::$nombreUtilisateurs++;
    }

    // ── Getters / Setters ─────────────────────────────
    public function getLogin(): string             { return $this->login; }
    public function setLogin(string $l): void      { $this->login = $l; }
    public function setMotDePasse(string $m): void { $this->motDePasse = $m; }

    // ── Partie 2 & 6 : seConnecter ───────────────────
    public function seConnecter(): void
    {
        echo "✔ Connexion réussie pour : {$this->login}\n";
    }

    // ── Partie 5 : méthode abstraite ─────────────────
    abstract public function afficherRole(): void;

    // ── Partie 9 : méthode statique ──────────────────
    public static function afficherNombre(): void
    {
        echo "Nombre total d'utilisateurs : " . self::$nombreUtilisateurs . "\n";
    }
}
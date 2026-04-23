<?php
echo "<pre>"; // Pour un affichage lisible dans le navigateur

require_once __DIR__ . '/classes/Client.php';
require_once __DIR__ . '/classes/Employe.php';
require_once __DIR__ . '/classes/Administrateur.php';

// ── Partie 8 : fonction polymorphe ───────────────────────────
function afficherUtilisateur(Affichable $u): void
{
    $u->afficher();
}

// ════════════════════════════════════════════════════════════
//  PROGRAMME PRINCIPAL
// ════════════════════════════════════════════════════════════
echo str_repeat("=", 56) . "\n";
echo "       TP POO PHP — Gestion des Utilisateurs\n";
echo str_repeat("=", 56) . "\n\n";

// ── Création des objets ──────────────────────────────────────
$client  = new Client(1, 'Alice Martin', 'alice@mail.com', 'alice', 'mdp123', 'premium');
$employe = new Employe(2, 'Bob Dupont',  'bob@mail.com',   'bob',   'pass456', 2500.0);
$admin   = new Administrateur(3, 'Carol Admin', 'carol@mail.com', 'carol', 'admin789');

// ── Test afficherInfos() ─────────────────────────────────────
echo "--- afficherInfos() ---\n";
$client->afficherInfos();
echo "\n";
$employe->afficherInfos();
echo "\n";

// ── Test seConnecter() ───────────────────────────────────────
echo "--- seConnecter() ---\n";
$client->seConnecter();
$employe->seConnecter();
$admin->seConnecter();
echo "\n";

// ── Test afficherRole() ──────────────────────────────────────
echo "--- afficherRole() ---\n";
$client->afficherRole();
$employe->afficherRole();
$admin->afficherRole();
echo "\n";

// ── Test calculerReduction() ─────────────────────────────────
echo "--- calculerReduction() ---\n";
$montant = 200.0;
echo "Montant : {$montant} €\n";
echo "  Client premium → réduction : " . $client->calculerReduction($montant) . " €\n";

$clientSimple = new Client(4, 'David Simple', 'david@mail.com', 'david', 'pass', 'simple');
echo "  Client simple  → réduction : " . $clientSimple->calculerReduction($montant) . " €\n\n";

// ── Test calculerSalaireAnnuel() ─────────────────────────────
echo "--- calculerSalaireAnnuel() ---\n";
echo "Salaire mensuel : {$employe->getSalaire()} € → annuel : "
   . $employe->calculerSalaireAnnuel() . " €\n\n";

// ── Test supprimerUtilisateur() ──────────────────────────────
echo "--- supprimerUtilisateur() ---\n";
$admin->supprimerUtilisateur($client);
echo "\n";

// ── Test polymorphisme (Partie 8) ────────────────────────────
echo "--- Polymorphisme : afficherUtilisateur() ---\n";
afficherUtilisateur($client);
echo "\n";
afficherUtilisateur($employe);
echo "\n";
afficherUtilisateur($admin);
echo "\n";

// ── Test statique (Partie 9) ─────────────────────────────────
echo "--- Attribut statique ---\n";
Utilisateur::afficherNombre();
echo "\n";

// ── Constantes (Partie 10) ───────────────────────────────────
echo "--- Constantes Client ---\n";
echo "TAUX_SIMPLE  = " . Client::TAUX_SIMPLE  . " (" . (Client::TAUX_SIMPLE  * 100) . "%)\n";
echo "TAUX_PREMIUM = " . Client::TAUX_PREMIUM . " (" . (Client::TAUX_PREMIUM * 100) . "%)\n";

echo "\n" . str_repeat("=", 56) . "\n";
echo "                   Fin des tests\n";
echo str_repeat("=", 56) . "\n";
echo "</pre>"; // Fin du formatage pour le navigateur
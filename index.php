<?php
echo "<pre>"; 

require_once __DIR__ . '/classes/Client.php';
require_once __DIR__ . '/classes/Employe.php';
require_once __DIR__ . '/classes/Administrateur.php';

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

$client  = new Client(1, 'Alice Martin', 'alice@mail.com', 'alice', 'mdp123', 'premium');
$employe = new Employe(2, 'Bob Dupont',  'bob@mail.com',   'bob',   'pass456', 2500.0);
$admin   = new Administrateur(3, 'Carol Admin', 'carol@mail.com', 'carol', 'admin789');

echo "--- afficherInfos() ---\n";
$client->afficherInfos();
echo "\n";
$employe->afficherInfos();
echo "\n";

echo "--- seConnecter() ---\n";
$client->seConnecter();
$employe->seConnecter();
$admin->seConnecter();
echo "\n";

echo "--- afficherRole() ---\n";
$client->afficherRole();
$employe->afficherRole();
$admin->afficherRole();
echo "\n";

echo "--- calculerReduction() ---\n";
$montant = 200.0;
echo "Montant : {$montant} €\n";
echo "  Client premium → réduction : " . $client->calculerReduction($montant) . " €\n";

$clientSimple = new Client(4, 'David Simple', 'david@mail.com', 'david', 'pass', 'simple');
echo "  Client simple  → réduction : " . $clientSimple->calculerReduction($montant) . " €\n\n";

echo "--- calculerSalaireAnnuel() ---\n";
echo "Salaire mensuel : {$employe->getSalaire()} € → annuel : "
   . $employe->calculerSalaireAnnuel() . " €\n\n";

echo "--- supprimerUtilisateur() ---\n";
$admin->supprimerUtilisateur($client);
echo "\n";

echo "--- Polymorphisme : afficherUtilisateur() ---\n";
afficherUtilisateur($client);
echo "\n";
afficherUtilisateur($employe);
echo "\n";
afficherUtilisateur($admin);
echo "\n";

echo "--- Attribut statique ---\n";
Utilisateur::afficherNombre();
echo "\n";

echo "--- Constantes Client ---\n";
echo "TAUX_SIMPLE  = " . Client::TAUX_SIMPLE  . " (" . (Client::TAUX_SIMPLE  * 100) . "%)\n";
echo "TAUX_PREMIUM = " . Client::TAUX_PREMIUM . " (" . (Client::TAUX_PREMIUM * 100) . "%)\n";

echo "\n" . str_repeat("=", 56) . "\n";
echo "                   Fin des tests\n";
echo str_repeat("=", 56) . "\n";
echo "</pre>"; 
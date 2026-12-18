<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Annulation;
use App\Database;
use App\Dates;
use App\Disponibilite;
use App\Prix;
use App\Validation;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

/**
 * Réaffiche la page unique avec un message de résultat.
 */
function afficher(?string $message, string $type, array $saisie, string $dateJour): void
{
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
}

// Réservation : contrôles R1, R2, R3, R4 (puis B1), calcul du prix R5-R7, enregistrement.
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();

    $client = trim((string) ($donnees['client'] ?? ''));
    $menu = (string) ($donnees['menu'] ?? '');
    $couverts = trim((string) ($donnees['couverts'] ?? ''));
    $debut = trim((string) ($donnees['date_debut'] ?? ''));
    $fin = trim((string) ($donnees['date_fin'] ?? ''));
    $dateJour = trim((string) ($donnees['date_jour'] ?? ''));
    $saisie = $donnees;

    // La date du jour est un paramètre du formulaire : elle doit être valide pour tous les calculs.
    $erreur = Dates::estValide($dateJour) ? null : 'R2 : la date du jour doit être au format AAAA-MM-JJ et exister.';

    // Ordre imposé : R1, R2, R3, R4 (B1 en bonus) ; le premier refus s'affiche seul.
    $erreur ??= Validation::r1($pdo, $client, $couverts, $menu);
    $erreur ??= Validation::r2($debut, $fin);
    $erreur ??= Disponibilite::r3($dateJour, $debut);
    $erreur ??= Disponibilite::r4($pdo, $debut, $fin, (int) $couverts);
    $erreur ??= Disponibilite::b1($pdo, $client, $debut, $fin);

    if ($erreur !== null) {
        afficher($erreur, 'erreur', $saisie, $dateJour !== '' ? $dateJour : '2026-03-02');
        return;
    }

    // Tout est correct : calcul du montant (R5, R6, R7) puis enregistrement.
    $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
    $stmt->execute([':code' => $menu]);
    $prixCouvert = (int) $stmt->fetchColumn();

    $montant = Prix::calculer(
        $prixCouvert,
        (int) $couverts,
        Dates::ecart($debut, $fin) + 1,
        Dates::ecart($dateJour, $debut)
    );

    $stmt = $pdo->prepare(
        "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (:client, :menu, :couverts, :debut, :fin, :montant, 'confirmee', :jour)"
    );
    $stmt->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => (int) $couverts,
        ':debut' => $debut,
        ':fin' => $fin,
        ':montant' => $montant,
        ':jour' => $dateJour,
    ]);
    $id = $pdo->lastInsertId();

    afficher(
        "Réservation n° $id confirmée pour $client : montant " . number_format($montant, 0, '', ' ') . ' Ar.',
        'succes',
        [],
        $dateJour
    );
});

// Annulation avec remboursement (R8).
Flight::route('POST /annuler/@id', function (string $id) {
    $pdo = Database::connexion();
    $dateJour = trim((string) (Flight::request()->data->getData()['date_jour'] ?? ''));

    [$ok, $message] = Annulation::annuler($pdo, $id, $dateJour);

    afficher($message, $ok ? 'succes' : 'erreur', [], $dateJour !== '' ? $dateJour : '2026-03-02');
});

Flight::start();

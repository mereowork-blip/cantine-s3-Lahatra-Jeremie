<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
require __DIR__ . '/../src/regles.php';
require __DIR__ . '/../src/prix.php';
require __DIR__ . '/../src/annulation.php';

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

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = trim($donnees['client'] ?? '');
    $menu = $donnees['menu'] ?? '';
    $couverts = $donnees['couverts'] ?? '';
    $debut = $donnees['date_debut'] ?? '';
    $fin = $donnees['date_fin'] ?? '';
    $dateJour = $donnees['date_jour'] ?? '';

    // Ordre impose : R1, puis R2, puis R3, puis R4. Le premier refus s'affiche seul.
    $erreur = regle_r1($pdo, $client, $menu, $couverts);
    if ($erreur === '') {
        $erreur = regle_r2($debut, $fin);
    }
    if ($erreur === '') {
        $erreur = regle_r3($dateJour, $debut);
    }
    if ($erreur === '') {
        $erreur = regle_r4($pdo, $debut, $fin, (int) $couverts);
    }

    if ($erreur === '') {
        $montant = calcul_montant($pdo, $menu, (int) $couverts, $debut, $fin, $dateJour);
        $st = $pdo->prepare(
            "INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (:client, :menu, :couverts, :debut, :fin, :montant, 'confirmee', :dateJour)"
        );
        $st->execute([
            ':client' => $client,
            ':menu' => $menu,
            ':couverts' => (int) $couverts,
            ':debut' => $debut,
            ':fin' => $fin,
            ':montant' => $montant,
            ':dateJour' => $dateJour,
        ]);
        $message = 'Reservation enregistree. Montant : ' . number_format($montant, 0, '', ' ') . ' Ar.';
        $type = 'succes';
        $saisie = [];
    } else {
        $message = $erreur;
        $type = 'erreur';
        $saisie = [
            'client' => $client,
            'couverts' => $couverts,
            'date_debut' => $debut,
            'date_fin' => $fin,
        ];
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    $pdo = Database::connexion();
    $don = Flight::request()->data->getData();
    $dat_j = $don['date_jour'] ?? '';

    $reserv = trouver_reservation($pdo, $id);
    $erreur = regle_r8($reserv, $dat_j);

    if ($erreur === '') {
        $a = new DateTime($dat_j);
        $b = new DateTime($reserv['date_debut']);
        $ecart = (int) $a->diff($b)->format('%r%a');
        $pct = pourcentage_remboursement($ecart);
        $remb = intdiv((int) $reserv['montant'] * $pct, 100);

        $st = $pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :dat_j, remboursement = :remb
             WHERE id = :id"
        );
        $st->execute([
            ':dat_j' => $dat_j,
            ':remb' => $remb,
            ':id' => $id,
        ]);
        $message = 'Reservation n° ' . $id . ' annulee. Remboursement : '
            . number_format($remb, 0, '', ' ') . ' Ar (' . $pct . ' %).';
        $type = 'succes';
    } else {
        $message = $erreur;
        $type = 'erreur';
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => [],
        'dateJour' => $dat_j,
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();

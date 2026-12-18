<?php

// Regles R1 et R2. Chaque fonction renvoie '' si tout va bien,
// sinon le message d'erreur (qui commence par le numero de la regle).

// Verifier qu'une date AAAA-MM-JJ existe vraiment
function date_valide($texte)
{
    $d = DateTime::createFromFormat('!Y-m-d', $texte);
    return $d !== false && $d->format('Y-m-d') === $texte;
}

// R1 : nom, couverts, menu
function regle_r1($pdo, $client, $menu, $couverts)
{
    if (strlen($client) < 1 || strlen($client) > 40) {
        return 'R1 : le nom du client doit compter de 1 a 40 caracteres.';
    }

    if (!is_numeric($couverts) || (int) $couverts != $couverts || $couverts < 1 || $couverts > 50) {
        return 'R1 : les couverts par jour doivent etre un entier de 1 a 50.';
    }

    $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
    $stmt->execute([':code' => $menu]);
    if ($stmt->fetchColumn() === false) {
        return 'R1 : menu inconnu.';
    }

    return '';
}

// R2 : dates correctes, fin pas avant debut, 5 jours au plus
function regle_r2($debut, $fin)
{
    if (!date_valide($debut) || !date_valide($fin)) {
        return 'R2 : les dates doivent etre au format AAAA-MM-JJ et exister.';
    }

    if ($fin < $debut) {
        return 'R2 : la date de fin ne peut pas etre avant la date de debut.';
    }

    $a = new DateTime($debut);
    $b = new DateTime($fin);
    $nbJours = (int) $a->diff($b)->format('%r%a') + 1;
    if ($nbJours > 5) {
        return 'R2 : la duree maximale est de 5 jours.';
    }

    return '';
}

// Regles R3 et R4. Meme principe : '' si tout va bien, sinon le message d'erreur.

const DELAI_MIN = 2;
const CAPACITE_JOUR = 120;

const ERREUR_R3 = 'R3 : le premier jour doit tomber au moins 2 jours apres la date du jour.';
const ERREUR_R4 = 'R4 : plus assez de places le ';

// R3 : le premier jour tombe au moins 2 jours apres la date du jour
function regle_r3($dateJour, $debut)
{
    if (!date_valide($dateJour)) {
        return 'R3 : la date du jour doit etre au format AAAA-MM-JJ et exister.';
    }

    $a = new DateTime($dateJour);
    $b = new DateTime($debut);
    $ecart = (int) $a->diff($b)->format('%r%a');

    if ($ecart < DELAI_MIN) {
        return ERREUR_R3;
    }

    return '';
}

// Somme des couverts des reservations confirmees dont la periode contient ce jour
function couverts_reserves($pdo, $jour)
{
    $stmt = $pdo->prepare(
        "SELECT COALESCE(SUM(couverts), 0) FROM reservations
         WHERE statut = 'confirmee' AND date_debut <= :jour AND date_fin >= :jour"
    );
    $stmt->execute([':jour' => $jour]);
    return (int) $stmt->fetchColumn();
}

// R4 : pour chaque jour de la periode, deja reserves + demandes <= 120
function regle_r4($pdo, $debut, $fin, $couverts)
{
    $jour = new DateTime($debut);
    $dernier = new DateTime($fin);

    while ($jour <= $dernier) {
        $date = $jour->format('Y-m-d');
        $deja = couverts_reserves($pdo, $date);

        if ($deja + $couverts > CAPACITE_JOUR) {
            $reste = max(0, CAPACITE_JOUR - $deja);
            return ERREUR_R4 . $date . ' : ' . $deja . ' couverts deja reserves, il reste '
                . $reste . ' places pour ' . $couverts . ' demandes.';
        }
        $jour->modify('+1 day');
    }

    return '';
}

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

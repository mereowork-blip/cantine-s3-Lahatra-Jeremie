<?php

// Regles R5, R6 et R7 : calcul du montant d'une reservation.
// Ordre du calcul : base -> majoration -> remise -> arrondi.

const EXPRESS_MIN = 2;
const EXPRESS_MAX = 4;
const MAJORATION = 10;
const SEUIL_GRAND_GROUPE = 100;
const REMISE = 10;
const ARRONDI = 100;

// Prix d'un couvert pour ce menu
function prix_couvert($pdo, $menu)
{
    $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
    $stmt->execute([':code' => $menu]);
    return (int) $stmt->fetchColumn();
}

// R7 : arrondi a la centaine superieure (un montant deja rond ne change pas)
function arrondi_centaine($montant)
{
    return intdiv($montant + ARRONDI - 1, ARRONDI) * ARRONDI;
}

// R5, R6, R7 : montant final, en Ariary
function calcul_montant($pdo, $menu, $couverts, $debut, $fin, $dateJour)
{
    $a = new DateTime($debut);
    $b = new DateTime($fin);
    $nbJours = (int) $a->diff($b)->format('%r%a') + 1;
    $repas = $couverts * $nbJours;

    $montant = $repas * prix_couvert($pdo, $menu);

    $jour = new DateTime($dateJour);
    $ecart = (int) $jour->diff($a)->format('%r%a');
    if ($ecart >= EXPRESS_MIN && $ecart <= EXPRESS_MAX) {
        $montant = $montant + intdiv($montant * MAJORATION, 100);
    }

    if ($repas >= SEUIL_GRAND_GROUPE) {
        $montant = $montant - intdiv($montant * REMISE, 100);
    }

    return arrondi_centaine($montant);
}

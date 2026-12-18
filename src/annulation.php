<?php

function trouver_reservation($pdo, $id)
{
    $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function pourcentage_remboursement($ecart)
{
    if ($ecart >= 7) {
        return 100;
    }
    if ($ecart >= 3) {
        return 50;
    }
    return 0;
}

function regle_r8($reserv, $dat_j)
{
    if ($reserv === false) {
        return 'R8 : numero de reservation inconnu.';
    }

    if ($reserv['statut'] === 'annulee') {
        return 'R8 : cette reservation est deja annulee.';
    }

    if (!date_valide($dat_j)) {
        return 'R8 : la date du jour doit etre au format AAAA-MM-JJ et exister.';
    }

    $a = new DateTime($dat_j);
    $b = new DateTime($reserv['date_debut']);
    $ecart = (int) $a->diff($b)->format('%r%a');
    if ($ecart < 0) {
        return 'R8 : la reservation a deja commence, annulation impossible.';
    }

    return '';
}

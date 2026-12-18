<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * R8 : annulation avec remboursement selon le temps restant avant le premier repas.
 */
final class Annulation
{
    /** Pourcentage remboursé pour un écart donné, ou null si l'annulation est refusée. */
    public static function pourcentage(int $ecart): ?int
    {
        if ($ecart < 0) {
            return null;
        }
        if ($ecart >= 7) {
            return 100;
        }
        if ($ecart >= 3) {
            return 50;
        }

        return 0;
    }

    /**
     * Annule la réservation.
     *
     * @return array{0: bool, 1: string} [succès, message]
     */
    public static function annuler(PDO $pdo, string $id, string $dateJour): array
    {
        if (!Dates::estValide($dateJour)) {
            return [false, 'R8 : la date du jour doit être au format AAAA-MM-JJ et exister.'];
        }

        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => ctype_digit($id) ? (int) $id : -1]);
        $r = $stmt->fetch();
        if ($r === false) {
            return [false, "R8 : la réservation n° $id n'existe pas."];
        }
        if ($r['statut'] === 'annulee') {
            return [false, "R8 : la réservation n° {$r['id']} est déjà annulée."];
        }

        $pct = self::pourcentage(Dates::ecart($dateJour, $r['date_debut']));
        if ($pct === null) {
            return [false, "R8 : la réservation n° {$r['id']} a déjà commencé, elle ne peut plus être annulée."];
        }

        $remboursement = intdiv((int) $r['montant'] * $pct, 100);
        $upd = $pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :jour, remboursement = :remb
             WHERE id = :id"
        );
        $upd->execute([':jour' => $dateJour, ':remb' => $remboursement, ':id' => (int) $r['id']]);

        return [true, "Réservation n° {$r['id']} annulée : remboursement de "
            . number_format($remboursement, 0, '', ' ') . " Ar ($pct %)."];
    }
}

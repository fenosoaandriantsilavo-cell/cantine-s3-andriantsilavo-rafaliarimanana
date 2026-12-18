<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * R3 (délai de préparation) et R4 (disponibilité de la cuisine).
 */
final class Disponibilite
{
    public const CAPACITE_JOUR = 120;
    public const DELAI_MIN = 2;

    /** R3 : le premier jour tombe au moins 2 jours après la date du jour. */
    public static function r3(string $dateJour, string $debut): ?string
    {
        if (Dates::ecart($dateJour, $debut) < self::DELAI_MIN) {
            return 'R3 : le premier jour doit tomber au moins ' . self::DELAI_MIN . ' jours après la date du jour.';
        }

        return null;
    }

    /**
     * Couverts déjà réservés un jour donné.
     * Seules les réservations confirmées comptent : les annulées libèrent leurs places.
     */
    public static function dejaReserves(PDO $pdo, string $jour): int
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0) FROM reservations
             WHERE statut = 'confirmee' AND date_debut <= :jour AND date_fin >= :jour"
        );
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

    /** R4 : pour chaque jour, déjà réservés + demandés <= 120. */
    public static function r4(PDO $pdo, string $debut, string $fin, int $couverts): ?string
    {
        foreach (Dates::jours($debut, $fin) as $jour) {
            if (self::dejaReserves($pdo, $jour) + $couverts > self::CAPACITE_JOUR) {
                return "R4 : la cuisine est complète le $jour (maximum " . self::CAPACITE_JOUR . ' couverts par jour).';
            }
        }

        return null;
    }

    /** B1 (bonus) : pas de chevauchement avec une autre réservation confirmée du même client. */
    public static function b1(PDO $pdo, string $client, string $debut, string $fin): ?string
    {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM reservations
             WHERE statut = 'confirmee'
               AND LOWER(client) = LOWER(:client)
               AND date_debut <= :fin AND date_fin >= :debut"
        );
        $stmt->execute([':client' => $client, ':debut' => $debut, ':fin' => $fin]);
        if ((int) $stmt->fetchColumn() > 0) {
            return 'B1 : ce client a déjà une réservation confirmée qui chevauche cette période.';
        }

        return null;
    }
}

<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * R1 (saisies) et R2 (dates).
 * Chaque fonction renvoie null si tout est correct, sinon le message d'erreur.
 */
final class Validation
{
    public const COUVERTS_MAX = 50;
    public const DUREE_MAX = 5;
    public const NOM_MAX = 40;

    /** R1 : nom, couverts, menu. */
    public static function r1(PDO $pdo, string $client, string $couverts, string $menu): ?string
    {
        $nom = trim($client);
        $longueur = mb_strlen($nom, 'UTF-8');
        if ($longueur < 1 || $longueur > self::NOM_MAX) {
            return 'R1 : le nom du client doit compter de 1 à ' . self::NOM_MAX . ' caractères.';
        }

        // Entier de 1 à 50 : que des chiffres (refuse abc, 12,5, -3, 1.5...).
        $couverts = trim($couverts);
        if (!preg_match('/^\d{1,3}$/', $couverts)
            || (int) $couverts < 1 || (int) $couverts > self::COUVERTS_MAX) {
            return 'R1 : le nombre de couverts par jour doit être un entier de 1 à ' . self::COUVERTS_MAX . '.';
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }

    /** R2 : format des dates, ordre, durée maximale. */
    public static function r2(string $debut, string $fin): ?string
    {
        if (!Dates::estValide($debut) || !Dates::estValide($fin)) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister.';
        }
        $ecart = Dates::ecart($debut, $fin);
        if ($ecart < 0) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }
        if ($ecart + 1 > self::DUREE_MAX) {
            return 'R2 : la durée est d\'au plus ' . self::DUREE_MAX . ' jours.';
        }

        return null;
    }
}

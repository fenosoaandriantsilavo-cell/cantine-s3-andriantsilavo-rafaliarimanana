<?php

declare(strict_types=1);

namespace App;

use DateTime;

/**
 * Outils sur les dates AAAA-MM-JJ.
 * Aucune lecture de l'horloge : la date du jour est toujours passée en paramètre.
 */
final class Dates
{
    /** Vrai si le texte est une date AAAA-MM-JJ qui existe vraiment. */
    public static function estValide(string $texte): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $texte)) {
            return false;
        }
        $d = DateTime::createFromFormat('!Y-m-d', $texte);

        return $d !== false && $d->format('Y-m-d') === $texte;
    }

    /** Nombre de jours de $a à $b (négatif si $b est avant $a). Dates déjà validées. */
    public static function ecart(string $a, string $b): int
    {
        return (int) (new DateTime($a))->diff(new DateTime($b))->format('%r%a');
    }

    /** Liste des jours de $debut à $fin compris. */
    public static function jours(string $debut, string $fin): array
    {
        $jours = [];
        $jour = new DateTime($debut);
        $nb = self::ecart($debut, $fin);
        for ($i = 0; $i <= $nb; $i++) {
            $jours[] = $jour->format('Y-m-d');
            $jour->modify('+1 day');
        }

        return $jours;
    }
}

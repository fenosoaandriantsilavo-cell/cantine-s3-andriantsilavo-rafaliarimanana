<?php

declare(strict_types=1);

namespace App;

/**
 * R5, R6, R7 : calcul du montant en Ariary, uniquement avec des entiers.
 * Ordre : base -> majoration -> remise -> arrondi.
 */
final class Prix
{
    /**
     * @param int $prixCouvert prix d'un couvert (table menus)
     * @param int $couverts    couverts par jour
     * @param int $nbJours     nombre de jours, premier et dernier compris
     * @param int $ecart       jours entre la date du jour et le premier jour
     */
    public static function calculer(int $prixCouvert, int $couverts, int $nbJours, int $ecart): int
    {
        $repas = $couverts * $nbJours;

        // R5 : base, puis +10 % si préparation express (écart de 2 à 4 jours)
        $montant = $repas * $prixCouvert;
        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant * 10, 100);
        }

        // R6 : -10 % pour les grands groupes (100 repas ou plus), sur le montant majoré
        if ($repas >= 100) {
            $montant -= intdiv($montant * 10, 100);
        }

        // R7 : arrondi à la centaine supérieure
        return intdiv($montant + 99, 100) * 100;
    }
}

<?php

declare(strict_types=1);

namespace App;

use DateTime;
use InvalidArgumentException;

final class Prix
{
    // R5, R6, R7 : base → majoration → remise → arrondi à la centaine supérieure.
    public static function calculer(
        string $menu,
        string $couverts,
        string $dateDebut,
        string $dateFin,
        string $dateJour
    ): int {
        $stmt = Database::connexion()->prepare('SELECT prix FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        $prixCouvert = (int) $stmt->fetchColumn();

        $debut = self::lireDate($dateDebut);
        $fin = self::lireDate($dateFin);
        $jour = self::lireDate($dateJour);

        $nombreJours = (int) $debut->diff($fin)->format('%a') + 1;
        $repas = (int) $couverts * $nombreJours;
        $montant = $repas * $prixCouvert;

        $ecart = (int) $jour->diff($debut)->format('%r%a');
        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant * 10, 100);
        }

        if ($repas >= 100) {
            $montant -= intdiv($montant * 10, 100);
        }

        $reste = $montant % 100;
        if ($reste !== 0) {
            $montant += 100 - $reste;
        }

        return $montant;
    }

    private static function lireDate(string $texte): DateTime
    {
        $date = DateTime::createFromFormat('!Y-m-d', $texte);
        if ($date === false || $date->format('Y-m-d') !== $texte) {
            throw new InvalidArgumentException('Date invalide : ' . $texte);
        }

        return $date;
    }
}

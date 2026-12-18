<?php

declare(strict_types=1);

namespace App;

use App\Models\Menu;
use DateTime;

final class Validation
{
    private const NOM_MAX = 40;
    private const COUVERTS_MIN = 1;
    private const COUVERTS_MAX = 50;
    private const DUREE_MAX_JOURS = 5;

    public static function valider(string $client, string $menu, string $couverts, string $dateDebut, string $dateFin
    ): ?string {
        return self::verifierSaisies($client, $menu, $couverts) ?? self::verifierDates($dateDebut, $dateFin);
    }

    private static function verifierSaisies(string $client, string $menu, string $couverts): ?string
    {
        $longueur = mb_strlen(trim($client));
        if ($longueur < 1 || $longueur > self::NOM_MAX) {
            return 'R1 : le nom du client doit faire de 1 à ' . self::NOM_MAX . ' caractères.';
        }

        if (!ctype_digit($couverts)
            || (int) $couverts < self::COUVERTS_MIN
            || (int) $couverts > self::COUVERTS_MAX
        ) {
            return 'R1 : le nombre de couverts par jour doit être un entier de '
                . self::COUVERTS_MIN . ' à ' . self::COUVERTS_MAX . '.';
        }

        $codes = array_column(Menu::getAll(), 'code');
        if (!in_array($menu, $codes, true)) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }

    private static function verifierDates(string $dateDebut, string $dateFin): ?string
    {
        $debut = self::lireDate($dateDebut);
        $fin = self::lireDate($dateFin);
        if ($debut === null || $fin === null) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister vraiment.';
        }

        if ($fin < $debut) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }

        $ecart = (int) $debut->diff($fin)->format('%a');
        if ($ecart > self::DUREE_MAX_JOURS - 1) {
            return 'R2 : la durée est de ' . self::DUREE_MAX_JOURS
                . ' jours au plus (premier et dernier jour compris).';
        }

        return null;
    }

    private static function lireDate(string $texte): ?DateTime
    {
        $date = DateTime::createFromFormat('!Y-m-d', $texte);

        if ($date === false || $date->format('Y-m-d') !== $texte) {
            return null;
        }

        return $date;
    }
}
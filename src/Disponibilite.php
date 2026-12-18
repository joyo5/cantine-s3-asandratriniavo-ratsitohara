<?php

declare(strict_types=1);

namespace App;

use DateTime;

final class Disponibilite
{
    // Vérifie qu'une date AAAA-MM-JJ existe vraiment (modèle de NOTES.md).
    private static function lireDate(string $texte): ?DateTime
    {
        $date = DateTime::createFromFormat('!Y-m-d', $texte);

        if ($date === false || $date->format('Y-m-d') !== $texte) {
            return null;
        }

        return $date;
    }

    // R3 : le premier jour doit tomber au moins 2 jours après la date du jour.
    public static function verifierR3(string $dateJour, string $dateDebut): ?string
    {
        $jour = self::lireDate($dateJour);
        $debut = self::lireDate($dateDebut);

        if ($jour === null || $debut === null) {
            return 'R3 : date invalide.';
        }

        $ecart = (int) $jour->diff($debut)->format('%r%a');
        if ($ecart < 2) {
            return 'R3 : le premier jour doit être au moins 2 jours après la date du jour.';
        }

        return null;
    }

    // Nombre de couverts déjà réservés (confirmés) pour un jour donné.
    public static function couvertsDuJour(string $jour): int
    {
        $pdo = Database::connexion();
        $stmt = $pdo->prepare("SELECT COALESCE(SUM(couverts), 0) FROM reservations WHERE statut = 'confirmee' AND date_debut <= :jour AND date_fin >= :jour");
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

    // R4 : pour chaque jour, couverts confirmés déjà réservés + demandés <= 120.
    public static function verifierR4(string $dateDebut, string $dateFin, int $couverts): ?string
    {
        $debut = self::lireDate($dateDebut);
        $fin = self::lireDate($dateFin);

        if ($debut === null || $fin === null) {
            return 'R4 : date invalide.';
        }

        while ($debut <= $fin) {
            $date = $debut->format('Y-m-d');
            $deja = self::couvertsDuJour($date);

            if ($deja + $couverts > 120) {
                return 'R4 : capacité dépassée le ' . $date . ' (il reste ' . (120 - $deja) . ' places).';
            }

            $debut->modify('+1 day');
        }

        return null;
    }
}

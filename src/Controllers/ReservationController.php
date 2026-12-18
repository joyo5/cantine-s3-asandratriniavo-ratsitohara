<?php

namespace App\Controllers;

use App\Disponibilite;
use App\Prix;
use App\Models\Menu;
use App\Models\Reservation;
use App\Validation;
use Flight;

final class ReservationController
{
    private const DATE_JOUR_DEFAUT = '2026-03-02';

    public function accueil(): void
    {
        $this->afficher(null, 'succes', [], self::DATE_JOUR_DEFAUT);
    }

    public function reserver(): void
    {
        $donnees = Flight::request()->data->getData();

        $client    = $donnees['client'] ?? '';
        $menu      = $donnees['menu'] ?? '';
        $couverts  = $donnees['couverts'] ?? '';
        $dateDebut = $donnees['date_debut'] ?? '';
        $dateFin   = $donnees['date_fin'] ?? '';
        $dateJour  = $donnees['date_jour'] ?? '';

        $saisie = [
            'client'     => $client,
            'menu'       => $menu,
            'couverts'   => $couverts,
            'date_debut' => $dateDebut,
            'date_fin'   => $dateFin,
        ];

        $erreur = Validation::valider($client, $menu, $couverts, $dateDebut, $dateFin);
        if ($erreur !== null) {
            $this->afficher($erreur, 'erreur', $saisie, $dateJour);
            return;
        }

        $erreur = Disponibilite::verifierR3($dateJour, $dateDebut);
        if ($erreur === null) {
            $erreur = Disponibilite::verifierR4($dateDebut, $dateFin, (int) $couverts);
        }
        if ($erreur !== null) {
            $this->afficher($erreur, 'erreur', $saisie, $dateJour);
            return;
        }

        $montant = Prix::calculer($menu, $couverts, $dateDebut, $dateFin, $dateJour);
        $id = Reservation::inserer(trim($client), $menu, $couverts, $dateDebut, $dateFin, $dateJour, $montant);

        $this->afficher(
            "Réservation n° $id enregistrée. Montant : " . number_format($montant, 0, '', ' ') . ' Ar.',
            'succes',
            [],
            $dateJour
        );
    }

    private function afficher(?string $message, string $type, array $saisie, string $dateJour): void
    {
        Flight::render('accueil', [
            'reservations' => Reservation::getAll(),
            'menus'        => Menu::getAll(),
            'message'      => $message,
            'type'         => $type,
            'saisie'       => $saisie,
            'dateJour'     => $dateJour,
        ]);
    }
}
<?php

namespace App\Controllers;

use App\Disponibilite;
use App\Prix;
use App\Models\Menu;
use App\Models\Reservation;
use App\Validation;
use Flight;
use DateTime;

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

    public function annuler(string $id): void
    {
        $donnees  = Flight::request()->data->getData();
        $dateJour = $donnees['date_jour'] ?? '';

        $jour = DateTime::createFromFormat('!Y-m-d', $dateJour);
        if ($jour === false || $jour->format('Y-m-d') !== $dateJour) {
            $this->afficher('R8 : la date du jour doit être au format AAAA-MM-JJ et exister.', 'erreur', [], $dateJour);
            return;
        }

        $reservation = ctype_digit($id) ? Reservation::getById((int) $id) : false;
        if ($reservation === false) {
            $this->afficher("R8 : la réservation n° $id n'existe pas.", 'erreur', [], $dateJour);
            return;
        }

        if ($reservation['statut'] === 'annulee') {
            $this->afficher("R8 : la réservation n° $id est déjà annulée.", 'erreur', [], $dateJour);
            return;
        }

        $debut = new DateTime($reservation['date_debut']);
        $ecart = (int) $jour->diff($debut)->format('%r%a');
        if ($ecart < 0) {
            $this->afficher("R8 : la réservation n° $id a déjà commencé, elle ne peut plus être annulée.", 'erreur', [], $dateJour);
            return;
        }

        if ($ecart >= 7) {
            $pourcentage = 100;
        } elseif ($ecart >= 3) {
            $pourcentage = 50;
        } else {
            $pourcentage = 0;
        }

        $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

        Reservation::annuler((int) $id, $dateJour, $remboursement);

        $ariary = number_format($remboursement, 0, '', ' ') . ' Ar';
        $this->afficher(
            "Réservation n° $id annulée. Remboursement : $ariary ($pourcentage %).",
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
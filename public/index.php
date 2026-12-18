<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\ReservationController;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', [ReservationController::class, 'accueil']);

// T1 : enregistrement d'une réservation (règles R1 à R4).
Flight::route('POST /reserver', [ReservationController::class, 'reserver']);

// T6 : annulation avec remboursement (R8).
Flight::route('POST /annuler/@id', [ReservationController::class, 'annuler']);

Flight::start();
<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\ReservationController;

Flight::set('flight.views.path', __DIR__ . '/../views');

Flight::route('GET /', [ReservationController::class, 'accueil']);

Flight::route('POST /reserver', [ReservationController::class, 'reserver']);

Flight::set('flight.handle_errors', false);
Flight::start();
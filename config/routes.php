<?php

use Controllers\ReservationController;

Flight::route('POST /reserver', [ReservationController::class, 'checkReservation']);
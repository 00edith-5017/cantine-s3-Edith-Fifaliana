<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../controllers/reservationController.php';

use App\Database;

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

Flight::set('flight.views.path', __DIR__ . '/../views');

// Enregistre la connexion SQLite partagée avant le chargement des routes.
$pdo = Database::connexion(__DIR__ . '/../bin/app.sqlite');
Flight::set('db', $pdo);

Flight::route('GET /', function () use ($pdo) {
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => '2026-03-02',
    ]);
});

require __DIR__ . '/../config/routes.php';

Flight::set('flight.debug', true);
Flight::set('flight.log_errors', true);

Flight::start();
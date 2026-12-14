<?php
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\TourneeController;
use App\Controllers\PanneController;
use App\Controllers\ParametreController;
use App\Controllers\RapportController;
use App\Middlewares\AuthMiddleware;

// Publiques
Flight::route('GET /login',   [AuthController::class, 'showLogin']);
Flight::route('POST /login',  [AuthController::class, 'login']);
Flight::route('GET /logout',  [AuthController::class, 'logout']);

// Protégées (connexion requise)
Flight::group('', function () {
    Flight::route('GET /', [HomeController::class, 'index']);

    // Saisie
    Flight::route('GET /tournees',   [TourneeController::class, 'index']);
    Flight::route('POST /tournees',  [TourneeController::class, 'store']);
    Flight::route('GET /pannes',     [PanneController::class, 'index']);
    Flight::route('POST /pannes',    [PanneController::class, 'store']);
    Flight::route('GET /parametres',            [ParametreController::class, 'index']);
    Flight::route('POST /parametres/versement', [ParametreController::class, 'storeVersement']);
    Flight::route('POST /parametres/taux',      [ParametreController::class, 'storeTaux']);

    // Rapports (les requêtes de l'énoncé)
    Flight::route('GET /rapports/journalier',    [RapportController::class, 'journalier']);
    Flight::route('GET /rapports/benefice-moto', [RapportController::class, 'beneficeMoto']);
    Flight::route('GET /rapports/benefice-jour', [RapportController::class, 'beneficeJour']);
    Flight::route('GET /rapports/rentables',     [RapportController::class, 'rentables']);
    Flight::route('GET /rapports/disponibles',   [RapportController::class, 'disponibles']);
    Flight::route('GET /rapports/pannes',        [RapportController::class, 'pannes']);
    Flight::route('GET /rapports/salaires',      [RapportController::class, 'salaires']);
}, [new AuthMiddleware()]);

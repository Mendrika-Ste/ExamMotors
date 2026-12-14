<?php
namespace App\Controllers;

use App\Models\SchemaModel;
use Flight;
use Throwable;

class HomeController
{
    public function index(): void
    {
        // L'accueil teste la base : une vue manquante se voit tout de suite ici, pas seulement sur les rapports.
        try {
            $problemes = (new SchemaModel(Flight::db()))->problemes();
        } catch (Throwable $e) {
            $problemes = ['erreurs' => ['Base inaccessible : ' . $e->getMessage(), conseil_erreur($e)],
                          'avertissements' => [], 'reparation' => ''];
        }
        Flight::render('home', ['problemes' => $problemes]);
    }
}

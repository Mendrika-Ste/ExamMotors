<?php
namespace App\Controllers;

use App\Models\PanneModel;
use App\Models\ReferenceModel;
use Flight;
use InvalidArgumentException;

class PanneController
{
    public function index(): void
    {
        Flight::render('pannes', [
            'pannes' => (new PanneModel(Flight::db()))->findAll(),
            'motos'  => (new ReferenceModel(Flight::db()))->motos(),
        ]);
    }

    public function store(): void
    {
        $d = Flight::request()->data;
        try {
            (new PanneModel(Flight::db()))->creer((int) $d->moto_id, (string) $d->date_debut, (string) $d->date_fin);
            flash('ok', 'Panne enregistrée.');
        } catch (InvalidArgumentException $e) {
            flash('err', $e->getMessage());
        }
        Flight::redirect('/pannes');
    }
}

<?php
namespace App\Controllers;

use App\Models\ReferenceModel;
use App\Models\TourneeModel;
use Flight;
use InvalidArgumentException;

class TourneeController
{
    public function index(): void
    {
        $ref = new ReferenceModel(Flight::db());
        Flight::render('tournees', [
            'tournees' => (new TourneeModel(Flight::db()))->findAll(),
            'motos'    => $ref->motos(),
            'livreurs' => $ref->livreurs(),
            'depots'   => $ref->depots(),
            'zones'    => $ref->zones(),
        ]);
    }

    public function store(): void
    {
        $d = Flight::request()->data;
        try {
            (new TourneeModel(Flight::db()))->creer(
                (int) $d->moto_id, (int) $d->livreur_id, (int) $d->depot_id, (int) $d->zone_id,
                (string) $d->debut, (string) $d->fin,
                (int) $d->recette, (int) $d->carburant
            );
            flash('ok', 'Tournée enregistrée.');
        } catch (InvalidArgumentException $e) {
            flash('err', $e->getMessage());
        }
        Flight::redirect('/tournees');
    }
}

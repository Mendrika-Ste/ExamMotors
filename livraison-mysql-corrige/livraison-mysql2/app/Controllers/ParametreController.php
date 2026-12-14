<?php
namespace App\Controllers;

use App\Models\ParametreModel;
use App\Models\ReferenceModel;
use Flight;
use InvalidArgumentException;

class ParametreController
{
    public function index(): void
    {
        $p = new ParametreModel(Flight::db());
        Flight::render('parametres', [
            'versements' => $p->historiqueVersements(),
            'taux'       => $p->historiqueTaux(),
            'motos'      => (new ReferenceModel(Flight::db()))->motos(),
        ]);
    }

    public function storeVersement(): void
    {
        $d = Flight::request()->data;
        try {
            (new ParametreModel(Flight::db()))->definirVersement((int) $d->moto_id, (int) $d->montant, (string) $d->date_effet);
            flash('ok', 'Versement minimum enregistré.');
        } catch (InvalidArgumentException $e) {
            flash('err', $e->getMessage());
        }
        Flight::redirect('/parametres');
    }

    public function storeTaux(): void
    {
        $d = Flight::request()->data;
        try {
            (new ParametreModel(Flight::db()))->definirTaux(
                (float) str_replace(',', '.', (string) $d->taux_haut),
                (float) str_replace(',', '.', (string) $d->taux_bas),
                (string) $d->date_effet
            );
            flash('ok', 'Taux enregistrés : ils ne s\'appliquent qu\'à partir de la date d\'effet.');
        } catch (InvalidArgumentException $e) {
            flash('err', $e->getMessage());
        }
        Flight::redirect('/parametres');
    }
}

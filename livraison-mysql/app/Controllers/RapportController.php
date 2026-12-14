<?php
namespace App\Controllers;

use App\Models\RapportModel;
use App\Models\ReferenceModel;
use Flight;

class RapportController
{
    private function model(): RapportModel
    {
        return new RapportModel(Flight::db());
    }

    public function journalier(): void    { Flight::render('rapport_journalier', ['lignes' => $this->model()->journalier()]); }
    public function beneficeMoto(): void  { Flight::render('rapport_benefice_moto', ['lignes' => $this->model()->beneficeParMoto()]); }
    public function beneficeJour(): void  { Flight::render('rapport_benefice_jour', ['lignes' => $this->model()->beneficeParJour()]); }
    public function salaires(): void      { Flight::render('rapport_salaires', ['lignes' => $this->model()->salaires()]); }

    public function rentables(): void
    {
        $top = max(1, min(10, (int) (Flight::request()->query->top ?: 1)));
        Flight::render('rapport_rentables', ['lignes' => $this->model()->tourneesRentables($top), 'top' => $top]);
    }

    public function disponibles(): void
    {
        $date = (string) Flight::request()->query->date;
        if (!\DateTime::createFromFormat('Y-m-d', $date)) {
            $date = (new ReferenceModel(Flight::db()))->dernierJour();
        }
        Flight::render('rapport_disponibles', ['date' => $date, 'lignes' => $this->model()->motosDisponibles($date)]);
    }

    public function pannes(): void
    {
        Flight::render('rapport_pannes', [
            'lignes' => $this->model()->tauxPannes((int) Flight::get('jours_par_mois')),
            'jours'  => (int) Flight::get('jours_par_mois'),
        ]);
    }
}

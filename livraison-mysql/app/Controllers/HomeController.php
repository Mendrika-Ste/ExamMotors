<?php
namespace App\Controllers;

use Flight;

class HomeController
{
    public function index(): void
    {
        Flight::render('home');
    }
}

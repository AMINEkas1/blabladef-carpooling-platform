<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB; // <-- L'import indispensable

abstract class TestCase extends BaseTestCase
{
    /**
     * Cette méthode est exécutée avant CHAQUE test de l'application.
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Désactivation des contraintes de clés étrangères uniquement pour les tests SQLite.
        // Cela permet aux tests d'authentification par défaut (Breeze) de fonctionner
        // sans avoir à générer de fausses Communes et Bases Militaires à chaque fois.
        if (DB::connection()->getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        }
    }
}

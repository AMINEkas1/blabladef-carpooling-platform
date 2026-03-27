<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\DB;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        // 1. On force l'insertion directe en base pour valider les clés étrangères
        // Les colonnes correspondent EXACTEMENT aux nouvelles migrations.
        DB::table('communes')->insert([
            'id' => 1,
            'nom' => 'TOURS',
            'code_postal' => '37000',
            'latitude' => '47.39',
            'longitude' => '0.68'
        ]);

        DB::table('bases_militaires')->insert([
            'id_base_militaire' => 1,
            'nom_de_la_base' => 'BA 705',
            'ville' => 'TOURS',
            'code_postal' => '37000'
        ]);

        // 2. On poste le formulaire avec tous les champs validés
        $response = $this->post('/register', [
            'name' => 'Dupont',
            'firstname' => 'Jean',
            'email' => 'jean.dupont@defense.gouv.fr',
            'nid' => '1234567890',
            'unite' => 'Escadron Test',
            'numero_de_poste' => '811 721 82 19',
            'numero_de_telephone' => '0601020304',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'nom_de_la_base' => 'BA 705',
            'nom_code_commune' => 'TOURS (37000)',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }
}

<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegroupementTest extends TestCase
{
    /**
     * Cette méthode s'exécute avant chaque test.
     */
    protected function setUp(): void
    {
        parent::setUp();
        // On demande à Laravel de ne pas chercher à compiler le CSS/JS pendant les tests
        $this->withoutVite();
    }

    /**
     * Test 1 : Vérifier que la page se charge bien sans lancer le calcul
     */
    public function test_la_page_se_charge_sans_parametres()
    {
        $response = $this->get('/regroupements');

        $response->assertStatus(200);
        $response->assertViewIs('missions.regroupements');
        $response->assertViewHasAll(['opportunitesAller', 'rayon', 'margeHeure']);
    }

    /**
     * Test 2 : SÉCURITÉ - Vérifier que l'application rejette un rayon invalide
     */
    public function test_la_validation_rejette_un_rayon_invalide()
    {
        $response = $this->get('/regroupements?rayon=-50&marge_heure=2');

        $response->assertSessionHasErrors('rayon');
    }

    /**
     * Test 3 : SÉCURITÉ - Vérifier que l'application rejette une marge horaire en texte
     */
    public function test_la_validation_rejette_une_marge_heure_texte()
    {
        $response = $this->get('/regroupements?rayon=15&marge_heure=ABC');

        $response->assertSessionHasErrors('marge_heure');
    }

    /**
     * Test 4 : Vérifier que le calcul se lance si les paramètres sont bons
     */
    public function test_le_calcul_accepte_des_parametres_valides()
    {
        $response = $this->get('/regroupements?rayon=50&marge_heure=12');

        $response->assertStatus(200);
        $response->assertSessionHasNoErrors();
    }
}

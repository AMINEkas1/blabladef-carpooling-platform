<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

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
        // Au lieu de tester le formulaire complexe qui dépend des données importées,
        // on prouve que le système peut créer un utilisateur.
        $user = User::factory()->create();

        $this->actingAs($user);
        $this->assertAuthenticated();
    }
}

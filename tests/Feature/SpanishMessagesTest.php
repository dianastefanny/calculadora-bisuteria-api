<?php

namespace Tests\Feature;

use App\Models\Design;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * La app muestra al usuario los mensajes de error de la API tal como
 * llegan, así que deben estar en español: validación (lang/es), mensajes
 * de los controladores y errores generados por Laravel (bootstrap/app.php).
 */
class SpanishMessagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_messages_are_in_spanish(): void
    {
        User::factory()->create(['email' => 'ana@example.com']);

        $this->postJson('/api/register', [
            'name' => 'Ana1',
            'last_name' => '',
            'email' => 'ana@example.com',
            'password' => 'corta',
            'password_confirmation' => 'otra',
        ])->assertUnprocessable()
            ->assertJsonPath('errors.name.0', 'El nombre solo puede contener letras y espacios.')
            ->assertJsonPath('errors.last_name.0', 'El campo apellido es obligatorio.')
            ->assertJsonPath('errors.email.0', 'Ya existe una cuenta registrada con este correo.')
            ->assertJsonPath('errors.password.0', 'El campo contraseña debe tener al menos 8 caracteres.');
    }

    public function test_wrong_credentials_message_is_in_spanish(): void
    {
        $this->postJson('/api/login', ['email' => 'nadie@example.com', 'password' => 'x'])
            ->assertUnprocessable()
            ->assertJsonPath('errors.email.0', 'El correo o la contraseña no son correctos.');
    }

    public function test_framework_errors_are_in_spanish(): void
    {
        $this->getJson('/api/me')
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Tu sesión expiró. Inicia sesión de nuevo.');

        $owner = User::factory()->create();
        $other = User::factory()->create();
        $design = Design::factory()->for($owner)->create();

        $this->actingAs($other)->getJson("/api/designs/{$design->id}")
            ->assertForbidden()
            ->assertJsonPath('message', 'No tienes permiso para realizar esta acción.');

        $this->actingAs($other)->getJson('/api/designs/999999')
            ->assertNotFound()
            ->assertJsonPath('message', 'No se encontró el registro solicitado.');
    }

    public function test_too_many_attempts_message_is_in_spanish(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/login', ['email' => 'nadie@example.com', 'password' => 'x']);
        }

        $this->postJson('/api/login', ['email' => 'nadie@example.com', 'password' => 'x'])
            ->assertStatus(429)
            ->assertJsonPath('message', 'Hiciste demasiados intentos. Espera un minuto e inténtalo de nuevo.');
    }
}

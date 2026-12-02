<?php

namespace Tests\Feature;

use App\Models\Design;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Pruebas de la eliminación de cuenta (DELETE /api/me) y de la página
 * pública de la política de privacidad.
 */
class AccountDeletionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Crea un usuario por el registro real, para que tenga los catálogos por
     * defecto, y le agrega un diseño con foto y un código de recuperación.
     */
    private function userWithData(): array
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Ana',
            'last_name' => 'Pérez',
            'email' => 'ana@example.com',
            'password' => 'Secreta123!',
            'password_confirmation' => 'Secreta123!',
        ])->assertCreated();

        $user = User::findOrFail($response->json('user.id'));
        $token = $response->json('token');

        $design = Design::factory()->for($user)->create();
        $this->withToken($token)->postJson("/api/designs/{$design->id}/image", [
            'image' => UploadedFile::fake()->image('collar.png'),
        ])->assertOk();

        DB::table('password_reset_codes')->insert([
            'email' => $user->email,
            'code' => Hash::make('123456'),
            'expires_at' => now()->addMinutes(15),
        ]);

        return [$user, $token, $design->fresh()->image_path];
    }

    public function test_user_can_delete_account_with_all_data(): void
    {
        Storage::fake('public');
        [$user, $token, $imagePath] = $this->userWithData();

        $this->withToken($token)->deleteJson('/api/me', ['password' => 'Secreta123!'])
            ->assertOk();

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('designs', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('configurations', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('material_categories', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('benefits', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('personal_access_tokens', ['tokenable_id' => $user->id]);
        $this->assertDatabaseMissing('password_reset_codes', ['email' => $user->email]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_wrong_password_does_not_delete_account(): void
    {
        Storage::fake('public');
        [$user, $token, $imagePath] = $this->userWithData();

        $this->withToken($token)->deleteJson('/api/me', ['password' => 'Incorrecta1!'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('password');

        $this->assertDatabaseHas('users', ['id' => $user->id]);
        Storage::disk('public')->assertExists($imagePath);
    }

    public function test_deletion_requires_authentication(): void
    {
        $this->deleteJson('/api/me', ['password' => 'Secreta123!'])->assertUnauthorized();
    }

    public function test_privacy_policy_is_public(): void
    {
        $this->get('/privacidad')
            ->assertOk()
            ->assertSee('Política de privacidad de Cuenta Cuentas')
            ->assertSee('Eliminar tu cuenta');
    }
}

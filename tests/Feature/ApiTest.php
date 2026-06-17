<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Perfume;
use App\Models\Marca;
use App\Models\Categoria;
use App\Models\Resena;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    // --- AUTH ENDPOINT TESTS (3 tests) ---

    /**
     * Test successful login returns a token.
     */
    public function test_auth_login_success(): void
    {
        $user = User::factory()->create([
            'email' => 'api_user@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'api_user@example.com',
            'password' => 'secret123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'token',
                'token_type'
            ]);
    }

    /**
     * Test login fails with invalid credentials.
     */
    public function test_auth_login_failure_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'api_user@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'api_user@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Credenciales inválidas'
            ]);
    }

    /**
     * Test login validation errors.
     */
    public function test_auth_login_validation_error(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'not-an-email',
            'password' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'password']);
    }

    // --- PERFUMES ENDPOINT TESTS (3 tests) ---

    /**
     * Test accessing perfumes index without a token fails.
     */
    public function test_perfumes_index_unauthenticated(): void
    {
        $response = $this->getJson('/api/perfumes');

        $response->assertStatus(401);
    }

    /**
     * Test listing perfumes with a valid token.
     */
    public function test_perfumes_index_with_token_success(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test_token')->plainTextToken;

        // Create marcas, categories, perfumes and reviews
        $marca = Marca::factory()->create(['nombre' => 'Dior']);
        $categoria = Categoria::factory()->create(['nombre' => 'Amaderado']);

        $perfume = Perfume::factory()->create([
            'nombre' => 'Sauvage',
            'descripcion' => 'A great scent',
            'marca_id' => $marca->id,
            'categoria_id' => $categoria->id,
        ]);

        Resena::factory()->create([
            'user_id' => $user->id,
            'perfume_id' => $perfume->id,
            'calificacion' => 5,
            'duracion' => 8,
            'proyeccion' => 'Intenso',
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/perfumes');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment([
                'nombre' => 'Sauvage',
                'descripcion' => 'A great scent',
                'marca' => 'Dior',
                'familia olfativa' => 'Amaderado',
                'duracion' => 8.0,
                'proyeccion' => 'Intenso',
            ]);
    }

    /**
     * Test listing perfumes filtering by name.
     */
    public function test_perfumes_index_with_search_filter(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test_token')->plainTextToken;

        $marca = Marca::factory()->create(['nombre' => 'Dior']);
        $categoria = Categoria::factory()->create(['nombre' => 'Amaderado']);

        $perfume1 = Perfume::factory()->create([
            'nombre' => 'Sauvage',
            'marca_id' => $marca->id,
            'categoria_id' => $categoria->id,
        ]);

        $perfume2 = Perfume::factory()->create([
            'nombre' => 'Bleu de Chanel',
            'marca_id' => $marca->id,
            'categoria_id' => $categoria->id,
        ]);

        // Search for 'Sauvage'
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/perfumes?search=Sauvage');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment(['nombre' => 'Sauvage'])
            ->assertJsonMissing(['nombre' => 'Bleu de Chanel']);
    }
}

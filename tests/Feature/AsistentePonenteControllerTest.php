<?php

namespace Tests\Feature;

use App\Models\Asistente;
use App\Models\Ponente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AsistentePonenteControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_asistentes(): void
    {
        Asistente::create([
            'nombre' => 'Ana Torres',
            'email' => 'ana@example.com',
        ]);

        $response = $this->getJson('/api/asistentes');

        $response->assertStatus(200)
            ->assertJsonCount(1);
    }

    public function test_can_create_asistente(): void
    {
        $response = $this->postJson('/api/asistentes', [
            'nombre' => 'Carlos Ruiz',
            'email' => 'carlos@example.com',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('nombre', 'Carlos Ruiz');
    }

    public function test_can_update_asistente(): void
    {
        $asistente = Asistente::create([
            'nombre' => 'Laura',
            'email' => 'laura@example.com',
        ]);

        $response = $this->putJson('/api/asistentes/' . $asistente->id, [
            'nombre' => 'Laura Medina',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('nombre', 'Laura Medina');
    }

    public function test_can_delete_asistente(): void
    {
        $asistente = Asistente::create([
            'nombre' => 'Pedro',
            'email' => 'pedro@example.com',
        ]);

        $response = $this->deleteJson('/api/asistentes/' . $asistente->id);

        $response->assertNoContent();
    }

    public function test_create_asistente_returns_validation_error_for_invalid_data(): void
    {
        $response = $this->postJson('/api/asistentes', [
            'nombre' => '',
            'email' => 'not-an-email',
        ]);

        $response->assertStatus(422)
            ->assertJsonStructure(['message', 'errors']);
    }

    public function test_show_asistente_returns_not_found_for_missing_resource(): void
    {
        $response = $this->getJson('/api/asistentes/999999');

        $response->assertStatus(404)
            ->assertJson(['message' => 'Recurso no encontrado.']);
    }

    public function test_create_asistente_returns_validation_error_for_duplicate_email(): void
    {
        Asistente::create([
            'nombre' => 'Ana Torres',
            'email' => 'ana@example.com',
        ]);

        $response = $this->postJson('/api/asistentes', [
            'nombre' => 'Otra Ana',
            'email' => 'ana@example.com',
        ]);

        $response->assertStatus(422)
            ->assertJsonStructure(['message', 'errors']);
    }

    public function test_can_list_ponentes(): void
    {
        Ponente::create([
            'nombre' => 'Miguel Pérez',
            'biografia' => 'Desarrollador senior en Laravel.',
            'especialidad' => 'Laravel',
            'email' => 'miguel@example.com',
        ]);

        $response = $this->getJson('/api/ponentes');

        $response->assertStatus(200)
            ->assertJsonCount(1);
    }

    public function test_can_create_ponente(): void
    {
        $response = $this->postJson('/api/ponentes', [
            'nombre' => 'Sofía Gómez',
            'biografia' => 'Especialista en backend y APIs.',
            'especialidad' => 'PHP',
            'email' => 'sofia@example.com',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('nombre', 'Sofía Gómez');
    }

    public function test_can_update_ponente(): void
    {
        $ponente = Ponente::create([
            'nombre' => 'Julián',
            'biografia' => 'Frontend developer con experiencia en Vue.',
            'especialidad' => 'Vue',
            'email' => 'julian@example.com',
        ]);

        $response = $this->putJson('/api/ponentes/' . $ponente->id, [
            'especialidad' => 'React',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('especialidad', 'React');
    }

    public function test_can_delete_ponente(): void
    {
        $ponente = Ponente::create([
            'nombre' => 'Clara',
            'biografia' => 'Ingeniera de software centrada en Node.js.',
            'especialidad' => 'Node.js',
            'email' => 'clara@example.com',
        ]);

        $response = $this->deleteJson('/api/ponentes/' . $ponente->id);

        $response->assertNoContent();
    }

    public function test_create_ponente_returns_validation_error_for_invalid_data(): void
    {
        $response = $this->postJson('/api/ponentes', [
            'nombre' => '',
            'especialidad' => '',
            'email' => 'invalid-email',
        ]);

        $response->assertStatus(422)
            ->assertJsonStructure(['message', 'errors']);
    }

    public function test_show_ponente_returns_not_found_for_missing_resource(): void
    {
        $response = $this->getJson('/api/ponentes/999999');

        $response->assertStatus(404)
            ->assertJson(['message' => 'Recurso no encontrado.']);
    }

    public function test_create_ponente_returns_validation_error_for_duplicate_email(): void
    {
        Ponente::create([
            'nombre' => 'Miguel Pérez',
            'biografia' => 'Desarrollador senior en Laravel.',
            'especialidad' => 'Laravel',
            'email' => 'miguel@example.com',
        ]);

        $response = $this->postJson('/api/ponentes', [
            'nombre' => 'Otro Miguel',
            'biografia' => 'Desarrollador PHP.',
            'especialidad' => 'PHP',
            'email' => 'miguel@example.com',
        ]);

        $response->assertStatus(422)
            ->assertJsonStructure(['message', 'errors']);
    }
}

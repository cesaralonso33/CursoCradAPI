<?php

namespace Tests\Feature;

use App\Models\Asistente;
use App\Models\Evento;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventoControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_returns_validation_error_for_missing_fields(): void
    {
        $response = $this->postJson('/api/eventos', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['titulo', 'descripcion', 'fecha_hora', 'lugar']);
    }

    public function test_destroy_returns_no_content_when_event_is_deleted(): void
    {
        $evento = Evento::create([
            'titulo' => 'Taller de prueba',
            'descripcion' => 'Descripción de prueba',
            'fecha_hora' => now()->toDateTimeString(),
            'lugar' => 'Sala de pruebas',
        ]);

        $response = $this->deleteJson('/api/eventos/' . $evento->id);

        $response->assertNoContent();
    }

    public function test_can_list_eventos(): void
    {
        Evento::create([
            'titulo' => 'Evento 1',
            'descripcion' => 'Descripción del evento',
            'fecha_hora' => now()->toDateTimeString(),
            'lugar' => 'Auditorio',
        ]);

        $response = $this->getJson('/api/eventos');

        $response->assertStatus(200)
            ->assertJsonCount(1);
    }

    public function test_can_create_evento(): void
    {
        $response = $this->postJson('/api/eventos', [
            'titulo' => 'Evento nuevo',
            'descripcion' => 'Una descripción válida',
            'fecha_hora' => now()->toDateTimeString(),
            'lugar' => 'Sala principal',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('titulo', 'Evento nuevo');
    }

    public function test_can_update_evento(): void
    {
        $evento = Evento::create([
            'titulo' => 'Evento viejo',
            'descripcion' => 'Descripción antigua',
            'fecha_hora' => now()->toDateTimeString(),
            'lugar' => 'Sala 1',
        ]);

        $response = $this->putJson('/api/eventos/' . $evento->id, [
            'titulo' => 'Evento actualizado',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('titulo', 'Evento actualizado');
    }

    public function test_show_returns_evento_with_relations(): void
    {
        $evento = Evento::create([
            'titulo' => 'Evento con asistentes',
            'descripcion' => 'Detalle del evento',
            'fecha_hora' => now()->toDateTimeString(),
            'lugar' => 'Escenario',
        ]);

        $asistente = Asistente::create([
            'nombre' => 'Juan',
            'telefono' => '123456789',
            'email' => 'juan@example.com',
        ]);

        $evento->asistentes()->attach($asistente->id);

        $response = $this->getJson('/api/eventos/' . $evento->id);

        $response->assertStatus(200)
            ->assertJsonPath('id', $evento->id)
            ->assertJsonPath('asistentes.0.id', $asistente->id);
    }

    public function test_can_register_asistentes_to_evento(): void
    {
        $evento = Evento::create([
            'titulo' => 'Evento con registro',
            'descripcion' => 'Registro de asistentes',
            'fecha_hora' => now()->toDateTimeString(),
            'lugar' => 'Sala de conferencias',
        ]);

        $asistente = Asistente::create([
            'nombre' => 'Lucía',
            'telefono' => '987654321',
            'email' => 'lucia@example.com',
        ]);

        $response = $this->postJson('/api/eventos/' . $evento->id . '/registrar-asistentes', [
            'asistentes_ids' => [$asistente->id],
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('evento.asistentes.0.id', $asistente->id);
    }

    public function test_show_returns_not_found_for_missing_event(): void
    {
        $response = $this->getJson('/api/eventos/999999');

        $response->assertStatus(404);
        $response->assertJson([
            'message' => 'Recurso no encontrado.',
        ]);
    }
}

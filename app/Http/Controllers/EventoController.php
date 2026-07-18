<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EventoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $eventos = Evento::with(['ponentes', 'asistentes'])->get();
        return response()->json($eventos, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'titulo' => 'required|string|max:255',
                'descripcion' => 'required|string',
                'fecha_hora' => 'required|date',
                'lugar' => 'required|string|max:255',
            ]);
        } catch (ValidationException $exception) {
            return response()->json([
                'message' => 'Datos de entrada inválidos.',
                'errors' => $exception->errors(),
            ], 422);
        }

        $evento = Evento::create($validated);

        return response()->json($evento, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Evento $evento)
    {
        $evento->load(['ponentes', 'asistentes']);

        return response()->json($evento, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Evento $evento)
    {
        try {
            $validated = $request->validate([
                'titulo' => 'sometimes|string|max:255',
                'descripcion' => 'sometimes|string',
                'fecha_hora' => 'sometimes|date',
                'lugar' => 'sometimes|string|max:255',
            ]);
        } catch (ValidationException $exception) {
            return response()->json([
                'message' => 'Datos de entrada inválidos.',
                'errors' => $exception->errors(),
            ], 422);
        }

        $evento->update($validated);

        return response()->json($evento->fresh(), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Evento $evento)
    {
        $evento->delete();

        return response()->noContent();
    }
    public function registrarAsistentes(Request $request, Evento $evento)
    {
        try {
            $request->validate([
                'asistentes_ids' => 'required|array',
                'asistentes_ids.*' => 'exists:asistentes,id',
            ]);
        } catch (ValidationException $exception) {
            return response()->json([
                'message' => 'Datos de entrada inválidos.',
                'errors' => $exception->errors(),
            ], 422);
        }

        $evento->asistentes()->syncWithoutDetaching($request->asistentes_ids);

        return response()->json([
            'message' => 'Asistentes registrados con éxito',
            'evento' => $evento->load('asistentes'),
        ], 200);
    }
}

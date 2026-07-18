<?php

namespace App\Http\Controllers;

use App\Models\Asistente;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AsistenteController extends Controller
{
     /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $asistentes = Asistente::all();

        return response()->json($asistentes, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:255',
                'telefono' => 'nullable|string|max:255',
                'email' => 'required|email|unique:asistentes',
            ]);
        } catch (ValidationException $exception) {
            return response()->json([
                'message' => 'Datos de entrada inválidos.',
                'errors' => $exception->errors(),
            ], 422);
        }

        $Asistente = Asistente::create($validated);

        return response()->json($Asistente, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Asistente $Asistente)
    {
        return response()->json($Asistente, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Asistente $Asistente)
    {
        try {
            $validated = $request->validate([
                'nombre' => 'sometimes|string|max:255',
                'telefono' => 'nullable|string|max:255',
                'email' => 'sometimes|email|unique:asistentes,email,' . $Asistente->id,
            ]);
        } catch (ValidationException $exception) {
            return response()->json([
                'message' => 'Datos de entrada inválidos.',
                'errors' => $exception->errors(),
            ], 422);
        }

        $Asistente->update($validated);

        return response()->json($Asistente, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Asistente $Asistente)
    {
        $Asistente->delete();

        return response()->noContent();
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Ponente;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PonenteController extends Controller
{
        /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Ponente::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:255',
                'biografia' => 'required|string',
                'especialidad' => 'required|string',
                'email' => 'required|email|unique:ponentes',
            ]);
        } catch (ValidationException $exception) {
            return response()->json([
                'message' => 'Datos de entrada inválidos.',
                'errors' => $exception->errors(),
            ], 422);
        }

        $Ponente = Ponente::create($validated);

        return response()->json($Ponente, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Ponente $Ponente)
    {
        return response()->json($Ponente, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ponente $Ponente)
    {
        try {
            $validated = $request->validate([
                'nombre' => 'sometimes|string|max:255',
                'biografia' => 'sometimes|string',
                'especialidad' => 'sometimes|string',
                'email' => 'sometimes|email|unique:ponentes,email,' . $Ponente->id,
            ]);
        } catch (ValidationException $exception) {
            return response()->json([
                'message' => 'Datos de entrada inválidos.',
                'errors' => $exception->errors(),
            ], 422);
        }

        $Ponente->update($validated);

        return response()->json($Ponente, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ponente $Ponente)
    {
        $Ponente->delete();

        return response()->noContent();
    }
}
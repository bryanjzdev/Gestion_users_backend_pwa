<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Clases;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClasesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clases = Clases::with('profesor')->get();
        return response()->json($clases);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'id_profesor' => 'required|exists:usuarios,id',
            'tipo' => 'required|string|max:255',
            'lugares' => 'required|integer|min:1',
            'lugares_ocupados' => 'integer|min:0|lte:lugares', // No es obligatorio, pero si se envía, validarlo
            'lugares_disponibles' => 'required|integer|min:0|lte:lugares',
        ]);

        $clase = Clases::create($request->all());

        return response()->json([
            'message' => 'Clase creada exitosamente',
            'clase' => $clase
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $clase = Clases::with('profesor')->find($id);
        if (!$clase) {
            return response()->json(['message' => 'Clase no encontrada'], 404);
        }
        return response()->json($clase);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $clase = Clases::find($id);
        if (!$clase) {
            return response()->json(['message' => 'Clase no encontrada'], 404);
        }

        $request->validate([
            'fecha' => 'sometimes|required|date',
            'id_profesor' => 'sometimes|required|exists:usuarios,id',
            'tipo' => 'sometimes|required|string|max:255',
            'lugares' => 'sometimes|required|integer|min:1',
            'lugares_ocupados' => 'sometimes|integer|min:0|lte:lugares',
            'lugares_disponibles' => 'sometimes|required|integer|min:0|lte:lugares',
        ]);

        $clase->update($request->all());

        return response()->json([
            'message' => 'Clase actualizada exitosamente',
            'clase' => $clase
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $clase = Clases::find($id);
        if (!$clase) {
            return response()->json(['message' => 'Clase no encontrada'], 404);
        }
        $clase->delete();
        return response()->json(['message' => 'Clase eliminada exitosamente'], 200);
    }
}
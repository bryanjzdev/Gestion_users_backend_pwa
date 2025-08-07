<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MembershipController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $memberships = Membership::with('usuario')->get();
        return response()->json($memberships);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_usuario' => 'required|exists:usuarios,id',
            'clases_adquiridas' => 'required|integer|min:0',
            'clases_disponibles' => 'required|integer|min:0',
            'clases_ocupadas' => 'required|integer|min:0',
        ]);

        $membership = Membership::create($request->all());

        return response()->json([
            'message' => 'Membresía creada exitosamente',
            'membership' => $membership
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $membership = Membership::with('usuario')->find($id);
        if (!$membership) {
            return response()->json(['message' => 'Membresía no encontrada'], 404);
        }
        return response()->json($membership);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $membership = Membership::find($id);
        if (!$membership) {
            return response()->json(['message' => 'Membresía no encontrada'], 404);
        }

        $request->validate([
            'id_usuario' => 'sometimes|required|exists:usuarios,id',
            'clases_adquiridas' => 'sometimes|required|integer|min:0',
            'clases_disponibles' => 'sometimes|required|integer|min:0',
            'clases_ocupadas' => 'sometimes|required|integer|min:0',
        ]);

        $membership->update($request->all());

        return response()->json([
            'message' => 'Membresía actualizada exitosamente',
            'membership' => $membership
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $membership = Membership::find($id);
        if (!$membership) {
            return response()->json(['message' => 'Membresía no encontrada'], 404);
        }
        $membership->delete();
        return response()->json(['message' => 'Membresía eliminada exitosamente'], 200);
    }
}
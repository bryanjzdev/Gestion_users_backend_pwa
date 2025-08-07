<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $attendances = Attendance::with('clase', 'usuario', 'profesor', 'membresia')->get();
        return response()->json($attendances);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_clase' => 'required|exists:clases,id',
            'id_usuario' => 'required|exists:usuarios,id',
            'id_profesor' => 'required|exists:usuarios,id',
            'id_membresia' => 'nullable|exists:membresias,id',
        ]);

        $attendance = Attendance::create($request->all());

        return response()->json([
            'message' => 'Asistencia registrada exitosamente',
            'attendance' => $attendance
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $attendance = Attendance::with('clase', 'usuario', 'profesor', 'membresia')->find($id);
        if (!$attendance) {
            return response()->json(['message' => 'Asistencia no encontrada'], 404);
        }
        return response()->json($attendance);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $attendance = Attendance::find($id);
        if (!$attendance) {
            return response()->json(['message' => 'Asistencia no encontrada'], 404);
        }

        $request->validate([
            'id_clase' => 'sometimes|required|exists:clases,id',
            'id_usuario' => 'sometimes|required|exists:usuarios,id',
            'id_profesor' => 'sometimes|required|exists:usuarios,id',
            'id_membresia' => 'nullable|exists:membresias,id',
        ]);

        $attendance->update($request->all());

        return response()->json([
            'message' => 'Asistencia actualizada exitosamente',
            'attendance' => $attendance
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $attendance = Attendance::find($id);
        if (!$attendance) {
            return response()->json(['message' => 'Asistencia no encontrada'], 404);
        }
        $attendance->delete();
        return response()->json(['message' => 'Asistencia eliminada exitosamente'], 200);
    }
}
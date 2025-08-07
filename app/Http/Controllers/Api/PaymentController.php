<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments = Payment::with('usuario', 'membresia', 'clase')->get();
        return response()->json($payments);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_usuario' => 'required|exists:usuarios,id',
            'id_membresia' => 'required|exists:membresias,id',
            'id_clase' => 'nullable|exists:clases,id',
            'monto' => 'required|numeric|min:0',
            'fecha' => 'required|date',
        ]);

        $payment = Payment::create($request->all());

        return response()->json([
            'message' => 'Pago registrado exitosamente',
            'payment' => $payment
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $payment = Payment::with('usuario', 'membresia', 'clase')->find($id);
        if (!$payment) {
            return response()->json(['message' => 'Pago no encontrado'], 404);
        }
        return response()->json($payment);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $payment = Payment::find($id);
        if (!$payment) {
            return response()->json(['message' => 'Pago no encontrado'], 404);
        }

        $request->validate([
            'id_usuario' => 'sometimes|required|exists:usuarios,id',
            'id_membresia' => 'sometimes|required|exists:membresias,id',
            'id_clase' => 'nullable|exists:clases,id',
            'monto' => 'sometimes|required|numeric|min:0',
            'fecha' => 'sometimes|required|date',
        ]);

        $payment->update($request->all());

        return response()->json([
            'message' => 'Pago actualizado exitosamente',
            'payment' => $payment
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $payment = Payment::find($id);
        if (!$payment) {
            return response()->json(['message' => 'Pago no encontrado'], 404);
        }
        $payment->delete();
        return response()->json(['message' => 'Pago eliminado exitosamente'], 200);
    }
}
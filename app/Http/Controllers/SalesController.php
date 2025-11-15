<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Demo: números ficticios
        $salesToday = 1240.50;
        $transactions = 45;

        return view('sales', compact('salesToday','transactions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => ['nullable','integer','exists:clients,id'],
            'total' => ['required','numeric','min:0'],
            'items_count' => ['nullable','integer','min:0'],
        ]);

        $data['user_id'] = auth()->id();

        \App\Models\Sale::create($data);

        return redirect()->route('ventas.index')->with('success', 'Venta registrada correctamente.');
    }
}

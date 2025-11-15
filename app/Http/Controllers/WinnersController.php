<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WinnersController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Demo list of winners
        $winners = [
            ['name' => 'María Pérez', 'amount' => 150.00],
            ['name' => 'Juan López', 'amount' => 200.00],
            ['name' => 'Ana Ruiz', 'amount' => 75.50],
        ];
        return view('winners', compact('winners'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'bet_id' => ['nullable','integer','exists:bets,id'],
            'amount' => ['required','numeric','min:0'],
        ]);

        $winner = \App\Models\Winner::create([
            'bet_id' => $data['bet_id'] ?? null,
            'user_id' => auth()->id(),
            'amount' => $data['amount'],
            'paid' => false,
        ]);

        return redirect()->route('ganadores.index')->with('success', 'Ganador registrado (demo).');
    }
}

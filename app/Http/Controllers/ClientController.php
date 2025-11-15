<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required','string','max:255'],
            'last_name' => ['required','string','max:255'],
            'email' => ['required','email','max:255'],
            'phone' => ['nullable','string','max:50'],
            'birth_date' => ['nullable','date'],
            'address' => ['nullable','string'],
        ]);

        $data['user_id'] = Auth::id();

        Client::create($data);

        return redirect()->route('clientes.registrar.form')->with('status', 'Cliente registrado correctamente.');
    }

    public function index()
    {
        $clients = Client::where('user_id', Auth::id())->orderBy('created_at','desc')->paginate(15);
        return view('clients.index', compact('clients'));
    }

    public function edit(Client $client)
    {
        // permitir solo al usuario propietario
        if ($client->user_id !== Auth::id()) {
            abort(403);
        }

        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        if ($client->user_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'first_name' => ['required','string','max:255'],
            'last_name' => ['required','string','max:255'],
            'email' => ['required','email','max:255'],
            'phone' => ['nullable','string','max:50'],
            'birth_date' => ['nullable','date'],
            'address' => ['nullable','string'],
        ]);

        $client->update($data);

        return redirect()->route('clientes.index')->with('status', 'Cliente actualizado correctamente.');
    }

    public function destroy(Client $client)
    {
        if ($client->user_id !== Auth::id()) {
            abort(403);
        }

        $client->delete();
        return redirect()->route('clientes.index')->with('status', 'Cliente eliminado.');
    }
}

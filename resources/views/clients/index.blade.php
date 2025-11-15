@extends('layouts.app')

@section('title','Clientes')

@section('content')
    <h1 class="title">Mis Clientes</h1>

    @if(session('status'))
        <div class="alert success">{{ session('status') }}</div>
    @endif

    <div style="margin-bottom:1rem;display:flex;justify-content:flex-end">
        <a href="{{ route('clientes.registrar.form') }}" class="btn" style="width:auto;padding:0.5rem 0.9rem">Nuevo Cliente</a>
    </div>

    @if($clients->count())
        <table style="width:100%;border-collapse:collapse">
            <thead>
                <tr style="text-align:left;border-bottom:1px solid #e6e9ef">
                    <th style="padding:0.75rem">Nombre</th>
                    <th style="padding:0.75rem">Correo</th>
                    <th style="padding:0.75rem">Teléfono</th>
                    <th style="padding:0.75rem">Fecha de nacimiento</th>
                    <th style="padding:0.75rem">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clients as $client)
                    <tr style="border-bottom:1px solid #f3f4f6">
                        <td style="padding:0.75rem">{{ $client->first_name }} {{ $client->last_name }}</td>
                        <td style="padding:0.75rem">{{ $client->email }}</td>
                        <td style="padding:0.75rem">{{ $client->phone }}</td>
                        <td style="padding:0.75rem">{{ optional($client->birth_date)->format('Y-m-d') }}</td>
                        <td style="padding:0.75rem">
                            <a href="{{ route('clientes.editar.form', $client) }}" class="link" style="margin-right:0.5rem">Editar</a>
                            <form method="POST" action="{{ route('clientes.eliminar', $client) }}" style="display:inline" onsubmit="return confirm('¿Eliminar este cliente?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link" style="background:none;border:none;padding:0;color:var(--danger);cursor:pointer">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top:1rem">{{ $clients->links() }}</div>
    @else
        <p class="muted">No tienes clientes registrados.</p>
    @endif

@endsection

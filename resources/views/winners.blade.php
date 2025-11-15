@extends('layouts.app')

@section('content')
    <div style="display:flex;gap:1.5rem">
        <x-sidebar />
        <main style="flex:1">
            <h2>Ganadores</h2>
            <div style="background:#fff;padding:1rem;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.04)">
                <h4>Ganadores</h4>
                <ul>
                    @foreach($winners as $w)
                        <li>{{ $w['name'] }} — ${{ number_format($w['amount'],2) }}</li>
                    @endforeach
                </ul>

                <hr />
                <h4>Registrar ganador (demo)</h4>
                <form method="post" action="{{ route('ganadores.index') }}">
                    @csrf
                    <label>Apuesta (bet id):</label>
                    <input name="bet_id" type="number" />
                    <div style="margin-top:0.5rem">
                        <label>Monto:</label>
                        <input name="amount" type="number" step="0.01" />
                    </div>
                    <div style="margin-top:0.5rem">
                        <button type="submit">Registrar ganador</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
@endsection

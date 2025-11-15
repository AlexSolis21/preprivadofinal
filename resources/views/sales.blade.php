@extends('layouts.app')

@section('content')
    <div style="display:flex;gap:1.5rem">
        <x-sidebar />
        <main style="flex:1">
            <h2>Ventas</h2>
            <div style="background:#fff;padding:1rem;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.04)">
                    <p>Total ventas hoy: <strong>${{ number_format($salesToday,2) }}</strong></p>
                    <p>Transacciones: <strong>{{ $transactions }}</strong></p>

                    <hr />
                    <h4>Registrar venta</h4>
                    @if(session('success'))
                        <div style="padding:0.5rem;background:#e6ffed;border:1px solid #bdeac6;margin-bottom:0.5rem">{{ session('success') }}</div>
                    @endif
                    <form method="post" action="{{ route('ventas.store') }}">
                        @csrf
                        <label>Cliente (opcional):</label>
                        <select name="client_id">
                            <option value="">-- ninguno --</option>
                            @foreach(App\Models\Client::limit(50)->get() as $c)
                                <option value="{{ $c->id }}">{{ $c->first_name }} {{ $c->last_name }}</option>
                            @endforeach
                        </select>
                        <div style="margin-top:0.5rem">
                            <label>Total:</label>
                            <input type="number" step="0.01" name="total" required />
                        </div>
                        <div style="margin-top:0.5rem">
                            <label>Items count:</label>
                            <input type="number" name="items_count" />
                        </div>
                        <div style="margin-top:0.5rem">
                            <button class="btn btn-primary" type="submit">Guardar venta</button>
                        </div>
                    </form>
            </div>
        </main>
    </div>
@endsection

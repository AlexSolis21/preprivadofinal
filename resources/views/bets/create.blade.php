@extends('layouts.app')

@section('title','Registro de Apuestas')

@section('content')
    <div style="display:flex;gap:1.5rem">
        <aside style="width:220px;background:var(--brand);border-radius:8px;padding:1rem;color:white">
            <nav style="display:flex;flex-direction:column;gap:0.5rem">
                <div style="padding:0.5rem 0">Panel Principal</div>
                <div style="padding:0.5rem 0">Ventas</div>
                <div style="padding:0.5rem 0;background:rgba(255,255,255,0.08);border-radius:6px">Ganadores</div>
                <div style="padding:0.5rem 0">Ganadores</div>
            </nav>
        </aside>

        <section style="flex:1">
            <h1 class="title">Registro de Apuestas</h1>

            <form method="POST" action="{{ route('apuestas.registrar.store') }}" class="form" style="max-width:700px">
                @csrf

                <label class="label">Nombre
                    <input type="text" name="name" value="{{ old('name') }}" class="input" required placeholder="Juan Pérez">
                </label>

                <label class="label">Sorteo
                    <input type="text" name="sorteo" value="{{ old('sorteo') }}" class="input" placeholder="Sorteo">
                </label>

                <label class="label">Número Apostado
                    <input type="text" name="number" value="{{ old('number') }}" class="input" required placeholder="Número Apostado">
                </label>

                <label class="label">Monto
                    <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" class="input" required placeholder="Monto">
                </label>

                <div style="margin-top:1.5rem">
                    <button type="submit" class="btn" style="background:#b98534;border-radius:10px;padding:1rem 0;font-size:1.05rem">Generar Voucher</button>
                </div>
            </form>
        </section>
    </div>
@endsection

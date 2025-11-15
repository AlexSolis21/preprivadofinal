@extends('layouts.app')

@section('content')
    <div style="display:flex;gap:1.5rem">
        <x-sidebar />
        <main style="flex:1">
            <h2>Reportes</h2>
            <div style="background:#fff;padding:1rem;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.04)">
                <p>Resumen:</p>
                <ul>
                    <li>Ventas totales: ${{ number_format($reportSummary['total_sales'],2) }}</li>
                    <li>Apuestas totales: {{ $reportSummary['total_bets'] }}</li>
                </ul>
            </div>
        </main>
    </div>
@endsection

@extends('layouts.app')

@section('content')
<div class="dashboard-wrap" style="display:flex;gap:1.5rem;">
    <x-sidebar :items="$sidebarItems ?? null" />

    <main style="flex:1">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem">
            <h2 style="margin:0">Panel Principal</h2>
            <div style="display:flex;align-items:center;gap:1rem">
                <div style="background:#fff;padding:0.5rem 0.75rem;border-radius:999px;border:1px solid #eee">{{ auth()->user()->name }}</div>
            </div>
        </div>

        <section style="display:flex;gap:1rem;margin-bottom:1rem">
            <div style="flex:0 0 180px;background:#d9b35b;color:#fff;padding:1rem;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.03)">
                <div style="font-size:0.85rem;opacity:0.9">Clientes Registrados</div>
                <div style="font-size:1.5rem;font-weight:700">{{ $totalClients }}</div>
            </div>
            <div style="flex:0 0 180px;background:#d9b35b;color:#fff;padding:1rem;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.03)">
                <div style="font-size:0.85rem;opacity:0.9">Apuestas Creadas</div>
                <div style="font-size:1.5rem;font-weight:700">{{ $totalBets }}</div>
            </div>
            <div style="flex:0 0 180px;background:#d9b35b;color:#fff;padding:1rem;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.03)">
                <div style="font-size:0.85rem;opacity:0.9">Ganadores</div>
                <div style="font-size:1.5rem;font-weight:700">{{ $totalWinners }}</div>
            </div>
        </section>

        <section style="background:#fff;padding:1rem;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.04)">
            <h3 style="margin-top:0">Apuestas del Día</h3>
            <div id="chart" style="height:280px;display:flex;align-items:center;justify-content:center;color:#b88b3b"><!-- placeholder chart -->
                <svg viewBox="0 0 600 200" preserveAspectRatio="none" style="width:100%;height:100%">
                    <polyline fill="none" stroke="#d9b35b" stroke-width="4" points="0,160 100,110 200,140 300,60 400,120 500,90 600,40" />
                </svg>
            </div>
        </section>
    </main>
</div>

@endsection

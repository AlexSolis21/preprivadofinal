<?php

namespace App\Http\Controllers;

use App\Models\Bet;
use App\Models\Client;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $totalClients = Client::count();
        $totalBets = Bet::count();
        // Placeholder for winners — assuming 'winner' boolean not present, keep sample
        $totalWinners = 12; // TODO: calculate from model when implemented

        // Data for chart (simple sample series)
        $chart = [10, 35, 25, 45, 30, 40];

        // Example of passing dynamic sidebar items to the component
        $sidebarItems = [
            ['label' => 'Panel Principal', 'route' => 'panel.principal', 'icon' => '📊'],
            ['label' => 'Ventas', 'route' => 'ventas.index', 'icon' => '💰'],
            ['label' => 'Clientes', 'route' => 'clientes.index', 'icon' => '👥'],
            ['label' => 'Reportes', 'route' => 'reportes.index', 'icon' => '📈'],
            ['label' => 'Ganadores', 'route' => 'ganadores.index', 'icon' => '🏆'],
        ];

        return view('dashboard', compact('totalClients','totalBets','totalWinners','chart','sidebarItems'));
    }
}

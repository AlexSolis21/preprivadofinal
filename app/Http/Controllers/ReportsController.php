<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Demo data
        $reportSummary = [
            'total_sales' => 5320.75,
            'total_bets' => 320,
        ];

        return view('reports', compact('reportSummary'));
    }
}

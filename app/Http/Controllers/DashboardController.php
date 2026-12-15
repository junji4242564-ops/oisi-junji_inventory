<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;

class DashboardController extends Controller
{
    public function index()
    {
        $recentMovements = StockMovement::with(['item', 'user'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('dashboard', compact('recentMovements'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Figure;
use App\Models\Transaction;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Get authenticated user
        $token = $request->cookie('token');
        $user = JWTAuth::setToken($token)->authenticate();

        $totalFigures = Figure::count();
        $totalStock = Figure::sum('stock');
        $totalTransactions = Transaction::where('status', 'completed')->count();
        $totalRevenue = Transaction::where('status', 'completed')->sum('total_price');

        $recentTransactions = Transaction::with(['user', 'figure'])
            ->latest()
            ->take(5)
            ->get();

        $lowStockFigures = Figure::where('stock', '<=', 5)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalFigures',
            'totalStock',
            'totalTransactions',
            'totalRevenue',
            'recentTransactions',
            'lowStockFigures'
        ));
    }
}

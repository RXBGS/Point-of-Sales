<?php

namespace App\Http\Controllers;

use App\Models\PengeluaranModel;
use App\Models\PesananDetail;
use App\Models\PesananModel;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    // Hitung statistik utama
    $todayRevenue = PesananModel::whereDate('created_at', today())->sum('total_akhir');
    $todayOrders = PesananModel::whereDate('created_at', today())->count();
    $monthlyExpenses = PengeluaranModel::whereMonth('tanggal', now()->month)
                        ->whereYear('tanggal', now()->year)
                        ->sum('totalHarga');
    $monthlyRevenue = PesananModel::whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year)
                      ->sum('total_akhir');
    $grossProfit = $monthlyRevenue - $monthlyExpenses;

    // Data untuk grafik
    $revenueExpenseChart = $this->getRevenueExpenseChartData();

    // Data lainnya
    $recentOrders = PesananModel::latest()->take(5)->get();
    $recentExpenses = PengeluaranModel::with('barang')->latest()->take(5)->get();
    $topProducts = PesananDetail::selectRaw('nama_produk, sum(jumlah) as total_terjual')
                    ->groupBy('nama_produk')
                    ->orderByDesc('total_terjual')
                    ->take(5)
                    ->get();

    return view('layouts.dashboard', compact(
        'todayRevenue',
        'todayOrders',
        'monthlyExpenses',
        'grossProfit',
        'revenueExpenseChart',
        'recentOrders',
        'recentExpenses',
        'topProducts'
    ));
}

private function getRevenueExpenseChartData()
{
    $labels = [];
    $revenueData = [];
    $expenseData = [];

    for ($i = 29; $i >= 0; $i--) {
        $date = now()->subDays($i);
        $labels[] = $date->format('d M');

        $revenueData[] = PesananModel::whereDate('created_at', $date)
                          ->sum('total_akhir');

        $expenseData[] = PengeluaranModel::whereDate('tanggal', $date)
                          ->sum('totalHarga');
    }

    return [
        'labels' => $labels,
        'revenue' => $revenueData,
        'expense' => $expenseData
    ];
}
}

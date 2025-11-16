<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // $lastMonthTransactions = Transaction::where('createdAt', '>=', now()->subMonth())
        // ->where('createdAt', '<=', now()-> startOfMonth())
        // ->where('status', 'completed')
        // ->sum('amount');
        // ->get();


        $totalProducts = 105;
        $totalCategories = 12;
        $totalClicks = 1500;

        $dataDashboard = [
            'totalProducts' => $totalProducts,
            'totalCategories' => $totalCategories,
            'totalClicks' => $totalClicks,
        ];
        return view('dashboard', compact('dataDashboard'))
            ->with('totalProducts', $totalProducts)
            ->with('totalCategories', $totalCategories)
            ->with('totalClicks', $totalClicks);
    }
}

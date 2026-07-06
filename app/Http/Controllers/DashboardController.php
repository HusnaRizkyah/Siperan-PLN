<?php

namespace App\Http\Controllers;

use App\Models\Usulan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    public function index()
    {
        $totalUsulan = Usulan::count();

        $usulanStatusCounts = Usulan::query()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $usulanMonthlyCounts = Usulan::query()
            ->select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'), DB::raw('count(*) as total'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $recentUsulans = Usulan::with('user')->latest()->take(5)->get();

        return view('dashboard', [
            'totalUsulan' => $totalUsulan,
            'usulanStatusCounts' => $usulanStatusCounts,
            'recentUsulans' => $recentUsulans,
            'usulanMonthlyCounts' => $usulanMonthlyCounts,
        ]);
    }
}


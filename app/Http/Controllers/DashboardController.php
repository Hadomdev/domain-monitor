<?php

namespace App\Http\Controllers;

use App\Models\CheckLog;
use App\Models\Domain;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $domains = $request->user()
            ->domains()
            ->with(['settings', 'latestLog'])
            ->latest()
            ->get();

        $totalDomains = $domains->count();
        $upCount = $domains->where('last_status', 'up')->count();
        $downCount = $domains->where('last_status', 'down')->count();
        $unknownCount = $domains->whereNull('last_status')->count();

        $recentLogs = CheckLog::whereIn('domain_id', $domains->pluck('id'))
            ->with('domain')
            ->orderByDesc('checked_at')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'domains',
            'totalDomains',
            'upCount',
            'downCount',
            'unknownCount',
            'recentLogs'
        ));
    }
}

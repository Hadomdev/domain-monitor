<?php

namespace App\Http\Controllers;

use App\Models\CheckLog;
use App\Models\Domain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CheckLogController extends Controller
{
    public function index(Request $request, Domain $domain)
    {
        Gate::authorize('view', $domain);

        $logs = $domain->checkLogs()
            ->orderByDesc('checked_at')
            ->paginate(50);

        return view('domains.logs', compact('domain', 'logs'));
    }
}

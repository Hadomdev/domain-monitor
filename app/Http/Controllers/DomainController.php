<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use App\Services\DomainChecker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DomainController extends Controller
{
    public function index(Request $request)
    {
        $domains = $request->user()
            ->domains()
            ->with(['settings', 'latestLog'])
            ->latest()
            ->paginate(15);

        return view('domains.index', compact('domains'));
    }

    public function create()
    {
        return view('domains.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url|max:2048',
            'is_active' => 'boolean',
            'check_interval' => 'required|integer|min:1|max:1440',
            'request_timeout' => 'required|integer|min:1|max:60',
            'check_method' => 'required|in:GET,HEAD',
        ]);

        $domain = $request->user()->domains()->create([
            'name' => $validated['name'],
            'url' => $validated['url'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        $domain->settings()->create([
            'check_interval' => $validated['check_interval'],
            'request_timeout' => $validated['request_timeout'],
            'check_method' => $validated['check_method'],
        ]);

        return redirect()->route('domains.show', $domain)
            ->with('success', 'Domain added successfully.');
    }

    public function show(Domain $domain)
    {
        Gate::authorize('view', $domain);

        $domain->load('settings');

        $logs = $domain->checkLogs()
            ->orderByDesc('checked_at')
            ->paginate(20);

        $uptime = $this->calculateUptime($domain);

        return view('domains.show', compact('domain', 'logs', 'uptime'));
    }

    public function edit(Domain $domain)
    {
        Gate::authorize('update', $domain);

        $domain->load('settings');

        return view('domains.edit', compact('domain'));
    }

    public function update(Request $request, Domain $domain)
    {
        Gate::authorize('update', $domain);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url|max:2048',
            'is_active' => 'boolean',
            'check_interval' => 'required|integer|min:1|max:1440',
            'request_timeout' => 'required|integer|min:1|max:60',
            'check_method' => 'required|in:GET,HEAD',
        ]);

        $domain->update([
            'name' => $validated['name'],
            'url' => $validated['url'],
            'is_active' => $request->boolean('is_active', false),
        ]);

        $domain->settings()->updateOrCreate(
            ['domain_id' => $domain->id],
            [
                'check_interval' => $validated['check_interval'],
                'request_timeout' => $validated['request_timeout'],
                'check_method' => $validated['check_method'],
            ]
        );

        return redirect()->route('domains.show', $domain)
            ->with('success', 'Domain updated successfully.');
    }

    public function destroy(Domain $domain)
    {
        Gate::authorize('delete', $domain);

        $domain->delete();

        return redirect()->route('domains.index')
            ->with('success', 'Domain deleted successfully.');
    }

    public function checkNow(Domain $domain, DomainChecker $checker)
    {
        Gate::authorize('view', $domain);

        $domain->load('settings');
        $checker->check($domain);

        return redirect()->route('domains.show', $domain)
            ->with('success', 'Domain check completed.');
    }

    private function calculateUptime(Domain $domain): float
    {
        $total = $domain->checkLogs()->count();
        if ($total === 0) {
            return 0.0;
        }

        $up = $domain->checkLogs()->where('status', 'up')->count();
        return round(($up / $total) * 100, 2);
    }
}

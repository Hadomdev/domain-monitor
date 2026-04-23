<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
            <a href="{{ route('domains.create') }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                + Add Domain
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Stats --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <div class="text-3xl font-bold text-gray-800">{{ $totalDomains }}</div>
                    <div class="text-sm text-gray-500 mt-1">Total Domains</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <div class="text-3xl font-bold text-green-600">{{ $upCount }}</div>
                    <div class="text-sm text-gray-500 mt-1">Online</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <div class="text-3xl font-bold text-red-600">{{ $downCount }}</div>
                    <div class="text-sm text-gray-500 mt-1">Offline</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <div class="text-3xl font-bold text-gray-400">{{ $unknownCount }}</div>
                    <div class="text-sm text-gray-500 mt-1">Not checked</div>
                </div>
            </div>

            {{-- Domains list --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-700">Your Domains</h3>
                </div>
                @if ($domains->isEmpty())
                    <div class="p-12 text-center text-gray-400">
                        <p class="text-lg">No domains added yet.</p>
                        <a href="{{ route('domains.create') }}" class="mt-3 inline-block text-indigo-600 hover:underline">Add your first domain</a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Domain</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Check</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Response</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Interval</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($domains as $domain)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4">
                                            @if ($domain->last_status === 'up')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">● UP</span>
                                            @elseif ($domain->last_status === 'down')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">● DOWN</span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">● UNKNOWN</span>
                                            @endif
                                            @unless ($domain->is_active)
                                                <span class="ml-1 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-700">Paused</span>
                                            @endunless
                                        </td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('domains.show', $domain) }}" class="font-medium text-gray-900 hover:text-indigo-600">{{ $domain->name }}</a>
                                            <div class="text-xs text-gray-400">{{ $domain->url }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $domain->last_checked_at ? $domain->last_checked_at->diffForHumans() : '—' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            @if ($domain->latestLog)
                                                {{ $domain->latestLog->response_time ? $domain->latestLog->response_time . 's' : '—' }}
                                                @if ($domain->latestLog->response_code)
                                                    <span class="text-xs text-gray-400">({{ $domain->latestLog->response_code }})</span>
                                                @endif
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $domain->settings?->check_interval ?? 5 }} min
                                        </td>
                                        <td class="px-6 py-4 text-right text-sm">
                                            <a href="{{ route('domains.show', $domain) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">View</a>
                                            <a href="{{ route('domains.edit', $domain) }}" class="text-gray-600 hover:text-gray-900">Edit</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Recent logs --}}
            @if ($recentLogs->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-700">Recent Check Logs</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Domain</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Response</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($recentLogs as $log)
                                    <tr>
                                        <td class="px-6 py-3 text-sm text-gray-500 whitespace-nowrap">{{ $log->checked_at->format('d.m.Y H:i:s') }}</td>
                                        <td class="px-6 py-3 text-sm text-gray-700">
                                            <a href="{{ route('domains.show', $log->domain) }}" class="hover:text-indigo-600">{{ $log->domain->name }}</a>
                                        </td>
                                        <td class="px-6 py-3">
                                            @if ($log->isUp())
                                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">UP</span>
                                            @else
                                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">DOWN</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-3 text-sm text-gray-500">{{ $log->response_code ?? '—' }}</td>
                                        <td class="px-6 py-3 text-sm text-gray-500">{{ $log->response_time ? $log->response_time . 's' : '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>

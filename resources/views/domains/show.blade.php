<x-app-layout>
    <x-slot name="title">{{ $domain->name }}</x-slot>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('domains.index') }}" class="text-gray-400 hover:text-gray-600">Domains</a>
                <span class="text-gray-300">/</span>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $domain->name }}</h2>
                @if ($domain->last_status === 'up')
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">● UP</span>
                @elseif ($domain->last_status === 'down')
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">● DOWN</span>
                @else
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-500">● UNKNOWN</span>
                @endif
            </div>
            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('domains.check-now', $domain) }}">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center px-3 py-2 bg-white border border-gray-300 rounded-md font-medium text-xs text-gray-700 hover:bg-gray-50 transition">
                        Check Now
                    </button>
                </form>
                <a href="{{ route('domains.edit', $domain) }}"
                   class="inline-flex items-center px-3 py-2 bg-indigo-600 border border-transparent rounded-md font-medium text-xs text-white hover:bg-indigo-700 transition">
                    Edit
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4">{{ session('success') }}</div>
            @endif

            {{-- Domain info --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">URL</div>
                    <a href="{{ $domain->url }}" target="_blank" class="text-sm text-indigo-600 hover:underline break-all">{{ $domain->url }}</a>
                </div>
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">Uptime</div>
                    <div class="text-2xl font-bold {{ $uptime >= 95 ? 'text-green-600' : ($uptime >= 80 ? 'text-yellow-600' : 'text-red-600') }}">
                        {{ $uptime }}%
                    </div>
                </div>
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">Check Interval</div>
                    <div class="text-lg font-semibold text-gray-700">{{ $domain->settings?->check_interval ?? 5 }} min</div>
                    <div class="text-xs text-gray-400 mt-1">via {{ $domain->settings?->check_method ?? 'GET' }}</div>
                </div>
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">Last Checked</div>
                    <div class="text-sm text-gray-700">{{ $domain->last_checked_at ? $domain->last_checked_at->diffForHumans() : 'Never' }}</div>
                </div>
            </div>

            {{-- Check logs --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-700">Check History</h3>
                    <span class="text-sm text-gray-400">{{ $logs->total() }} records</span>
                </div>
                @if ($logs->isEmpty())
                    <div class="p-8 text-center text-gray-400">No checks performed yet.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">HTTP Code</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Response Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Error</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($logs as $log)
                                    <tr class="{{ $log->isUp() ? '' : 'bg-red-50' }}">
                                        <td class="px-6 py-3 text-sm text-gray-700 whitespace-nowrap">
                                            {{ $log->checked_at->format('d.m.Y H:i:s') }}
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
                                        <td class="px-6 py-3 text-sm text-red-600 max-w-xs truncate" title="{{ $log->error_message }}">
                                            {{ $log->error_message ?? '' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4">
                        {{ $logs->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>

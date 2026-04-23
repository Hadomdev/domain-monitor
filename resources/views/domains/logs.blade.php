<x-app-layout>
    <x-slot name="title">Logs — {{ $domain->name }}</x-slot>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('domains.index') }}" class="text-gray-400 hover:text-gray-600">Domains</a>
            <span class="text-gray-300">/</span>
            <a href="{{ route('domains.show', $domain) }}" class="text-gray-400 hover:text-gray-600">{{ $domain->name }}</a>
            <span class="text-gray-300">/</span>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">All Logs</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-700">Check History</h3>
                    <span class="text-sm text-gray-400">{{ $logs->total() }} total records</span>
                </div>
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
                            @forelse ($logs as $log)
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
                                    <td class="px-6 py-3 text-sm text-red-600">{{ $log->error_message ?? '' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-400">No logs yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

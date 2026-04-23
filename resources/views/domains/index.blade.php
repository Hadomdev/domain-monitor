<x-app-layout>
    <x-slot name="title">Domains</x-slot>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Domains</h2>
            <a href="{{ route('domains.create') }}"
               style="display:inline-flex;align-items:center;padding:8px 16px;background:#4f46e5;border-radius:6px;font-size:12px;font-weight:600;color:#fff;text-decoration:none;text-transform:uppercase;letter-spacing:.05em;">
                + Add Domain
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-800 rounded-lg p-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @if ($domains->isEmpty())
                    <div class="p-12 text-center text-gray-400">
                        <p class="text-lg">No domains added yet.</p>
                        <a href="{{ route('domains.create') }}" class="mt-3 inline-block text-indigo-600 hover:underline">Add your first domain</a>
                    </div>
                @else
                    <div class="overflow-x-auto pt-2">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Domain</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Method</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Interval</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Check</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($domains as $domain)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4">
                                            @if ($domain->last_status === 'up')
                                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">● UP</span>
                                            @elseif ($domain->last_status === 'down')
                                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">● DOWN</span>
                                            @else
                                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-500">● UNKNOWN</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('domains.show', $domain) }}" class="font-medium text-gray-900 hover:text-indigo-600">{{ $domain->name }}</a>
                                            <div class="text-xs text-gray-400">{{ $domain->url }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $domain->settings?->check_method ?? 'GET' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $domain->settings?->check_interval ?? 5 }} min</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $domain->last_checked_at ? $domain->last_checked_at->diffForHumans() : 'Never' }}
                                        </td>
                                        <td class="px-6 py-4 text-right text-sm space-x-3">
                                            <a href="{{ route('domains.show', $domain) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
                                            <a href="{{ route('domains.edit', $domain) }}" class="text-gray-600 hover:text-gray-900">Edit</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4">
                        {{ $domains->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

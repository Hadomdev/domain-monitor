<x-app-layout>
    <x-slot name="title">Edit {{ $domain->name }}</x-slot>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('domains.index') }}" class="text-gray-400 hover:text-gray-600">Domains</a>
            <span class="text-gray-300">/</span>
            <a href="{{ route('domains.show', $domain) }}" class="text-gray-400 hover:text-gray-600">{{ $domain->name }}</a>
            <span class="text-gray-300">/</span>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('domains.update', $domain) }}" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="name" value="Domain Name" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                            value="{{ old('name', $domain->name) }}" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="url" value="URL to Monitor" />
                        <x-text-input id="url" name="url" type="url" class="mt-1 block w-full"
                            value="{{ old('url', $domain->url) }}" required />
                        <x-input-error :messages="$errors->get('url')" class="mt-2" />
                    </div>

                    <div class="border-t pt-6">
                        <h3 class="text-sm font-semibold text-gray-700 mb-4">Check Settings</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="check_interval" value="Interval (minutes)" />
                                <x-text-input id="check_interval" name="check_interval" type="number"
                                    class="mt-1 block w-full" min="1" max="1440"
                                    value="{{ old('check_interval', $domain->settings?->check_interval ?? 5) }}" required />
                                <x-input-error :messages="$errors->get('check_interval')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="request_timeout" value="Timeout (seconds)" />
                                <x-text-input id="request_timeout" name="request_timeout" type="number"
                                    class="mt-1 block w-full" min="1" max="60"
                                    value="{{ old('request_timeout', $domain->settings?->request_timeout ?? 10) }}" required />
                                <x-input-error :messages="$errors->get('request_timeout')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="check_method" value="HTTP Method" />
                                <select id="check_method" name="check_method"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="GET" @selected(old('check_method', $domain->settings?->check_method ?? 'GET') === 'GET')>GET</option>
                                    <option value="HEAD" @selected(old('check_method', $domain->settings?->check_method) === 'HEAD')>HEAD</option>
                                </select>
                                <x-input-error :messages="$errors->get('check_method')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <input id="is_active" name="is_active" type="checkbox" value="1"
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                            @checked(old('is_active', $domain->is_active)) />
                        <x-input-label for="is_active" value="Enable monitoring" />
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <div class="flex items-center gap-4">
                            <a href="{{ route('domains.show', $domain) }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
                            <x-primary-button>Save Changes</x-primary-button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Delete form is OUTSIDE the edit form --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-sm font-semibold text-gray-700 mb-1">Danger Zone</h3>
                <p class="text-sm text-gray-500 mb-4">This will permanently delete the domain and all its check history.</p>
                <form method="POST" action="{{ route('domains.destroy', $domain) }}"
                      onsubmit="return confirm('Delete this domain and all its logs?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 transition">
                        Delete Domain
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>

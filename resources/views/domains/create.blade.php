<x-app-layout>
    <x-slot name="title">Add Domain</x-slot>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('domains.index') }}" class="text-gray-400 hover:text-gray-600">Domains</a>
            <span class="text-gray-300">/</span>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Add Domain</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('domains.store') }}" class="p-6 space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="name" value="Domain Name" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                            placeholder="My Website" value="{{ old('name') }}" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="url" value="URL to Monitor" />
                        <x-text-input id="url" name="url" type="url" class="mt-1 block w-full"
                            placeholder="https://example.com" value="{{ old('url') }}" required />
                        <x-input-error :messages="$errors->get('url')" class="mt-2" />
                    </div>

                    <div class="border-t pt-6">
                        <h3 class="text-sm font-semibold text-gray-700 mb-4">Check Settings</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="check_interval" value="Interval (minutes)" />
                                <x-text-input id="check_interval" name="check_interval" type="number"
                                    class="mt-1 block w-full" min="1" max="1440"
                                    value="{{ old('check_interval', 5) }}" required />
                                <x-input-error :messages="$errors->get('check_interval')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="request_timeout" value="Timeout (seconds)" />
                                <x-text-input id="request_timeout" name="request_timeout" type="number"
                                    class="mt-1 block w-full" min="1" max="60"
                                    value="{{ old('request_timeout', 10) }}" required />
                                <x-input-error :messages="$errors->get('request_timeout')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="check_method" value="HTTP Method" />
                                <select id="check_method" name="check_method"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="GET" @selected(old('check_method', 'GET') === 'GET')>GET</option>
                                    <option value="HEAD" @selected(old('check_method') === 'HEAD')>HEAD</option>
                                </select>
                                <x-input-error :messages="$errors->get('check_method')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <input id="is_active" name="is_active" type="checkbox" value="1"
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                            @checked(old('is_active', true)) />
                        <x-input-label for="is_active" value="Enable monitoring" class="mb-0" />
                    </div>

                    <div class="flex items-center justify-end gap-4">
                        <a href="{{ route('domains.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
                        <x-primary-button>Add Domain</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

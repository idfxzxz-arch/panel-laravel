<x-layouts.admin>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('websites.index') }}" class="p-2 -ml-2 text-gray-500 hover:text-gray-900 rounded-lg hover:bg-gray-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="font-display text-2xl font-bold text-gray-900 tracking-tight">Create Website</h1>
                <p class="text-xs text-gray-500 mt-1">Deploy a new website onto your server.</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <form action="{{ route('websites.store') }}" method="POST" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            @csrf
            
            <div class="p-6 sm:p-8 space-y-6">
                <!-- Project Name -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-900 mb-1.5">Project Name</label>
                    <p class="text-xs text-gray-500 mb-3">A recognizable name for this project (e.g. Acme Corp App)</p>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors">
                    @error('name')<p class="mt-2 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>

                <!-- Domain -->
                <div>
                    <label for="domain" class="block text-sm font-semibold text-gray-900 mb-1.5">Primary Domain</label>
                    <p class="text-xs text-gray-500 mb-3">The main domain for this website (e.g. acme.com)</p>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        </div>
                        <input type="text" name="domain" id="domain" value="{{ old('domain') }}" placeholder="example.com" required
                               class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors">
                    </div>
                    @error('domain')<p class="mt-2 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>

                <!-- Server Selection -->
                <div>
                    <label for="server_id" class="block text-sm font-semibold text-gray-900 mb-1.5">Target Server</label>
                    <p class="text-xs text-gray-500 mb-3">Select which server will host this website.</p>
                    <select name="server_id" id="server_id" required
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors">
                        @foreach($servers as $server)
                            <option value="{{ $server->id }}">{{ $server->hostname }} ({{ $server->ip_address }})</option>
                        @endforeach
                    </select>
                    @error('server_id')<p class="mt-2 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>

                <!-- PHP Version -->
                <div>
                    <label for="php_version" class="block text-sm font-semibold text-gray-900 mb-1.5">PHP Version</label>
                    <p class="text-xs text-gray-500 mb-3">Select the PHP runtime for this website.</p>
                    <select name="php_version" id="php_version" 
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors">
                        <option value="8.3">PHP 8.3</option>
                        <option value="8.2" selected>PHP 8.2 (Recommended)</option>
                        <option value="8.1">PHP 8.1</option>
                        <option value="8.0">PHP 8.0</option>
                    </select>
                    @error('php_version')<p class="mt-2 text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>
            
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">
                <a href="{{ route('websites.index') }}" class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:text-gray-900 hover:bg-gray-200/50 rounded-xl transition-colors">
                    Cancel
                </a>
                <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-500 rounded-xl shadow-lg shadow-blue-600/30 transition-all hover:-translate-y-0.5">
                    Deploy Website
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>

<x-layouts.admin>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('websites.index') }}" class="p-2 -ml-2 text-slate-500 hover:text-white rounded-lg hover:bg-slate-800/40 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-white tracking-tight">Create Website</h1>
                <p class="text-sm text-slate-500 mt-0.5">Deploy a new website onto your server.</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <form action="{{ route('websites.store') }}" method="POST" class="bg-[#0E1525] border border-slate-800/50 rounded-xl overflow-hidden">
            @csrf
            
            <div class="p-6 sm:p-8 space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-1.5">Project Name</label>
                    <p class="text-xs text-slate-500 mb-3">A recognizable name (e.g. Acme Corp App)</p>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-2.5 bg-[#0A0F1C] border border-slate-800/60 text-sm text-slate-200 rounded-lg focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/20 transition-all placeholder-slate-600"
                           placeholder="My Awesome Website">
                    @error('name')<p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="domain" class="block text-sm font-medium text-slate-300 mb-1.5">Primary Domain</label>
                    <p class="text-xs text-slate-500 mb-3">The main domain (e.g. acme.com)</p>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        </div>
                        <input type="text" name="domain" id="domain" value="{{ old('domain') }}" placeholder="example.com" required
                               class="w-full pl-10 pr-4 py-2.5 bg-[#0A0F1C] border border-slate-800/60 text-sm text-slate-200 rounded-lg focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/20 transition-all placeholder-slate-600">
                    </div>
                    @error('domain')<p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="server_id" class="block text-sm font-medium text-slate-300 mb-1.5">Target Server</label>
                    <select name="server_id" id="server_id" required
                            class="w-full px-4 py-2.5 bg-[#0A0F1C] border border-slate-800/60 text-sm text-slate-200 rounded-lg focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/20 transition-all">
                        @foreach($servers as $server)
                            <option value="{{ $server->id }}">{{ $server->hostname }} ({{ $server->ip_address }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="php_version" class="block text-sm font-medium text-slate-300 mb-1.5">PHP Version</label>
                    <select name="php_version" id="php_version" 
                            class="w-full px-4 py-2.5 bg-[#0A0F1C] border border-slate-800/60 text-sm text-slate-200 rounded-lg focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/20 transition-all">
                        <option value="8.3">PHP 8.3</option>
                        <option value="8.2" selected>PHP 8.2 (Recommended)</option>
                        <option value="8.1">PHP 8.1</option>
                    </select>
                </div>
            </div>
            
            <div class="px-6 sm:px-8 py-4 border-t border-slate-800/40 flex justify-end gap-3">
                <a href="{{ route('websites.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-400 hover:text-slate-200 rounded-lg transition-colors">
                    Cancel
                </a>
                <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 rounded-lg shadow-lg shadow-blue-600/20 transition-all active:scale-[0.97]">
                    Deploy Website
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>

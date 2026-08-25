<x-layouts.admin>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 w-full">
            <div class="flex items-center gap-4">
                <a href="{{ route('websites.index') }}" class="p-2 -ml-2 text-gray-500 hover:text-gray-900 rounded-lg hover:bg-gray-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <div>
                    <h1 class="font-display text-2xl font-bold text-gray-900 tracking-tight">{{ $website->domain }}</h1>
                    <p class="text-xs text-gray-500 mt-1">{{ $website->name }} &bull; PHP {{ $website->php_version ?: '8.2' }}</p>
                </div>
            </div>
            
            <div class="flex items-center gap-2">
                <a href="http://{{ $website->domain }}" target="_blank" class="px-4 py-2 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Visit Site
                </a>
            </div>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-2xl flex items-center gap-3">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl flex items-center gap-3">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="text-sm font-medium">{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Sidebar Management (Actions) -->
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Quick Actions</h3>
                </div>
                <div class="p-4 space-y-3">
                    <!-- Deploy Button -->
                    <form action="{{ route('websites.deploy', $website) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-between px-4 py-3 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-xl font-medium transition-colors">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                Deploy Now
                            </div>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </form>
                    
                    <!-- Issue SSL Button -->
                    <form action="{{ route('websites.ssl', $website) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-between px-4 py-3 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-xl font-medium transition-colors" {{ $website->ssl_enabled ? 'disabled' : '' }}>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                {{ $website->ssl_enabled ? 'SSL Active' : 'Issue Let\'s Encrypt SSL' }}
                            </div>
                            @if(!$website->ssl_enabled)
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            @endif
                        </button>
                    </form>

                    <!-- Backup Button -->
                    <form action="{{ route('websites.backup', $website) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-between px-4 py-3 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-xl font-medium transition-colors">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                Create Backup
                            </div>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Status & Info -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4">Status & Info</h3>
                <ul class="space-y-4">
                    <li class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Status</span>
                        @if($website->status === 'Active')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> {{ $website->status }}
                            </span>
                        @endif
                    </li>
                    <li class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Path</span>
                        <span class="text-[11px] font-mono text-gray-900 bg-gray-100 px-2 py-1 rounded">{{ $website->root_path }}</span>
                    </li>
                    <li class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Server</span>
                        <span class="text-sm font-medium text-gray-900">{{ $website->server->hostname }}</span>
                    </li>
                </ul>
            </div>
            
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm border-t-4 border-t-red-500">
                <h3 class="text-sm font-bold text-red-600 uppercase tracking-wider mb-4">Danger Zone</h3>
                <p class="text-xs text-gray-500 mb-4">Permanently remove this website and all associated files and databases.</p>
                <form action="{{ route('websites.destroy', $website) }}" method="POST" onsubmit="return confirm('WARNING: This action is irreversible. Delete website?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2 text-sm font-semibold text-red-600 bg-red-50 hover:bg-red-100 border border-red-200 rounded-xl transition-colors">
                        Delete Website
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Management Area -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Domains -->
            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
                <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-gray-900">Domains</h3>
                        <p class="text-xs text-gray-500 mt-1">Manage domains and subdomains.</p>
                    </div>
                    <!-- Trigger for Add Domain Modal -->
                    <button class="px-3 py-1.5 text-sm font-semibold text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">
                        Add Domain
                    </button>
                </div>
                <div class="p-6">
                    <div class="border border-gray-200 rounded-xl divide-y divide-gray-200">
                        @foreach($website->domains as $domain)
                            <div class="flex items-center justify-between p-4 {{ $domain->type === 'Primary Domain' ? 'bg-gray-50' : 'bg-white' }}">
                                <div>
                                    <span class="text-sm font-semibold text-gray-900">{{ $domain->domain }}</span>
                                    @if($domain->type === 'Primary Domain')
                                        <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-blue-100 text-blue-800">Primary</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-4">
                                    <span class="text-xs {{ $domain->ssl_status === 'Valid' ? 'text-emerald-600' : 'text-gray-400' }}">
                                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        {{ $domain->ssl_status }}
                                    </span>
                                    @if($domain->type !== 'Primary Domain')
                                        <!-- Note: Delete domain functionality would go here -->
                                        <button class="text-gray-400 hover:text-red-500 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Application Settings -->
            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
                <div class="px-6 py-5 border-b border-gray-200 flex items-center gap-3">
                    <div class="p-2 bg-gray-100 rounded-lg">
                        <svg class="w-5 h-5 text-gray-700" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-gray-900">Application Source</h3>
                        <p class="text-xs text-gray-500 mt-1">Configure where the application code comes from.</p>
                    </div>
                </div>
                <div class="p-6">
                    <form action="{{ route('websites.update', $website) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="name" value="{{ $website->name }}">
                        <input type="hidden" name="status" value="{{ $website->status }}">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Git Repository (Optional)</label>
                                <input type="text" name="repository" value="{{ $website->repository }}" placeholder="username/repo" class="w-full px-3 py-2 bg-gray-50 border border-gray-300 text-sm text-gray-900 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Branch</label>
                                <input type="text" name="branch" value="{{ $website->branch ?: 'main' }}" class="w-full px-3 py-2 bg-gray-50 border border-gray-300 text-sm text-gray-900 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-500 rounded-xl transition-colors shadow-sm">Save Repository Settings</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Database Management -->
            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
                <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-purple-100 rounded-lg">
                            <svg class="w-5 h-5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-gray-900">Databases</h3>
                            <p class="text-xs text-gray-500 mt-1">Manage MySQL databases and users.</p>
                        </div>
                    </div>
                </div>
                
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Create Database Form -->
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                            <h4 class="text-sm font-semibold text-gray-900 mb-3">Create New Database</h4>
                            <form action="{{ route('databases.store', $website) }}" method="POST" class="space-y-3">
                                @csrf
                                <div>
                                    <div class="flex items-center">
                                        <span class="px-3 py-2 bg-gray-200 border border-r-0 border-gray-300 rounded-l-lg text-xs text-gray-600 font-mono">{{ str_replace(['-', '.'], '_', $website->slug) }}_</span>
                                        <input type="text" name="name" placeholder="dbname" required class="flex-1 px-3 py-2 bg-white border border-gray-300 text-sm text-gray-900 rounded-r-lg focus:ring-purple-500 focus:border-purple-500">
                                    </div>
                                </div>
                                <button type="submit" class="w-full px-4 py-2 text-sm font-semibold text-white bg-purple-600 hover:bg-purple-500 rounded-lg transition-colors">Create Database</button>
                            </form>
                        </div>

                        <!-- Create User Form -->
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                            <h4 class="text-sm font-semibold text-gray-900 mb-3">Create Database User</h4>
                            <form action="{{ route('database-users.store', $website) }}" method="POST" class="space-y-3">
                                @csrf
                                <div>
                                    <select name="database_id" required class="w-full px-3 py-2 bg-white border border-gray-300 text-sm text-gray-900 rounded-lg focus:ring-purple-500 focus:border-purple-500 mb-2">
                                        <option value="">Select Target Database...</option>
                                        @foreach($website->databases as $db)
                                            <option value="{{ $db->id }}">{{ $db->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="flex items-center">
                                        <span class="px-3 py-2 bg-gray-200 border border-r-0 border-gray-300 rounded-l-lg text-xs text-gray-600 font-mono">{{ str_replace(['-', '.'], '_', $website->slug) }}_</span>
                                        <input type="text" name="username" placeholder="user" required class="flex-1 px-3 py-2 bg-white border border-gray-300 text-sm text-gray-900 rounded-r-lg focus:ring-purple-500 focus:border-purple-500">
                                    </div>
                                </div>
                                <button type="submit" class="w-full px-4 py-2 text-sm font-semibold text-white bg-purple-600 hover:bg-purple-500 rounded-lg transition-colors">Create & Link User</button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Databases List -->
                    @if($website->databases->count() > 0)
                        <div class="mt-4 border border-gray-200 rounded-xl overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200 text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left font-semibold text-gray-600">Database Name</th>
                                        <th class="px-4 py-2 text-left font-semibold text-gray-600">Linked Users</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @foreach($website->databases as $db)
                                        <tr>
                                            <td class="px-4 py-3 font-mono text-gray-900">{{ $db->name }}</td>
                                            <td class="px-4 py-3">
                                                @forelse($db->users as $user)
                                                    <span class="inline-block px-2 py-1 bg-gray-100 rounded text-xs font-mono text-gray-600">{{ $user->username }}</span>
                                                @empty
                                                    <span class="text-xs text-gray-400">No users</span>
                                                @endforelse
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-layouts.admin>

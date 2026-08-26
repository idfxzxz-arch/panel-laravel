<x-layouts.admin>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 w-full">
            <div class="flex items-center gap-4">
                <a href="{{ route('websites.index') }}" class="p-2 -ml-2 text-slate-500 hover:text-white rounded-lg hover:bg-slate-800/40 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <div>
                    <div class="flex items-center gap-2.5">
                        <h1 class="text-2xl font-bold text-white tracking-tight">{{ $website->domain }}</h1>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium {{ $website->status === 'Active' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-red-500/10 text-red-400' }}">
                            <span class="w-1 h-1 rounded-full {{ $website->status === 'Active' ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
                            {{ $website->status }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-500 mt-0.5">{{ $website->name }} · PHP {{ $website->php_version ?: '8.2' }} · {{ $website->server->hostname }}</p>
                </div>
            </div>
            
            <a href="http://{{ $website->domain }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-400 hover:text-white bg-slate-800/30 hover:bg-slate-800/60 border border-slate-700/40 rounded-lg transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Visit Site
            </a>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-6 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-3 rounded-xl flex items-center gap-3 animate-fade-in-up">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-xl flex items-center gap-3 animate-fade-in-up">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="text-sm font-medium">{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-5">
            
            <!-- Quick Actions -->
            <div class="bg-[#0E1525] border border-slate-800/50 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-800/40">
                    <h3 class="text-[13px] font-semibold text-slate-300 uppercase tracking-wider">Quick Actions</h3>
                </div>
                <div class="p-2.5 space-y-1">
                    <form action="{{ route('websites.deploy', $website) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-blue-500/8 text-slate-400 hover:text-blue-400 transition-all group text-left">
                            <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center group-hover:bg-blue-500/20 transition-colors flex-shrink-0">
                                <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <div>
                                <div class="text-[13px] font-medium text-slate-300 group-hover:text-white transition-colors">Deploy Now</div>
                                <div class="text-[11px] text-slate-600">Pull latest & rebuild</div>
                            </div>
                        </button>
                    </form>
                    
                    <form action="{{ route('websites.ssl', $website) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-emerald-500/8 text-slate-400 hover:text-emerald-400 transition-all group text-left" {{ $website->ssl_enabled ? 'disabled' : '' }}>
                            <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center group-hover:bg-emerald-500/20 transition-colors flex-shrink-0">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <div>
                                <div class="text-[13px] font-medium text-slate-300 group-hover:text-white transition-colors">{{ $website->ssl_enabled ? 'SSL Active' : 'Issue SSL' }}</div>
                                <div class="text-[11px] text-slate-600">Let's Encrypt certificate</div>
                            </div>
                        </button>
                    </form>

                    <form action="{{ route('websites.backup', $website) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-violet-500/8 text-slate-400 hover:text-violet-400 transition-all group text-left">
                            <div class="w-8 h-8 rounded-lg bg-violet-500/10 flex items-center justify-center group-hover:bg-violet-500/20 transition-colors flex-shrink-0">
                                <svg class="w-4 h-4 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            </div>
                            <div>
                                <div class="text-[13px] font-medium text-slate-300 group-hover:text-white transition-colors">Create Backup</div>
                                <div class="text-[11px] text-slate-600">Archive website files</div>
                            </div>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Info Card -->
            <div class="bg-[#0E1525] border border-slate-800/50 rounded-xl p-5">
                <h3 class="text-[13px] font-semibold text-slate-300 uppercase tracking-wider mb-4">Details</h3>
                <ul class="space-y-3.5">
                    <li class="flex items-center justify-between">
                        <span class="text-[13px] text-slate-500">Root Path</span>
                        <span class="text-[11px] font-mono text-slate-400 bg-slate-800/40 px-2 py-0.5 rounded max-w-[180px] truncate">{{ $website->root_path }}</span>
                    </li>
                    <li class="flex items-center justify-between">
                        <span class="text-[13px] text-slate-500">Server</span>
                        <span class="text-[13px] font-medium text-slate-300">{{ $website->server->hostname }}</span>
                    </li>
                    <li class="flex items-center justify-between">
                        <span class="text-[13px] text-slate-500">Created</span>
                        <span class="text-[13px] text-slate-400">{{ $website->created_at->format('M d, Y') }}</span>
                    </li>
                </ul>
            </div>
            
            <!-- Danger Zone -->
            <div class="bg-[#0E1525] border border-red-500/15 rounded-xl p-5">
                <h3 class="text-[13px] font-semibold text-red-400/80 uppercase tracking-wider mb-2">Danger Zone</h3>
                <p class="text-[12px] text-slate-500 mb-4">Permanently remove this website and all associated files.</p>
                <form action="{{ route('websites.destroy', $website) }}" method="POST" onsubmit="return confirm('WARNING: This action is irreversible. Delete website?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2 text-[13px] font-medium text-red-400/80 bg-red-500/8 hover:bg-red-500/15 border border-red-500/15 rounded-lg transition-colors">
                        Delete Website
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Area -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Domains -->
            <div class="bg-[#0E1525] border border-slate-800/50 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-800/40 flex items-center justify-between">
                    <div>
                        <h3 class="text-[15px] font-semibold text-slate-200">Domains</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5">Manage domains and subdomains.</p>
                    </div>
                    <button class="px-3 py-1.5 text-[12px] font-medium text-blue-400 bg-blue-500/8 hover:bg-blue-500/15 border border-blue-500/15 rounded-lg transition-colors">
                        Add Domain
                    </button>
                </div>
                <div class="divide-y divide-slate-800/30">
                    @foreach($website->domains as $domain)
                        <div class="flex items-center justify-between px-5 py-3.5">
                            <div class="flex items-center gap-2">
                                <span class="text-[13px] font-medium text-slate-200">{{ $domain->domain }}</span>
                                @if($domain->type === 'Primary Domain')
                                    <span class="text-[10px] font-semibold text-blue-400 bg-blue-500/10 px-1.5 py-0.5 rounded">Primary</span>
                                @endif
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center gap-1 text-[12px] font-medium {{ $domain->ssl_status === 'Valid' ? 'text-emerald-400' : 'text-slate-600' }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    {{ $domain->ssl_status }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Git Source -->
            <div class="bg-[#0E1525] border border-slate-800/50 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-800/40 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-slate-800/40 flex items-center justify-center">
                        <svg class="w-4 h-4 text-slate-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-[15px] font-semibold text-slate-200">Application Source</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5">Configure deployment source.</p>
                    </div>
                </div>
                <div class="p-5">
                    <form action="{{ route('websites.update', $website) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="name" value="{{ $website->name }}">
                        <input type="hidden" name="status" value="{{ $website->status }}">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[12px] font-medium text-slate-400 mb-1.5">Repository</label>
                                <input type="text" name="repository" value="{{ $website->repository }}" placeholder="username/repo"
                                       class="w-full px-3 py-2 bg-[#0A0F1C] border border-slate-800/60 text-sm text-slate-200 rounded-lg focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/20 transition-all placeholder-slate-600">
                            </div>
                            <div>
                                <label class="block text-[12px] font-medium text-slate-400 mb-1.5">Branch</label>
                                <input type="text" name="branch" value="{{ $website->branch ?: 'main' }}"
                                       class="w-full px-3 py-2 bg-[#0A0F1C] border border-slate-800/60 text-sm text-slate-200 rounded-lg focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/20 transition-all placeholder-slate-600">
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="px-4 py-2 text-[13px] font-semibold text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 rounded-lg shadow-sm transition-all active:scale-[0.97]">Save Settings</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Database Management -->
            <div class="bg-[#0E1525] border border-slate-800/50 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-800/40 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-violet-500/10 flex items-center justify-center">
                        <svg class="w-4 h-4 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                    </div>
                    <div>
                        <h3 class="text-[15px] font-semibold text-slate-200">Databases</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5">Manage MySQL databases and users.</p>
                    </div>
                </div>
                
                <div class="p-5 space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Create Database -->
                        <div class="bg-[#0A0F1C] p-4 rounded-lg border border-slate-800/40">
                            <h4 class="text-[13px] font-semibold text-slate-300 mb-3">New Database</h4>
                            <form action="{{ route('databases.store', $website) }}" method="POST" class="space-y-3">
                                @csrf
                                <div class="flex items-center">
                                    <span class="px-3 py-2 bg-slate-800/60 border border-r-0 border-slate-700/40 rounded-l-lg text-[11px] text-slate-500 font-mono whitespace-nowrap">{{ str_replace(['-', '.'], '_', $website->slug) }}_</span>
                                    <input type="text" name="name" placeholder="dbname" required
                                           class="flex-1 px-3 py-2 bg-[#0E1525] border border-slate-800/60 text-sm text-slate-200 rounded-r-lg focus:outline-none focus:border-violet-500/50 placeholder-slate-600">
                                </div>
                                <button type="submit" class="w-full px-3 py-2 text-[13px] font-medium text-violet-300 bg-violet-500/8 hover:bg-violet-500/15 border border-violet-500/15 rounded-lg transition-colors">Create Database</button>
                            </form>
                        </div>

                        <!-- Create User -->
                        <div class="bg-[#0A0F1C] p-4 rounded-lg border border-slate-800/40">
                            <h4 class="text-[13px] font-semibold text-slate-300 mb-3">New DB User</h4>
                            <form action="{{ route('database-users.store', $website) }}" method="POST" class="space-y-3">
                                @csrf
                                <select name="database_id" required
                                        class="w-full px-3 py-2 bg-[#0E1525] border border-slate-800/60 text-sm text-slate-200 rounded-lg focus:outline-none focus:border-violet-500/50">
                                    <option value="">Select Database...</option>
                                    @foreach($website->databases as $db)
                                        <option value="{{ $db->id }}">{{ $db->name }}</option>
                                    @endforeach
                                </select>
                                <div class="flex items-center">
                                    <span class="px-3 py-2 bg-slate-800/60 border border-r-0 border-slate-700/40 rounded-l-lg text-[11px] text-slate-500 font-mono whitespace-nowrap">{{ str_replace(['-', '.'], '_', $website->slug) }}_</span>
                                    <input type="text" name="username" placeholder="user" required
                                           class="flex-1 px-3 py-2 bg-[#0E1525] border border-slate-800/60 text-sm text-slate-200 rounded-r-lg focus:outline-none focus:border-violet-500/50 placeholder-slate-600">
                                </div>
                                <button type="submit" class="w-full px-3 py-2 text-[13px] font-medium text-violet-300 bg-violet-500/8 hover:bg-violet-500/15 border border-violet-500/15 rounded-lg transition-colors">Create & Link User</button>
                            </form>
                        </div>
                    </div>
                    
                    @if($website->databases->count() > 0)
                        <div class="border border-slate-800/40 rounded-lg overflow-hidden">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="border-b border-slate-800/30">
                                        <th class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Database</th>
                                        <th class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Users</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-800/20">
                                    @foreach($website->databases as $db)
                                        <tr>
                                            <td class="px-4 py-3 font-mono text-[13px] text-slate-300">{{ $db->name }}</td>
                                            <td class="px-4 py-3">
                                                @forelse($db->users as $user)
                                                    <span class="inline-block px-2 py-0.5 bg-slate-800/40 rounded text-[11px] font-mono text-slate-400 mr-1">{{ $user->username }}</span>
                                                @empty
                                                    <span class="text-[11px] text-slate-600">No users</span>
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

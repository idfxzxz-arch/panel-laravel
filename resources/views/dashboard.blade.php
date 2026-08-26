<x-layouts.admin>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white tracking-tight">Dashboard</h1>
                <p class="text-sm text-slate-500 mt-0.5">Welcome back, {{ Auth::user()->name }}. Here's your infrastructure overview.</p>
            </div>
            <div class="hidden sm:flex items-center gap-2 text-xs text-slate-500">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ now()->format('l, M d, Y') }}
            </div>
        </div>
    </x-slot>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <!-- Websites -->
        <div class="group relative bg-[#0E1525] border border-slate-800/50 rounded-xl p-5 hover:border-blue-500/30 transition-all duration-300 overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-blue-500/5 rounded-full -translate-y-8 translate-x-8 group-hover:bg-blue-500/10 transition-colors"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg bg-blue-500/10 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    </div>
                    <span class="text-[11px] font-semibold text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded-md">Active</span>
                </div>
                <div class="text-2xl font-bold text-white">{{ $stats['websites'] }}</div>
                <div class="text-[13px] text-slate-500 mt-0.5">Websites</div>
            </div>
        </div>

        <!-- Domains -->
        <div class="group relative bg-[#0E1525] border border-slate-800/50 rounded-xl p-5 hover:border-indigo-500/30 transition-all duration-300 overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-indigo-500/5 rounded-full -translate-y-8 translate-x-8 group-hover:bg-indigo-500/10 transition-colors"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg bg-indigo-500/10 flex items-center justify-center">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-bold text-white">{{ $stats['domains'] }}</div>
                <div class="text-[13px] text-slate-500 mt-0.5">Domains</div>
            </div>
        </div>

        <!-- Databases -->
        <div class="group relative bg-[#0E1525] border border-slate-800/50 rounded-xl p-5 hover:border-violet-500/30 transition-all duration-300 overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-violet-500/5 rounded-full -translate-y-8 translate-x-8 group-hover:bg-violet-500/10 transition-colors"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg bg-violet-500/10 flex items-center justify-center">
                        <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-bold text-white">{{ $stats['databases'] }}</div>
                <div class="text-[13px] text-slate-500 mt-0.5">Databases</div>
            </div>
        </div>

        <!-- Users -->
        <div class="group relative bg-[#0E1525] border border-slate-800/50 rounded-xl p-5 hover:border-amber-500/30 transition-all duration-300 overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-amber-500/5 rounded-full -translate-y-8 translate-x-8 group-hover:bg-amber-500/10 transition-colors"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg bg-amber-500/10 flex items-center justify-center">
                        <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-bold text-white">{{ $stats['users'] }}</div>
                <div class="text-[13px] text-slate-500 mt-0.5">Users</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Recent Websites -->
        <div class="lg:col-span-2 bg-[#0E1525] border border-slate-800/50 rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-800/40 flex items-center justify-between">
                <div>
                    <h3 class="text-[15px] font-semibold text-slate-200">Recent Websites</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Latest hosted websites overview</p>
                </div>
                <a href="{{ route('websites.index') }}" class="text-[12px] font-medium text-blue-400 hover:text-blue-300 transition-colors">View all →</a>
            </div>
            <div class="divide-y divide-slate-800/30">
                @forelse($recentWebsites as $website)
                    <a href="{{ route('websites.show', $website) }}" class="flex items-center justify-between px-5 py-3.5 hover:bg-slate-800/20 transition-colors group">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-blue-500/20 to-indigo-500/20 border border-blue-500/10 flex items-center justify-center text-blue-400 font-bold text-sm">
                                {{ strtoupper(substr($website->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-[13px] font-semibold text-slate-200 group-hover:text-white transition-colors">{{ $website->domain }}</div>
                                <div class="text-[11px] text-slate-500">{{ $website->name }} · {{ $website->server->hostname ?? 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            @if($website->ssl_enabled)
                                <span class="text-[10px] font-semibold text-emerald-400 bg-emerald-500/10 px-1.5 py-0.5 rounded">SSL</span>
                            @endif
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium {{ $website->status === 'Active' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-red-500/10 text-red-400' }}">
                                <span class="w-1 h-1 rounded-full {{ $website->status === 'Active' ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
                                {{ $website->status }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="px-5 py-10 text-center">
                        <svg class="w-10 h-10 text-slate-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        <p class="text-sm font-medium text-slate-400">No websites yet</p>
                        <p class="text-xs text-slate-600 mt-1">Create your first website to get started.</p>
                        <a href="{{ route('websites.create') }}" class="inline-flex items-center gap-2 mt-4 px-4 py-2 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-500 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Add Website
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-6">
            
            <!-- Quick Actions -->
            <div class="bg-[#0E1525] border border-slate-800/50 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-800/40">
                    <h3 class="text-[15px] font-semibold text-slate-200">Quick Actions</h3>
                </div>
                <div class="p-3 space-y-1">
                    <a href="{{ route('websites.create') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-blue-500/8 text-slate-400 hover:text-blue-400 transition-all group">
                        <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center group-hover:bg-blue-500/20 transition-colors">
                            <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-medium text-slate-300 group-hover:text-white transition-colors">New Website</div>
                            <div class="text-[11px] text-slate-600">Deploy a new site</div>
                        </div>
                    </a>
                    <a href="{{ route('users.create') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-amber-500/8 text-slate-400 hover:text-amber-400 transition-all group">
                        <div class="w-8 h-8 rounded-lg bg-amber-500/10 flex items-center justify-center group-hover:bg-amber-500/20 transition-colors">
                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-medium text-slate-300 group-hover:text-white transition-colors">New User</div>
                            <div class="text-[11px] text-slate-600">Add a team member</div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Server Info -->
            <div class="bg-[#0E1525] border border-slate-800/50 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-800/40">
                    <h3 class="text-[15px] font-semibold text-slate-200">Server Status</h3>
                </div>
                <div class="p-5 space-y-4">
                    @php $server = \App\Models\Server::first(); @endphp
                    @if($server)
                        <div class="flex items-center justify-between">
                            <span class="text-[13px] text-slate-500">Hostname</span>
                            <span class="text-[13px] text-slate-300 font-mono">{{ $server->hostname }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[13px] text-slate-500">IP Address</span>
                            <span class="text-[13px] text-slate-300 font-mono">{{ $server->ip_address }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[13px] text-slate-500">Nginx</span>
                            <span class="inline-flex items-center gap-1 text-[12px] font-medium {{ $server->nginx_status === 'active' ? 'text-emerald-400' : 'text-slate-500' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $server->nginx_status === 'active' ? 'bg-emerald-400' : 'bg-slate-600' }}"></span>
                                {{ ucfirst($server->nginx_status) }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[13px] text-slate-500">MariaDB</span>
                            <span class="inline-flex items-center gap-1 text-[12px] font-medium {{ $server->mariadb_status === 'active' ? 'text-emerald-400' : 'text-slate-500' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $server->mariadb_status === 'active' ? 'bg-emerald-400' : 'bg-slate-600' }}"></span>
                                {{ ucfirst($server->mariadb_status) }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[13px] text-slate-500">PHP</span>
                            <span class="text-[13px] text-slate-300">{{ $server->php_version ?: 'N/A' }}</span>
                        </div>
                    @else
                        <p class="text-sm text-slate-500 text-center py-4">No server configured</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>

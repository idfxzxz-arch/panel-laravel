<header class="sticky top-0 z-20 border-b border-slate-800/40" style="background: rgba(6, 11, 24, 0.75); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);">
    <div class="px-6 lg:px-10">
        <div class="flex items-center justify-between h-[72px]">
            
            <!-- Left side: Mobile Toggle & Breadcrumb -->
            <div class="flex items-center gap-4 flex-1">
                <button class="p-2 text-slate-500 hover:text-white rounded-lg hover:bg-slate-800/60 lg:hidden focus:outline-none transition-colors" 
                        @click="sidebarOpen = !sidebarOpen">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Search -->
                <div class="hidden sm:flex items-center relative max-w-sm w-full">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" 
                           placeholder="Search..." 
                           class="w-full pl-9 pr-10 py-2 bg-slate-900/50 border border-slate-800/60 rounded-lg text-sm text-slate-300 placeholder-slate-600 focus:outline-none focus:border-slate-700 focus:ring-1 focus:ring-slate-700/50 transition-all">
                    <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                        <kbd class="px-1.5 py-0.5 text-[9px] font-semibold text-slate-500 bg-slate-800/80 border border-slate-700/60 rounded">⌘K</kbd>
                    </div>
                </div>
            </div>

            <!-- Right side -->
            <div class="flex items-center gap-2">
                
                <!-- Server Status -->
                <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-emerald-500/8 border border-emerald-500/15 text-[12px] font-medium text-emerald-400">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-50"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                    </span>
                    All Systems OK
                </div>

                <!-- Notifications -->
                <div class="relative" x-data="{ notifyOpen: false }">
                    <button @click="notifyOpen = !notifyOpen" 
                            class="relative p-2 text-slate-500 hover:text-slate-300 rounded-lg hover:bg-slate-800/50 transition-colors focus:outline-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-blue-500 ring-2 ring-[#060B18]"></span>
                    </button>

                    <div x-show="notifyOpen" 
                         @click.outside="notifyOpen = false"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         class="absolute right-0 mt-2 w-80 bg-[#0E1525] border border-slate-800/60 rounded-xl shadow-2xl shadow-black/40 overflow-hidden z-50"
                         style="display: none;">
                        <div class="p-4 border-b border-slate-800/50 flex items-center justify-between">
                            <h4 class="text-sm font-semibold text-slate-200">Notifications</h4>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-blue-500/15 text-blue-400 font-semibold">1 new</span>
                        </div>
                        <div class="p-1.5 max-h-64 overflow-y-auto">
                            <div class="p-3 hover:bg-slate-800/30 rounded-lg transition-colors">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    </div>
                                    <div>
                                        <div class="text-[13px] font-medium text-slate-300">Security Audit Passed</div>
                                        <p class="text-[11px] text-slate-500 mt-0.5">All RBAC integrity checks completed.</p>
                                        <span class="text-[10px] text-slate-600 mt-1 block">Just now</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="w-px h-6 bg-slate-800/60 mx-1 hidden sm:block"></div>

                <!-- User Profile Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button class="flex items-center gap-2.5 p-1.5 rounded-lg hover:bg-slate-800/40 transition-all duration-200 focus:outline-none group" 
                            @click="open = !open">
                        <img class="w-8 h-8 rounded-lg object-cover ring-1 ring-slate-700 group-hover:ring-slate-600 transition-all" 
                             src="{{ Auth::user()->avatar ? Storage::url(Auth::user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&color=93C5FD&background=1E293B&bold=true&size=64' }}" 
                             alt="{{ Auth::user()->name }}" />
                        <div class="hidden md:block text-left">
                            <div class="text-[13px] font-semibold text-slate-300 group-hover:text-white transition-colors">{{ Auth::user()->name }}</div>
                            <div class="text-[10px] text-slate-500 -mt-0.5">{{ Auth::user()->roles->first()?->name ?? 'User' }}</div>
                        </div>
                        <svg class="w-3.5 h-3.5 text-slate-600 hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    
                    <div class="origin-top-right z-50 absolute top-full right-0 w-56 bg-[#0E1525] border border-slate-800/60 py-1.5 rounded-xl shadow-2xl shadow-black/40 overflow-hidden mt-1.5" 
                         x-show="open" 
                         @click.outside="open = false" 
                         x-transition:enter="transition ease-out duration-150" 
                         x-transition:enter-start="opacity-0 translate-y-1 scale-95" 
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100" 
                         x-transition:leave="transition ease-in duration-100" 
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100" 
                         x-transition:leave-end="opacity-0 translate-y-1 scale-95" 
                         style="display: none;">
                        
                        <div class="px-3 py-2.5 border-b border-slate-800/50">
                            <div class="text-[13px] font-semibold text-slate-200">{{ Auth::user()->name }}</div>
                            <div class="text-[11px] text-slate-500 truncate">{{ Auth::user()->email }}</div>
                        </div>

                        <div class="p-1 space-y-0.5">
                            <a class="flex items-center gap-2.5 px-2.5 py-2 text-[13px] text-slate-400 hover:text-slate-200 hover:bg-slate-800/40 rounded-lg transition-colors font-medium" 
                               href="{{ route('profile.edit') }}">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Account Settings
                            </a>
                            
                            @role('Super Admin')
                            <a class="flex items-center gap-2.5 px-2.5 py-2 text-[13px] text-slate-400 hover:text-slate-200 hover:bg-slate-800/40 rounded-lg transition-colors font-medium" 
                               href="{{ route('activity-logs.index') }}">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                Audit Logs
                            </a>
                            @endrole
                        </div>

                        <div class="p-1 border-t border-slate-800/50 mt-0.5">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="flex items-center gap-2.5 px-2.5 py-2 text-[13px] text-red-400/80 hover:text-red-400 hover:bg-red-500/8 rounded-lg transition-colors font-medium w-full text-left" 
                                        type="submit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</header>

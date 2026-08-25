<header class="sticky top-0 bg-slate-950/70 backdrop-blur-xl border-b border-slate-800/80 z-20">
    <div class="px-6 lg:px-10">
        <div class="flex items-center justify-between h-20">
            
            <!-- Left side: Mobile Toggle & Quick Search -->
            <div class="flex items-center gap-4 flex-1">
                <!-- Hamburger button for mobile -->
                <button class="p-2 text-slate-400 hover:text-white rounded-xl hover:bg-slate-800/60 lg:hidden focus:outline-none transition-colors" 
                        @click="sidebarOpen = !sidebarOpen">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Search Input Simulation -->
                <div class="hidden sm:flex items-center relative max-w-md w-full">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" 
                           placeholder="Quick search across modules..." 
                           class="w-full pl-10 pr-12 py-2 bg-slate-900/80 border border-slate-800 rounded-xl text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500/60 focus:ring-2 focus:ring-indigo-500/20 transition-all">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <kbd class="px-1.5 py-0.5 text-[10px] font-semibold text-slate-400 bg-slate-800 border border-slate-700 rounded-md">Ctrl K</kbd>
                    </div>
                </div>
            </div>

            <!-- Right side: Status, Notifications & Profile -->
            <div class="flex items-center gap-3 sm:gap-4">
                
                <!-- Server Status Indicator (Desktop) -->
                <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>System Operational</span>
                </div>

                <!-- Notifications Dropdown -->
                <div class="relative" x-data="{ notifyOpen: false }">
                    <button @click="notifyOpen = !notifyOpen" 
                            class="relative p-2.5 text-slate-400 hover:text-white rounded-xl hover:bg-slate-800/60 transition-colors focus:outline-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-indigo-500 ring-2 ring-[#090D16]"></span>
                    </button>

                    <!-- Dropdown Panel -->
                    <div x-show="notifyOpen" 
                         @click.outside="notifyOpen = false"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                         class="absolute right-0 mt-2 w-80 bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl overflow-hidden z-50"
                         style="display: none;">
                        <div class="p-4 border-b border-slate-800 flex items-center justify-between">
                            <h4 class="text-sm font-semibold text-white">System Notifications</h4>
                            <span class="text-[11px] px-2 py-0.5 rounded-full bg-indigo-500/20 text-indigo-400 font-medium">New</span>
                        </div>
                        <div class="p-2 divide-y divide-slate-800/60 max-h-64 overflow-y-auto">
                            <div class="p-3 hover:bg-slate-800/40 rounded-xl transition-colors">
                                <div class="text-xs font-semibold text-slate-200">Security Audit Active</div>
                                <p class="text-[11px] text-slate-400 mt-0.5">Automated RBAC integrity checks completed successfully.</p>
                                <span class="text-[10px] text-slate-500 mt-1 block">Just now</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User Profile Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button class="flex items-center gap-3 p-1.5 rounded-2xl hover:bg-slate-800/60 transition-all duration-200 focus:outline-none group" 
                            @click="open = !open">
                        <img class="w-9 h-9 rounded-xl object-cover ring-2 ring-indigo-500/30 group-hover:ring-indigo-500/60 transition-all" 
                             src="{{ Auth::user()->avatar ? Storage::url(Auth::user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&color=7F9CF5&background=1E1B4B' }}" 
                             alt="{{ Auth::user()->name }}" />
                        <div class="hidden md:block text-left">
                            <div class="text-sm font-semibold text-white group-hover:text-indigo-400 transition-colors">{{ Auth::user()->name }}</div>
                            <div class="text-[11px] text-slate-400 -mt-0.5">{{ Auth::user()->roles->first()?->name ?? 'Administrator' }}</div>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    
                    <div class="origin-top-right z-50 absolute top-full right-0 w-56 bg-slate-900 border border-slate-800 py-2 rounded-2xl shadow-2xl overflow-hidden mt-2" 
                         x-show="open" 
                         @click.outside="open = false" 
                         x-transition:enter="transition ease-out duration-200 transform" 
                         x-transition:enter-start="opacity-0 translate-y-2 scale-95" 
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100" 
                         x-transition:leave="transition ease-in duration-150" 
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100" 
                         x-transition:leave-end="opacity-0 translate-y-2 scale-95" 
                         style="display: none;">
                        
                        <div class="px-4 py-3 border-b border-slate-800">
                            <div class="text-sm font-semibold text-white">{{ Auth::user()->name }}</div>
                            <div class="text-xs text-slate-400 truncate">{{ Auth::user()->email }}</div>
                        </div>

                        <div class="p-1.5 space-y-0.5">
                            <a class="flex items-center gap-2.5 px-3 py-2 text-sm text-slate-300 hover:text-white hover:bg-slate-800/70 rounded-xl transition-colors font-medium" 
                               href="{{ route('profile.edit') }}">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <span>Account Settings</span>
                            </a>
                            
                            @role('Super Admin')
                            <a class="flex items-center gap-2.5 px-3 py-2 text-sm text-slate-300 hover:text-white hover:bg-slate-800/70 rounded-xl transition-colors font-medium" 
                               href="{{ route('activity-logs.index') }}">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <span>Audit Logs</span>
                            </a>
                            @endrole
                        </div>

                        <div class="p-1.5 border-t border-slate-800 mt-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="flex items-center gap-2.5 px-3 py-2 text-sm text-red-400 hover:text-red-300 hover:bg-red-500/10 rounded-xl transition-colors font-medium w-full text-left" 
                                        type="submit">
                                    <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    <span>Sign Out</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</header>

<aside class="flex flex-col w-[272px] h-screen bg-[#0A0F1C]/95 backdrop-blur-2xl border-r border-slate-800/50 text-slate-300 transition-all duration-300 z-30 fixed lg:static inset-y-0 left-0"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
    
    <!-- Logo Header -->
    <div class="flex items-center justify-between h-[72px] px-6 border-b border-slate-800/50">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500 via-indigo-500 to-violet-600 flex items-center justify-center shadow-lg shadow-indigo-500/20 group-hover:shadow-indigo-500/40 group-hover:scale-105 transition-all duration-300">
                <svg class="w-[18px] h-[18px] text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
            <div>
                <span class="font-bold text-lg tracking-tight text-white flex items-center gap-0.5">
                    Host<span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-indigo-400 to-violet-400">Panel</span>
                </span>
                <span class="text-[9px] font-semibold uppercase tracking-[0.2em] text-slate-500 block -mt-0.5">Control Panel</span>
            </div>
        </a>
        <button class="lg:hidden text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800/60 transition-colors" @click="sidebarOpen = false">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

    <!-- Navigation Links -->
    <div class="overflow-y-auto overflow-x-hidden flex-grow px-3 py-5 space-y-6 scrollbar-thin">
        
        @php
            $navItems = [
                ['section' => null, 'items' => [
                    ['label' => 'Dashboard', 'route' => 'dashboard', 'href' => 'dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ]],
                ['section' => 'Hosting', 'items' => [
                    ['label' => 'Websites', 'route' => 'websites.*', 'href' => 'websites.index', 'icon' => 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9'],
                    ['label' => 'Domains', 'route' => 'domains.*', 'href' => 'domains.index', 'icon' => 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1'],
                    ['label' => 'Databases', 'href' => 'websites.index', 'icon' => 'M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4'],
                    ['label' => 'SSL Certificates', 'href' => 'websites.index', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
                    ['label' => 'Backups', 'href' => 'websites.index', 'icon' => 'M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4'],
                    ['label' => 'File Manager', 'href' => 'websites.index', 'icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z'],
                ]],
                ['section' => 'Deployment', 'items' => [
                    ['label' => 'GitHub', 'href' => 'websites.index', 'icon' => 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4'],
                    ['label' => 'Deployments', 'href' => 'websites.index', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
                ]],
                ['section' => 'Server', 'items' => [
                    ['label' => 'Monitoring', 'route' => 'servers.*', 'href' => 'servers.index', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ['label' => 'Services', 'href' => 'servers.index', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z|M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                ]],
                ['section' => 'Administration', 'items' => [
                    ['label' => 'Users', 'route' => 'users.*', 'href' => 'users.index', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
                    ['label' => 'Roles & Permissions', 'route' => 'roles.*', 'href' => 'roles.index', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                    ['label' => 'Activity Logs', 'route' => 'activity-logs.*', 'href' => 'activity-logs.index', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                ]],
            ];
        @endphp

        @foreach($navItems as $group)
            <div>
                @if($group['section'])
                    <div class="px-3 mb-2 text-[10px] font-bold tracking-[0.15em] text-slate-500/80 uppercase">{{ $group['section'] }}</div>
                @endif
                <ul class="space-y-0.5">
                    @foreach($group['items'] as $item)
                        @php
                            $isActive = isset($item['route']) && request()->routeIs($item['route']);
                            $href = isset($item['href']) ? route($item['href']) : '#';
                            $iconPaths = explode('|', $item['icon']);
                        @endphp
                        <li>
                            <a href="{{ $href }}" 
                               class="flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-all duration-200 group relative
                                      {{ $isActive 
                                         ? 'bg-gradient-to-r from-blue-600/20 to-indigo-600/10 text-white border border-blue-500/20' 
                                         : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/40' }}">
                                @if($isActive)
                                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-5 rounded-r-full bg-gradient-to-b from-blue-400 to-indigo-500"></div>
                                @endif
                                <svg class="w-[18px] h-[18px] flex-shrink-0 {{ $isActive ? 'text-blue-400' : 'text-slate-500 group-hover:text-slate-300' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    @foreach($iconPaths as $path)
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $path }}"/>
                                    @endforeach
                                </svg>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>

    <!-- User Profile Footer -->
    <div class="p-3 border-t border-slate-800/50">
        <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-800/30 hover:bg-slate-800/50 transition-colors cursor-pointer group">
            <div class="relative">
                <img class="w-8 h-8 rounded-lg object-cover ring-1 ring-slate-700" 
                     src="{{ Auth::user()->avatar ? Storage::url(Auth::user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&color=93C5FD&background=1E293B&bold=true&size=64' }}" 
                     alt="{{ Auth::user()->name }}">
                <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-emerald-500 ring-2 ring-[#0A0F1C]"></span>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[13px] font-semibold text-slate-200 truncate">{{ Auth::user()->name }}</div>
                <div class="text-[10px] text-slate-500 font-medium truncate">
                    {{ Auth::user()->roles->first()?->name ?? 'User' }}
                </div>
            </div>
            <svg class="w-4 h-4 text-slate-600 group-hover:text-slate-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/></svg>
        </div>
    </div>
</aside>

<!-- Mobile overlay -->
<div x-show="sidebarOpen" 
     class="fixed inset-0 z-20 bg-black/60 backdrop-blur-sm lg:hidden" 
     @click="sidebarOpen = false" 
     x-transition:enter="transition-opacity ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"></div>

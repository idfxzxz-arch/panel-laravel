<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HostPanel') }} - Sign In</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Inter', sans-serif; }
            @keyframes float { 0%,100% { transform: translateY(0px); } 50% { transform: translateY(-15px); } }
            .float-slow { animation: float 6s ease-in-out infinite; }
            .float-mid { animation: float 8s ease-in-out infinite 1s; }
            .float-fast { animation: float 5s ease-in-out infinite 2s; }
        </style>
    </head>
    <body class="antialiased bg-[#060B18] text-slate-200">
        <div class="min-h-screen flex">
            
            <!-- Left Panel - Branding -->
            <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden items-center justify-center" style="background: linear-gradient(135deg, #0C1220 0%, #111B33 50%, #0A1628 100%);">
                <!-- Decorative orbs -->
                <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl float-slow"></div>
                <div class="absolute bottom-1/4 right-1/4 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl float-mid"></div>
                <div class="absolute top-1/2 right-1/3 w-32 h-32 bg-violet-500/10 rounded-full blur-2xl float-fast"></div>

                <!-- Grid pattern -->
                <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 30px 30px;"></div>

                <div class="relative z-10 px-16 max-w-lg">
                    <!-- Logo -->
                    <div class="flex items-center gap-3 mb-10">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 via-indigo-500 to-violet-600 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                        </div>
                        <div>
                            <span class="font-bold text-2xl tracking-tight text-white">
                                Host<span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-indigo-400 to-violet-400">Panel</span>
                            </span>
                        </div>
                    </div>

                    <h2 class="text-3xl font-bold text-white leading-tight mb-4">
                        Modern Hosting<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-violet-400">Management Panel</span>
                    </h2>
                    <p class="text-slate-400 text-[15px] leading-relaxed mb-10">
                        Deploy websites, manage domains, provision SSL certificates, and monitor your entire server infrastructure from a single, unified control panel.
                    </p>

                    <!-- Feature pills -->
                    <div class="flex flex-wrap gap-2">
                        @foreach(['Nginx', 'Let\'s Encrypt', 'Git Deploy', 'MariaDB', 'PHP 8.x', 'RBAC'] as $feature)
                            <span class="px-3 py-1.5 rounded-lg bg-slate-800/50 border border-slate-700/30 text-[12px] text-slate-400 font-medium">{{ $feature }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Panel - Form -->
            <div class="w-full lg:w-1/2 flex flex-col items-center justify-center px-6 sm:px-12 relative">
                <!-- Mobile logo -->
                <div class="lg:hidden flex items-center gap-3 mb-10">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 via-indigo-500 to-violet-600 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <span class="font-bold text-xl text-white">Host<span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-violet-400">Panel</span></span>
                </div>

                <div class="w-full max-w-sm">
                    {{ $slot }}
                </div>

                <p class="mt-10 text-xs text-slate-600">&copy; {{ date('Y') }} HostPanel. Built with Laravel.</p>
            </div>
        </div>
    </body>
</html>

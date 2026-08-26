<x-layouts.admin>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 w-full">
            <div>
                <h1 class="text-2xl font-bold text-white tracking-tight">Websites</h1>
                <p class="text-sm text-slate-500 mt-0.5">Manage all hosted websites and their configurations.</p>
            </div>
            <a href="{{ route('websites.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white rounded-lg text-sm font-semibold shadow-lg shadow-blue-600/20 transition-all duration-200 active:scale-[0.97]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Add Website
            </a>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-6 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-3 rounded-xl flex items-center gap-3 animate-fade-in-up">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-[#0E1525] border border-slate-800/50 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-slate-800/40">
                        <th class="px-5 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Domain / Website</th>
                        <th class="px-5 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="px-5 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">PHP</th>
                        <th class="px-5 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">SSL</th>
                        <th class="px-5 py-3.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/30">
                    @forelse ($websites as $website)
                        <tr class="hover:bg-slate-800/20 transition-colors group">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-blue-500/20 to-indigo-500/20 border border-blue-500/10 flex items-center justify-center text-blue-400 font-bold text-sm">
                                        {{ strtoupper(substr($website->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="text-[13px] font-semibold text-slate-200 group-hover:text-white transition-colors">{{ $website->domain }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $website->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[11px] font-medium {{ $website->status === 'Active' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-red-500/10 text-red-400' }}">
                                    <span class="w-1 h-1 rounded-full {{ $website->status === 'Active' ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
                                    {{ $website->status === 'Active' ? 'Online' : $website->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-[13px] text-slate-400 font-mono">
                                {{ $website->php_version ?: '8.2' }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if($website->ssl_enabled)
                                    <span class="inline-flex items-center gap-1 text-[12px] font-medium text-emerald-400">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        Valid
                                    </span>
                                @else
                                    <span class="text-[12px] text-slate-600">None</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                <a href="{{ route('websites.show', $website) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[12px] font-medium text-slate-400 hover:text-white bg-slate-800/30 hover:bg-slate-800/60 border border-slate-700/40 rounded-lg transition-all">
                                    Manage
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-14 text-center">
                                <svg class="w-10 h-10 text-slate-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                                <p class="text-sm font-medium text-slate-400">No websites found</p>
                                <p class="text-xs text-slate-600 mt-1">Create your first website to get started.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($websites->hasPages())
            <div class="p-4 border-t border-slate-800/40">
                {{ $websites->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>

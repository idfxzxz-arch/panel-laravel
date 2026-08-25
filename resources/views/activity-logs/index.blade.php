<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 w-full">
            <div>
                <h1 class="font-display text-2xl font-bold text-white tracking-tight">
                    Enterprise Audit Trail
                </h1>
                <p class="text-xs text-slate-400 mt-1">Live tracking of user actions, logins, mutations, and security events.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Continuous Auditing Active</span>
                </span>
            </div>
        </div>
    </x-slot>

    <!-- Filter Card -->
    <div class="bg-slate-900/60 backdrop-blur-xl rounded-2xl border border-slate-800 p-5 mb-6 shadow-xl">
        <form method="GET" action="{{ route('activity-logs.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <div>
                <label for="search" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Search Event</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Search description, causer..." 
                       class="w-full px-3.5 py-2.5 bg-slate-950/80 border border-slate-800 rounded-xl text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
            </div>
            <div>
                <label for="event" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Event Action</label>
                <select name="event" id="event" class="w-full px-3.5 py-2.5 bg-slate-950/80 border border-slate-800 rounded-xl text-sm text-slate-200 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                    <option value="">All Action Events</option>
                    <option value="created" {{ request('event') === 'created' ? 'selected' : '' }}>Created</option>
                    <option value="updated" {{ request('event') === 'updated' ? 'selected' : '' }}>Updated</option>
                    <option value="deleted" {{ request('event') === 'deleted' ? 'selected' : '' }}>Deleted</option>
                    <option value="login" {{ request('event') === 'login' ? 'selected' : '' }}>User Login</option>
                </select>
            </div>
            <div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-semibold border border-slate-700 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    <span>Filter Logs</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="bg-slate-900/60 backdrop-blur-xl rounded-2xl border border-slate-800 overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-800/80">
                <thead class="bg-slate-950/60">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-400">Timestamp</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-400">Initiated By</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-400">Action Type</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-400">Description</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-400">Affected Resource</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse ($activities as $activity)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-400 font-mono">
                                {{ $activity->created_at->format('Y-m-d H:i:s') }}
                                <div class="text-[10px] text-slate-500 font-sans mt-0.5">{{ $activity->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($activity->causer)
                                    <div class="flex items-center gap-2.5">
                                        <img class="w-8 h-8 rounded-lg object-cover ring-1 ring-slate-700" 
                                             src="{{ $activity->causer->avatar ? Storage::url($activity->causer->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($activity->causer->name).'&color=7F9CF5&background=1E1B4B' }}" 
                                             alt="">
                                        <div>
                                            <div class="text-sm font-semibold text-white">{{ $activity->causer->name }}</div>
                                            <div class="text-[11px] text-slate-400">{{ class_basename($activity->causer_type) }} #{{ $activity->causer_id }}</div>
                                        </div>
                                    </div>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs text-slate-400 bg-slate-800 border border-slate-700">System</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($activity->event === 'created')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                        Created
                                    </span>
                                @elseif($activity->event === 'updated')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                                        Updated
                                    </span>
                                @elseif($activity->event === 'deleted')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-500/10 text-red-400 border border-red-500/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                                        Deleted
                                    </span>
                                @elseif($activity->event === 'login')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-500/10 text-purple-400 border border-purple-500/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>
                                        User Login
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-800 text-slate-300">
                                        {{ ucfirst($activity->event) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-200">
                                {{ $activity->description }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-400 font-mono">
                                @if($activity->subject)
                                    <span class="px-2 py-1 rounded bg-slate-800 border border-slate-700 text-slate-300">
                                        {{ class_basename($activity->subject_type) }} #{{ $activity->subject_id }}
                                    </span>
                                @else
                                    <span class="text-slate-600">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                                No audit log records matching the criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($activities->hasPages())
            <div class="p-4 border-t border-slate-800/80 bg-slate-950/40">
                {{ $activities->links() }}
            </div>
        @endif
    </div>
</x-app-layout>

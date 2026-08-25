<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div class="flex items-center gap-4">
                <a href="{{ route('users.index') }}" class="p-2 text-slate-400 hover:text-white rounded-xl hover:bg-slate-800 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <div>
                    <h1 class="font-display text-2xl font-bold text-white tracking-tight">{{ $user->name }}</h1>
                    <p class="text-xs text-slate-400 mt-0.5">User profile, role credentials, and historical activity.</p>
                </div>
            </div>
            @can('update', $user)
            <a href="{{ route('users.edit', $user) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-xl text-xs font-semibold border border-slate-700 transition-colors">
                <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <span>Edit Profile</span>
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- User Info Card -->
        <div class="bg-slate-900/60 backdrop-blur-xl rounded-3xl border border-slate-800 p-6 shadow-2xl">
            <div class="text-center pb-6 border-b border-slate-800/80">
                <img class="w-24 h-24 rounded-3xl mx-auto object-cover ring-4 ring-indigo-500/30 shadow-xl" 
                     src="{{ $user->avatar ? Storage::url($user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&color=7F9CF5&background=1E1B4B' }}" 
                     alt="">
                <h3 class="mt-4 text-xl font-bold text-white">{{ $user->name }}</h3>
                <p class="text-xs text-slate-400 mt-0.5">{{ $user->email }}</p>

                <div class="mt-4 flex justify-center gap-1.5 flex-wrap">
                    @foreach($user->roles as $role)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/10 text-indigo-300 border border-indigo-500/20">
                            {{ $role->name }}
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="pt-6 space-y-4 text-sm">
                <div class="flex justify-between items-center py-1">
                    <span class="text-slate-400 text-xs uppercase font-bold tracking-wider">Status</span>
                    @if($user->status === 'Active')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Active</span>
                    @elseif($user->status === 'Inactive')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-500/10 text-slate-400 border border-slate-500/20">Inactive</span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-500/10 text-red-400 border border-red-500/20">Suspended</span>
                    @endif
                </div>
                <div class="flex justify-between items-center py-1">
                    <span class="text-slate-400 text-xs uppercase font-bold tracking-wider">Phone</span>
                    <span class="text-slate-200 font-medium">{{ $user->phone ?: '-' }}</span>
                </div>
                <div class="flex justify-between items-center py-1">
                    <span class="text-slate-400 text-xs uppercase font-bold tracking-wider">Member Since</span>
                    <span class="text-slate-200 font-medium">{{ $user->created_at->format('M d, Y') }}</span>
                </div>
                <div class="flex justify-between items-center py-1">
                    <span class="text-slate-400 text-xs uppercase font-bold tracking-wider">Last Login</span>
                    <span class="text-slate-200 font-medium">{{ $user->last_login_at ? $user->last_login_at->format('M d, Y H:i') : 'Never' }}</span>
                </div>
            </div>
        </div>

        <!-- Recent User Activity Timeline -->
        <div class="lg:col-span-2 bg-slate-900/60 backdrop-blur-xl rounded-3xl border border-slate-800 p-6 sm:p-8 shadow-2xl">
            <h2 class="text-lg font-bold text-white tracking-tight mb-1">User Activity History</h2>
            <p class="text-xs text-slate-400 mb-6">Mutations and sessions initiated by this account.</p>

            @if($user->activities->count() > 0)
                <div class="space-y-4">
                    @foreach($user->activities as $activity)
                        <div class="p-4 rounded-2xl bg-slate-950/60 border border-slate-800/80 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <span class="w-2.5 h-2.5 rounded-full {{ $activity->event === 'created' ? 'bg-emerald-400' : ($activity->event === 'updated' ? 'bg-blue-400' : 'bg-purple-400') }}"></span>
                                <div>
                                    <div class="text-sm font-semibold text-white capitalize">{{ $activity->description }}</div>
                                    <div class="text-xs text-slate-400 mt-0.5">Event: <span class="text-indigo-400 uppercase font-semibold">{{ $activity->event }}</span></div>
                                </div>
                            </div>
                            <span class="text-xs text-slate-500">{{ $activity->created_at->diffForHumans() }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-12 text-center text-slate-500 text-sm">
                    No recorded activities for this user yet.
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

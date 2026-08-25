<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('roles.index') }}" class="p-2 text-slate-400 hover:text-white rounded-xl hover:bg-slate-800 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="font-display text-2xl font-bold text-white tracking-tight">Edit Role: {{ $role->name }}</h1>
                <p class="text-xs text-slate-400 mt-0.5">Modify role designation and assigned module permissions.</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto bg-slate-900/60 backdrop-blur-xl border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl">
        <form action="{{ route('roles.update', $role) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- Role Name -->
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Role Name <span class="text-indigo-400">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}" required 
                           class="w-full px-4 py-2.5 bg-slate-950/80 border border-slate-800 rounded-xl text-sm text-slate-200 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500" 
                           {{ $role->name === 'Super Admin' ? 'readonly' : '' }}>
                    @error('name') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Grouped Permissions Matrix -->
                <div class="border-t border-slate-800/80 pt-6">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Module Permissions Matrix</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach($permissions as $group => $perms)
                            <div class="p-5 rounded-2xl bg-slate-950/60 border border-slate-800 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-800">
                                        <span class="font-display font-bold text-sm text-indigo-300 uppercase tracking-wider">{{ ucfirst($group) }}</span>
                                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-indigo-500/10 text-indigo-400 font-semibold">{{ count($perms) }} Perms</span>
                                    </div>
                                    <div class="space-y-2.5">
                                        @foreach($perms as $permission)
                                            <label class="flex items-center gap-3 cursor-pointer group {{ $role->name === 'Super Admin' ? 'opacity-50 pointer-events-none' : '' }}">
                                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" 
                                                       class="rounded bg-slate-900 border-slate-700 text-indigo-600 focus:ring-indigo-500" 
                                                       {{ (is_array(old('permissions')) && in_array($permission->name, old('permissions'))) || (!old('permissions') && $role->hasPermissionTo($permission->name)) ? 'checked' : '' }}
                                                       {{ $role->name === 'Super Admin' ? 'disabled checked' : '' }}>
                                                <span class="text-xs text-slate-300 group-hover:text-white transition-colors">
                                                    {{ explode('.', $permission->name)[1] ?? $permission->name }}
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @error('permissions') <span class="text-red-400 text-xs mt-2 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Actions -->
            <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-slate-800/80">
                <a href="{{ route('roles.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm font-semibold transition-colors">Cancel</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold shadow-lg shadow-indigo-600/30 transition-all" {{ $role->name === 'Super Admin' ? 'disabled' : '' }}>Update Role</button>
            </div>
        </form>
    </div>
</x-app-layout>

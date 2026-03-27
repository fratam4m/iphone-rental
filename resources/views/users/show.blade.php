<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('users.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                <i data-lucide="arrow-left" class="w-6 h-6"></i>
            </a>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Detail User') }}: {{ $user->name }}
            </h2>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 text-center">
            <div class="w-20 h-20 mx-auto rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-3xl mb-4">
                {{ substr($user->name, 0, 1) }}
            </div>
            <h3 class="text-2xl font-bold text-slate-800">{{ $user->name }}</h3>
            <p class="text-slate-500 mt-1 mb-2">{{ $user->email }}</p>
            <p class="text-slate-500 mb-6">{{ $user->no_hp ?? 'Tidak ada nomor HP' }}</p>

            <div class="grid grid-cols-2 gap-4 mb-8 text-left max-w-md mx-auto">
                <div class="bg-purple-50 rounded-xl p-4 border border-purple-100">
                    <p class="text-xs text-purple-500 font-semibold uppercase tracking-wider mb-1">Role</p>
                    <p class="text-lg font-bold text-purple-700 uppercase">{{ $user->role }}</p>
                </div>
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                    <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider mb-1">Status</p>
                    <p class="text-lg font-bold">
                        @if($user->is_active)
                            <span class="text-emerald-600">Aktif</span>
                        @else
                            <span class="text-red-500">Nonaktif</span>
                        @endif
                    </p>
                </div>
            </div>

            <a href="{{ route('users.edit', $user) }}" class="inline-flex items-center px-6 py-2.5 bg-blue-600 border border-transparent rounded-xl font-medium text-white hover:bg-blue-700 shadow-sm transition">
                <i data-lucide="edit" class="w-4 h-4 mr-2"></i> Edit Data
            </a>
        </div>
    </div>
</x-app-layout>

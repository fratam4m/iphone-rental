<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('iphones.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                <i data-lucide="arrow-left" class="w-6 h-6"></i>
            </a>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Detail iPhone') }}
            </h2>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex flex-col md:flex-row">
            
            <div class="md:w-1/3 bg-slate-50 p-8 flex flex-col items-center justify-center border-r border-slate-100">
                @if($iphone->foto)
                <img src="{{ asset('storage/' . $iphone->foto) }}" alt="{{ $iphone->nama_iphone }}" class="w-48 h-48 object-cover rounded-2xl shadow-md border border-slate-200 mb-6">
                @else
                <div class="w-48 h-48 bg-slate-200 rounded-2xl flex items-center justify-center text-slate-400 mb-6 shadow-inner">
                    <i data-lucide="smartphone" class="w-16 h-16"></i>
                </div>
                @endif

                <span class="px-3 min-w-[100px] text-center py-1.5 rounded-full text-sm font-semibold shadow-sm
                    {{ $iphone->status_unit === 'Tersedia' ? 'bg-emerald-100 text-emerald-800' : '' }}
                    {{ $iphone->status_unit === 'Disewa' ? 'bg-amber-100 text-amber-800' : '' }}
                    {{ $iphone->status_unit === 'Maintenance' ? 'bg-red-100 text-red-800' : '' }}
                ">
                    {{ $iphone->status_unit }}
                </span>
            </div>

            <div class="md:w-2/3 p-8">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-slate-800">{{ $iphone->nama_iphone }}</h1>
                        <p class="text-slate-500 text-lg mt-1 font-medium">{{ $iphone->merek }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-y-6 gap-x-4 mb-8">
                    <div>
                        <p class="text-sm text-slate-500 font-medium mb-1">Kapasitas</p>
                        <p class="text-slate-800 font-semibold">{{ $iphone->kapasitas ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500 font-medium mb-1">Warna</p>
                        <p class="text-slate-800 font-semibold">{{ $iphone->warna ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500 font-medium mb-1">Stok Tersedia</p>
                        <p class="text-slate-800 font-semibold text-lg">{{ $iphone->stok }} <span class="text-sm font-normal text-slate-500">unit</span></p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500 font-medium mb-1">Harga Sewa</p>
                        <p class="text-blue-600 font-bold text-xl flex items-end">Rp {{ number_format($iphone->harga_sewa_per_hari, 0, ',', '.') }}<span class="text-sm font-medium text-slate-400 ml-1">/ hari</span></p>
                    </div>
                </div>

                @if($iphone->deskripsi)
                <div class="mb-8 p-4 bg-slate-50 rounded-xl border border-slate-100">
                    <p class="text-sm text-slate-500 font-medium mb-2">Deskripsi</p>
                    <p class="text-slate-700 leading-relaxed">{{ $iphone->deskripsi }}</p>
                </div>
                @endif

                <div class="flex space-x-3 pt-6 border-t border-slate-100">
                    <a href="{{ route('iphones.edit', $iphone) }}" class="flex-1 px-4 py-2 bg-indigo-50 border border-indigo-200 text-indigo-600 rounded-xl text-center font-medium hover:bg-indigo-100 transition shadow-sm">
                        Edit Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

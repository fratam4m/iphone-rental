<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('sales.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                <i data-lucide="arrow-left" class="w-6 h-6"></i>
            </a>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Detail Sales') }}: {{ $sale->nama_sales }}
            </h2>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 text-center">
            <div class="w-20 h-20 mx-auto rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-3xl mb-4">
                {{ substr($sale->nama_sales, 0, 1) }}
            </div>
            <h3 class="text-2xl font-bold text-slate-800">{{ $sale->nama_sales }}</h3>
            <p class="text-slate-500 mt-1 mb-6">{{ $sale->no_hp ?? 'Tidak ada nomor HP' }}</p>

            <div class="grid grid-cols-2 gap-4 mb-8 text-left max-w-md mx-auto">
                <div class="bg-indigo-50 rounded-xl p-4 border border-indigo-100">
                    <p class="text-xs text-indigo-500 font-semibold uppercase tracking-wider mb-1">Komisi</p>
                    <p class="text-2xl font-bold text-indigo-700">{{ number_format($sale->komisi_persen, 2) }}%</p>
                </div>
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                    <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider mb-1">Status</p>
                    <p class="text-lg font-bold">
                        @if($sale->status_aktif)
                            <span class="text-emerald-600">Aktif</span>
                        @else
                            <span class="text-slate-600">Nonaktif</span>
                        @endif
                    </p>
                </div>
            </div>

            @if($sale->keterangan)
            <div class="text-left bg-slate-50 p-4 rounded-xl border border-slate-100 mb-8 max-w-md mx-auto">
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider mb-2">Keterangan</p>
                <p class="text-slate-700">{{ $sale->keterangan }}</p>
            </div>
            @endif

            <a href="{{ route('sales.edit', $sale) }}" class="inline-flex items-center px-6 py-2.5 bg-blue-600 border border-transparent rounded-xl font-medium text-white hover:bg-blue-700 shadow-sm transition">
                <i data-lucide="edit" class="w-4 h-4 mr-2"></i> Edit Data
            </a>
        </div>
    </div>
</x-app-layout>

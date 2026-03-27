<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Data Sales / Affiliate') }}
            </h2>
            <a href="{{ route('sales.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-xl font-medium text-sm text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-sm transition">
                <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah Sales
            </a>
        </div>
    </x-slot>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <form action="{{ route('sales.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama sales..." class="pl-10 w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm transition">
                </div>
                <div class="w-full sm:w-48">
                    <select name="status" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm transition">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 bg-slate-900 border border-transparent rounded-xl font-medium text-sm text-white hover:bg-slate-800 transition shadow-sm">
                    Filter
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wider">
                        <th class="p-4 font-medium border-b border-slate-100">Nama Sales</th>
                        <th class="p-4 font-medium border-b border-slate-100">Kontak</th>
                        <th class="p-4 font-medium border-b border-slate-100">Komisi</th>
                        <th class="p-4 font-medium border-b border-slate-100">Keterangan</th>
                        <th class="p-4 font-medium border-b border-slate-100">Status</th>
                        <th class="p-4 font-medium border-b border-slate-100 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($salesList as $sale)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-4 font-medium text-slate-800">{{ $sale->nama_sales }}</td>
                        <td class="p-4 text-slate-600">{{ $sale->no_hp ?? '-' }}</td>
                        <td class="p-4 font-bold text-blue-600">{{ number_format($sale->komisi_persen, 2) }}%</td>
                        <td class="p-4 text-slate-500 max-w-xs truncate">{{ $sale->keterangan ?? '-' }}</td>
                        <td class="p-4">
                            @if($sale->status_aktif)
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800">Aktif</span>
                            @else
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-800">Nonaktif</span>
                            @endif
                        </td>
                        <td class="p-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('sales.show', $sale) }}" class="text-slate-400 hover:text-blue-500 transition p-1" title="Detail">
                                    <i data-lucide="eye" class="w-5 h-5"></i>
                                </a>
                                <a href="{{ route('sales.edit', $sale) }}" class="text-slate-400 hover:text-indigo-500 transition p-1" title="Edit">
                                    <i data-lucide="edit" class="w-5 h-5"></i>
                                </a>
                                <form action="{{ route('sales.destroy', $sale) }}" method="POST" onsubmit="return confirm('Hapus data sales ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-400 hover:text-red-500 transition p-1" title="Hapus">
                                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-500">Belum ada data sales.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($salesList->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $salesList->links() }}
        </div>
        @endif
    </div>
</x-app-layout>

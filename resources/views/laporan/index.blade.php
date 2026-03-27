<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Laporan Transaksi') }}
            </h2>
            <form action="{{ route('laporan.export') }}" method="GET" class="inline">
                <!-- Keep current query string filters to pass to export -->
                @foreach(request()->all() as $key => $value)
                    @if($value !== null && $value !== '')
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach
                <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-emerald-600 border border-transparent rounded-xl font-bold text-sm text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 shadow-sm transition whitespace-nowrap">
                    <i data-lucide="file-spreadsheet" class="w-5 h-5 mr-2"></i> Export Excel
                </button>
            </form>
        </div>
    </x-slot>

    <!-- Stat Summary Cards specific for Laporan -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-4">
            <p class="text-xs text-slate-500 font-medium mb-1">Total Data</p>
            <p class="text-xl font-bold text-slate-800">{{ $totalTransaksi }}</p>
        </div>
        <div class="bg-emerald-50 rounded-xl shadow-sm border border-emerald-100 p-4">
            <p class="text-xs text-emerald-600 font-medium mb-1">Total Pendapatan (Selesai)</p>
            <p class="text-lg font-bold text-emerald-700">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>
        <div class="bg-blue-50 rounded-xl shadow-sm border border-blue-100 p-4">
            <p class="text-xs text-blue-600 font-medium mb-1">Komisi Sales (Selesai)</p>
            <p class="text-lg font-bold text-blue-700">Rp {{ number_format($totalKomisi, 0, ',', '.') }}</p>
        </div>
        <div class="bg-amber-50 rounded-xl shadow-sm border border-amber-100 p-4">
            <p class="text-xs text-amber-600 font-medium mb-1">Penyewa Aktif saat ini</p>
            <p class="text-xl font-bold text-amber-700">{{ $totalPenyewaAktif }}</p>
        </div>
        <div class="bg-slate-50 rounded-xl shadow-sm border border-slate-200 p-4">
            <p class="text-xs text-slate-600 font-medium mb-1">Selesai</p>
            <p class="text-xl font-bold text-slate-800">{{ $totalSelesai }}</p>
        </div>
        <div class="bg-red-50 rounded-xl shadow-sm border border-red-100 p-4">
            <p class="text-xs text-red-600 font-medium mb-1">Masa Habis</p>
            <p class="text-xl font-bold text-red-700">{{ $totalMasaHabis }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-6">
        <div class="p-6">
            <form action="{{ route('laporan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
                
                <div class="lg:col-span-2 flex gap-4">
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-slate-500 mb-1">Dari Tanggal</label>
                        <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-slate-500 mb-1">Sampai</label>
                        <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                    </div>
                </div>
                
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Penyewa</label>
                    <input type="text" name="nama_penyewa" value="{{ request('nama_penyewa') }}" placeholder="Ketik nama..." class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">iPhone</label>
                    <select name="iphone_id" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                        <option value="">Semua</option>
                        @foreach($iphones as $iphone)
                            <option value="{{ $iphone->id }}" {{ request('iphone_id') == $iphone->id ? 'selected' : '' }}>{{ $iphone->nama_iphone }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Status</label>
                    <select name="status_transaksi" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                        <option value="">Semua</option>
                        <option value="Sedang Sewa" {{ request('status_transaksi') === 'Sedang Sewa' ? 'selected' : '' }}>Sedang Sewa</option>
                        <option value="Masa Berlaku Habis" {{ request('status_transaksi') === 'Masa Berlaku Habis' ? 'selected' : '' }}>Masa Habis</option>
                        <option value="Selesai" {{ request('status_transaksi') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <div class="flex items-end flex-col justify-end space-y-2">
                    <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-slate-900 border border-transparent rounded-xl font-medium text-sm text-white hover:bg-slate-800 transition shadow-sm h-[42px]">
                        Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wider">
                        <th class="p-4 font-medium border-b border-slate-100">No. TRX</th>
                        <th class="p-4 font-medium border-b border-slate-100">Penyewa</th>
                        <th class="p-4 font-medium border-b border-slate-100">iPhone & Sewa</th>
                        <th class="p-4 font-medium border-b border-slate-100">Total / Komisi</th>
                        <th class="p-4 font-medium border-b border-slate-100">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($transaksis as $tx)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-4 font-medium text-slate-800">{{ $tx->no_transaksi }}</td>
                        <td class="p-4">
                            <p class="font-bold text-slate-800">{{ $tx->nama_penyewa }}</p>
                            <p class="text-xs text-slate-500">{{ $tx->no_hp_penyewa }}</p>
                        </td>
                        <td class="p-4">
                            <p class="font-medium text-slate-800">{{ $tx->iphone->nama_iphone ?? '-' }}</p>
                            <p class="text-xs text-slate-500">{{ $tx->tanggal_pinjam->format('d/m/Y') }} - {{ $tx->tanggal_kembali->format('d/m/Y') }} ({{ $tx->lama_sewa }} Hari)</p>
                        </td>
                        <td class="p-4">
                            <p class="font-bold text-blue-600">Rp {{ number_format($tx->total_harga, 0, ',', '.') }}</p>
                            @if($tx->sales_id)
                            <p class="text-xs text-emerald-600 font-medium">Komisi: Rp {{ number_format($tx->komisi_rp, 0, ',', '.') }}</p>
                            @endif
                        </td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $tx->status_badge_class }} whitespace-nowrap">
                                {{ $tx->status_transaksi }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-slate-500">Tidak ada data di periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>

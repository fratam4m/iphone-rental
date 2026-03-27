<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Data Transaksi Penyewaan') }}
            </h2>
            <a href="{{ route('transaksi.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-xl font-medium text-sm text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-sm transition whitespace-nowrap">
                <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Buat Transaksi
            </a>
        </div>
    </x-slot>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-6">
        <div class="p-6">
            <form action="{{ route('transaksi.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
                <div class="col-span-1 lg:col-span-2 flex gap-4">
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-slate-500 mb-1">Dari Tanggal</label>
                        <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-slate-500 mb-1">Sampai Tanggal</label>
                        <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                    </div>
                </div>
                
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Status</label>
                    <select name="status_transaksi" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                        <option value="">Semua Status</option>
                        <option value="Sedang Sewa" {{ request('status_transaksi') === 'Sedang Sewa' ? 'selected' : '' }}>Sedang Sewa</option>
                        <option value="Masa Berlaku Habis" {{ request('status_transaksi') === 'Masa Berlaku Habis' ? 'selected' : '' }}>Masa Berlaku Habis</option>
                        <option value="Selesai" {{ request('status_transaksi') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Dibatalkan" {{ request('status_transaksi') === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Nama Penyewa</label>
                    <input type="text" name="search_nama" value="{{ request('search_nama') }}" placeholder="Cari nama..." class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">iPhone</label>
                    <select name="iphone_id" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                        <option value="">Semua iPhone</option>
                        @foreach($iphones as $iphone)
                            <option value="{{ $iphone->id }}" {{ request('iphone_id') == $iphone->id ? 'selected' : '' }}>{{ $iphone->nama_iphone }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-slate-900 border border-transparent rounded-xl font-medium text-sm text-white hover:bg-slate-800 transition shadow-sm h-[42px]">
                        <i data-lucide="filter" class="w-4 h-4 mr-2"></i> Filter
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
                        <th class="p-4 font-medium border-b border-slate-100">Detail Transaksi</th>
                        <th class="p-4 font-medium border-b border-slate-100">iPhone</th>
                        <th class="p-4 font-medium border-b border-slate-100">Periode Sewa</th>
                        <th class="p-4 font-medium border-b border-slate-100">Total Harga</th>
                        <th class="p-4 font-medium border-b border-slate-100">Status</th>
                        <th class="p-4 font-medium border-b border-slate-100 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($transaksis as $tx)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-4">
                            <p class="font-bold text-slate-800">{{ $tx->no_transaksi }}</p>
                            <p class="text-slate-600 font-medium mt-1">{{ $tx->nama_penyewa }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">Sales: {{ $tx->sales->nama_sales ?? '-' }}</p>
                        </td>
                        <td class="p-4">
                            <div class="flex items-center space-x-3">
                                @if($tx->iphone && $tx->iphone->foto)
                                    <img src="{{ asset('storage/' . $tx->iphone->foto) }}" class="w-10 h-10 rounded-lg object-cover border border-slate-200">
                                @else
                                    <div class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400">
                                        <i data-lucide="smartphone" class="w-5 h-5"></i>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-medium text-slate-800">{{ $tx->iphone->nama_iphone ?? 'iPhone Dihapus' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-4">
                            <p class="text-slate-800">{{ $tx->tanggal_pinjam->format('d M Y') }} - {{ $tx->tanggal_kembali->format('d M Y') }}</p>
                            <p class="text-xs text-slate-500 font-medium mt-1">{{ $tx->lama_sewa }} Hari</p>
                        </td>
                        <td class="p-4">
                            <p class="font-bold text-blue-600">Rp {{ number_format($tx->total_harga, 0, ',', '.') }}</p>
                            @if($tx->komisi_rp > 0)
                            <p class="text-xs text-emerald-600 font-medium mt-1">Komisi: Rp {{ number_format($tx->komisi_rp, 0, ',', '.') }}</p>
                            @endif
                        </td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $tx->status_badge_class }} whitespace-nowrap">
                                {{ $tx->status_transaksi }}
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('transaksi.show', $tx) }}" class="text-slate-400 hover:text-blue-500 transition p-1" title="Detail">
                                    <i data-lucide="eye" class="w-5 h-5"></i>
                                </a>
                                @if(in_array($tx->status_transaksi, ['Sedang Sewa', 'Masa Berlaku Habis']))
                                <a href="{{ route('transaksi.edit', $tx) }}" class="text-slate-400 hover:text-indigo-500 transition p-1" title="Edit">
                                    <i data-lucide="edit" class="w-5 h-5"></i>
                                </a>
                                <form action="{{ route('transaksi.updateStatus', $tx) }}" method="POST" onsubmit="return confirm('Tandai transaksi ini sebagai Selesai? (Stok iPhone akan dikembalikan)');" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status_transaksi" value="Selesai">
                                    <button type="submit" class="text-slate-400 hover:text-emerald-500 transition p-1" title="Selesaikan">
                                        <i data-lucide="check-circle" class="w-5 h-5"></i>
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('transaksi.destroy', $tx) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?');" class="inline">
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
                        <td colspan="6" class="p-8 text-center text-slate-500">
                            <div class="flex flex-col items-center justify-center">
                                <i data-lucide="receipt" class="w-10 h-10 text-slate-300 mb-3"></i>
                                <p>Belum ada data transaksi yang sesuai filter.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($transaksis->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $transaksis->links() }}
        </div>
        @endif
    </div>
</x-app-layout>

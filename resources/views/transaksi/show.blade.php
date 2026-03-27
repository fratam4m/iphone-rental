<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('transaksi.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                    <i data-lucide="arrow-left" class="w-6 h-6"></i>
                </a>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Detail Transaksi') }}
                </h2>
            </div>
            
            <div class="flex items-center space-x-3">
                <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $transaksi->status_badge_class }}">
                    {{ $transaksi->status_transaksi }}
                </span>
                <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-white border border-slate-200 rounded-xl font-medium text-sm text-slate-700 hover:bg-slate-50 transition shadow-sm">
                    <i data-lucide="printer" class="w-4 h-4 mr-2"></i> Cetak Invoice
                </button>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto printable-area">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden relative">
            
            <!-- Background Decoration -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-blue-50 rounded-bl-[100px] -z-10 opacity-50"></div>

            <div class="p-8 sm:p-12">
                <!-- Header Invoice -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-slate-100 pb-8 mb-8">
                    <div>
                        <h1 class="text-3xl font-extrabold text-blue-600 tracking-tight">INVOICE</h1>
                        <p class="text-slate-500 font-medium mt-1">#{{ $transaksi->no_transaksi }}</p>
                    </div>
                    <div class="text-left sm:text-right mt-4 sm:mt-0">
                        <p class="text-sm text-slate-500 font-medium">Tanggal Dibuat</p>
                        <p class="text-slate-800 font-bold">{{ $transaksi->created_at->format('d F Y, H:i') }}</p>
                        <p class="text-xs text-slate-400 mt-1">Oleh: {{ $transaksi->user->name ?? 'Sistem' }}</p>
                    </div>
                </div>

                <!-- Info Pelanggan & Durasi -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                    <div>
                        <p class="text-sm text-slate-500 font-medium uppercase tracking-wider mb-2">Disewakan Kepada</p>
                        <h3 class="text-xl font-bold text-slate-800">{{ $transaksi->nama_penyewa }}</h3>
                        <p class="text-slate-600 mt-1 flex items-center">
                            <i data-lucide="phone" class="w-4 h-4 mr-2 text-slate-400"></i>
                            {{ $transaksi->no_hp_penyewa ?? 'Tidak ada nomor HP' }}
                        </p>
                        <p class="text-slate-600 mt-1 flex items-start">
                            <i data-lucide="map-pin" class="w-4 h-4 mr-2 text-slate-400 mt-1"></i>
                            <span class="flex-1">{{ $transaksi->alamat_penyewa ?? '-' }}</span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500 font-medium uppercase tracking-wider mb-2">Periode Sewa</p>
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 flex items-center justify-between">
                            <div>
                                <p class="text-xs text-slate-500 mb-1">Mulai</p>
                                <p class="font-bold text-slate-800">{{ $transaksi->tanggal_pinjam->format('d M Y') }}</p>
                            </div>
                            <i data-lucide="arrow-right" class="w-5 h-5 text-slate-300"></i>
                            <div class="text-right">
                                <p class="text-xs text-slate-500 mb-1">Kembali</p>
                                <p class="font-bold text-slate-800">{{ $transaksi->tanggal_kembali->format('d M Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detail Item -->
                <div class="mb-10">
                    <p class="text-sm text-slate-500 font-medium uppercase tracking-wider mb-3">Rincian Item</p>
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 text-xs text-slate-500 uppercase tracking-wider hidden sm:table-row">
                                <th class="p-4 font-medium rounded-l-xl">Deskripsi Item</th>
                                <th class="p-4 font-medium text-center">Harga / Hari</th>
                                <th class="p-4 font-medium text-center">Durasi</th>
                                <th class="p-4 font-medium text-right rounded-r-xl">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100/50">
                            <!-- Mobile View Card, Desktop View Row -->
                            <tr class="flex flex-col sm:table-row py-4 sm:py-0 border-b sm:border-0 border-slate-100">
                                <td class="px-0 sm:p-4 pb-2 sm:pb-4">
                                    <div class="flex items-center space-x-4">
                                        @if($transaksi->iphone && $transaksi->iphone->foto)
                                        <img src="{{ asset('storage/' . $transaksi->iphone->foto) }}" class="w-16 h-16 rounded-xl object-cover border border-slate-200">
                                        @else
                                        <div class="w-16 h-16 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400">
                                            <i data-lucide="smartphone" class="w-8 h-8"></i>
                                        </div>
                                        @endif
                                        <div>
                                            <p class="font-bold text-slate-800 text-lg sm:text-base">{{ $transaksi->iphone->nama_iphone ?? 'iPhone Dihapus' }}</p>
                                            <p class="text-sm text-slate-500 mt-0.5">Sewa Unit</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-0 sm:p-4 py-1 sm:py-4 text-left sm:text-center text-slate-600 flex justify-between sm:table-cell">
                                    <span class="sm:hidden font-medium">Harga/Hari:</span>
                                    <span>Rp {{ number_format($transaksi->harga_per_hari, 0, ',', '.') }}</span>
                                </td>
                                <td class="px-0 sm:p-4 py-1 sm:py-4 text-left sm:text-center text-slate-600 flex justify-between sm:table-cell">
                                    <span class="sm:hidden font-medium">Durasi:</span>
                                    <span>{{ $transaksi->lama_sewa }} Hari</span>
                                </td>
                                <td class="px-0 sm:p-4 pt-2 sm:pt-4 text-right font-bold flex justify-between sm:table-cell items-center text-lg sm:text-base text-slate-800 border-t sm:border-0 border-slate-100 mt-2 sm:mt-0">
                                    <span class="sm:hidden font-medium text-slate-500 text-sm">Subtotal:</span>
                                    <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Footer Totals -->
                <div class="flex flex-col sm:flex-row justify-between items-end border-t border-slate-100 pt-8 mt-4">
                    <div class="w-full sm:w-1/2 mb-6 sm:mb-0">
                        @if($transaksi->catatan)
                        <div class="mb-4">
                            <p class="text-xs text-slate-500 font-medium uppercase tracking-wider mb-1">Catatan</p>
                            <p class="text-sm text-slate-600 italic bg-slate-50 p-3 rounded-xl border border-slate-100">{{ $transaksi->catatan }}</p>
                        </div>
                        @endif

                        @if($transaksi->sales_id)
                        <div>
                            <p class="text-xs text-slate-500 font-medium uppercase tracking-wider mb-1">Informasi Affiliate</p>
                            <p class="text-sm text-slate-700 font-medium"><i data-lucide="award" class="w-4 h-4 inline text-blue-500 mr-1 pb-0.5"></i> {{ $transaksi->sales->nama_sales ?? 'Sales Terhapus' }}</p>
                            @if(auth()->user()->role === 'admin')
                            <p class="text-xs text-emerald-600 mt-1 font-medium bg-emerald-50 inline-block px-2 py-1 rounded-md">Komisi: Rp {{ number_format($transaksi->komisi_rp, 0, ',', '.') }} ({{ $transaksi->komisi_persen }}%)</p>
                            @endif
                        </div>
                        @endif
                    </div>

                    <div class="w-full sm:w-auto min-w-[250px] bg-slate-900 text-white p-6 rounded-2xl shadow-lg">
                        <p class="text-sm text-slate-400 mb-1 font-medium">Total Pembayaran</p>
                        <p class="text-4xl font-extrabold text-blue-400">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</p>
                    </div>
                </div>

            </div>
        </div>

        @if(in_array($transaksi->status_transaksi, ['Sedang Sewa', 'Masa Berlaku Habis']))
        <div class="mt-6 flex justify-end space-x-3 no-print">
            <a href="{{ route('transaksi.edit', $transaksi) }}" class="inline-flex items-center px-6 py-2.5 bg-white border border-slate-300 rounded-xl font-medium text-slate-700 hover:bg-slate-50 shadow-sm transition">
                <i data-lucide="edit" class="w-4 h-4 mr-2"></i> Edit Data
            </a>
            <form action="{{ route('transaksi.updateStatus', $transaksi) }}" method="POST" onsubmit="return confirm('Tandai transaksi ini sebagai Selesai? (Stok iPhone akan dikembalikan)');" class="inline">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status_transaksi" value="Selesai">
                <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-emerald-600 border border-transparent rounded-xl font-bold text-white hover:bg-emerald-700 shadow-sm transition">
                    <i data-lucide="check-circle" class="w-4 h-4 mr-2"></i> Konfirmasi Selesai
                </button>
            </form>
        </div>
        @endif
    </div>

    <!-- Add print styles -->
    <style>
        @media print {
            body { background: white; }
            .no-print, aside, header { display: none !important; }
            .printable-area { width: 100% !important; max-width: 100% !important; padding: 0 !important; margin: 0 !important; }
            .bg-slate-900 { background-color: #f8fafc !important; color: #0f172a !important; border: 2px solid #e2e8f0; }
            .text-blue-400 { color: #2563eb !important; }
            .bg-blue-50 { display: none; }
            .rounded-3xl { border-radius: 0; border: none; box-shadow: none; }
        }
    </style>
</x-app-layout>

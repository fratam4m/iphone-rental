<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <div class="text-sm text-slate-500">
                Halo, {{ auth()->user()->name }}
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Stats Cards Row 1: Stock & Rentals -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col items-center justify-center text-center">
                <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mb-4">
                    <i data-lucide="smartphone" class="w-6 h-6"></i>
                </div>
                <h3 class="text-slate-500 text-sm font-medium">Total Jenis iPhone</h3>
                <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalIphone }}</p>
            </div>
            
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col items-center justify-center text-center">
                <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                    <i data-lucide="package" class="w-6 h-6"></i>
                </div>
                <h3 class="text-slate-500 text-sm font-medium">Stok Tersedia</h3>
                <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalStok }}</p>
            </div>
            
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col items-center justify-center text-center">
                <div class="w-12 h-12 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                    <i data-lucide="rotate-cw" class="w-6 h-6"></i>
                </div>
                <h3 class="text-slate-500 text-sm font-medium">Sedang Disewa</h3>
                <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalDisewa }}</p>
            </div>
            
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col items-center justify-center text-center">
                <div class="w-12 h-12 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center mb-4">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <h3 class="text-slate-500 text-sm font-medium">Penyewa Aktif</h3>
                <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalPenyewaAktif }}</p>
            </div>
        </div>

        <!-- Stats Cards Row 2: Finances -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-slate-900 rounded-2xl shadow-lg border border-slate-800 p-6 relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/5 rounded-full blur-2xl"></div>
                <h3 class="text-slate-400 text-sm font-medium">Pendapatan Bersih</h3>
                <p class="text-2xl font-bold text-white mt-2">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                <h3 class="text-slate-500 text-sm font-medium">Komisi Sales</h3>
                <p class="text-2xl font-bold text-slate-800 mt-2">Rp {{ number_format($totalKomisi, 0, ',', '.') }}</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex justify-between items-center">
                <div>
                    <h3 class="text-slate-500 text-sm font-medium">Tx Hari Ini</h3>
                    <p class="text-2xl font-bold text-slate-800 mt-1">{{ $totalTransaksiHariIni }}</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-indigo-50 text-indigo-500 flex items-center justify-center">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                </div>
            </div>

            <div class="bg-red-50 rounded-2xl shadow-sm border border-red-100 p-6 flex justify-between items-center">
                <div>
                    <h3 class="text-red-600 text-sm font-medium">Masa Habis</h3>
                    <p class="text-2xl font-bold text-red-700 mt-1">{{ $totalMasaHabis }}</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Tables -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Latest Transactions -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="font-semibold text-slate-800">Transaksi Terbaru</h3>
                    <a href="{{ route('transaksi.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Lihat Semua</a>
                </div>
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wider">
                                <th class="p-4 font-medium">No Transaksi</th>
                                <th class="p-4 font-medium">Penyewa</th>
                                <th class="p-4 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($latestTransactions as $tx)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-4 text-slate-600 font-medium">{{ $tx->no_transaksi }}</td>
                                <td class="p-4">
                                    <p class="text-slate-800 font-medium">{{ $tx->nama_penyewa }}</p>
                                    <p class="text-slate-500 text-xs">{{ $tx->iphone->nama_iphone ?? '-' }}</p>
                                </td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $tx->status_badge_class }}">
                                        {{ $tx->status_transaksi }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="p-6 text-center text-slate-500 italic">Belum ada transaksi terbaru</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Overdue / Expiring -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center space-x-2">
                    <i data-lucide="clock" class="text-red-500 w-5 h-5"></i>
                    <h3 class="font-semibold text-slate-800">Masa Sewa Habis / Hampir Habis</h3>
                </div>
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-xs text-slate-500 uppercase tracking-wider">
                                <th class="p-4 font-medium">Penyewa</th>
                                <th class="p-4 font-medium">Batas Waktu</th>
                                <th class="p-4 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($masaHabisTransactions as $tx)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-4">
                                    <p class="text-slate-800 font-medium">{{ $tx->nama_penyewa }}</p>
                                    <p class="text-slate-500 text-xs">{{ $tx->no_hp_penyewa }}</p>
                                </td>
                                <td class="p-4">
                                    <p class="text-red-600 font-medium">{{ $tx->tanggal_kembali->format('d M Y') }}</p>
                                </td>
                                <td class="p-4 text-right">
                                    <a href="{{ route('transaksi.show', $tx) }}" class="inline-flex items-center px-3 py-1 bg-white border border-slate-200 rounded-lg text-xs font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-sm transition">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="p-10 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="bg-emerald-100 text-emerald-500 rounded-full p-3 mb-3">
                                            <i data-lucide="check" class="w-6 h-6"></i>
                                        </div>
                                        <p class="text-slate-600 font-medium">Semua aman terkendali</p>
                                        <p class="text-slate-500 text-sm mt-1">Tidak ada transaksi yang jatuh tempo</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Data Penyewa Berdasarkan Hari Pengambilan') }}
        </h2>
    </x-slot>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-6">
        <div class="p-6">
            <form action="{{ route('laporan.penyewa_harian') }}" method="GET" class="grid grid-cols-1 md:grid-cols-6 lg:grid-cols-8 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Periode</label>
                    <select name="periode" id="periode" onchange="togglePeriodeFields()" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                        <option value="harian" {{ request('periode', 'harian') == 'harian' ? 'selected' : '' }}>Harian</option>
                        <option value="minggu" {{ request('periode') == 'minggu' ? 'selected' : '' }}>Minggu</option>
                        <option value="bulan" {{ request('periode') == 'bulan' ? 'selected' : '' }}>Bulan</option>
                        <option value="tahun" {{ request('periode') == 'tahun' ? 'selected' : '' }}>Tahun</option>
                    </select>
                </div>

                <!-- Harian fields -->
                <div id="harian-fields" class="md:col-span-2 flex gap-4 {{ request('periode', 'harian') != 'harian' ? 'hidden' : '' }}">
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-slate-500 mb-1">Dari Tanggal</label>
                        <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-slate-500 mb-1">Sampai</label>
                        <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                    </div>
                </div>

                <!-- Minggu field with bulan + week select -->
                <div id="minggu-bulan" class="md:col-span-2 flex gap-4 {{ request('periode') != 'minggu' ? 'hidden' : '' }}">
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-slate-500 mb-1">Bulan (YYYY-MM)</label>
                        <input type="month" name="bulan_minggu" value="{{ request('bulan_minggu') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-slate-500 mb-1">Minggu Ke</label>
                        <select name="minggu_ke" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                            <option value="">Semua Minggu</option>
                            <option value="1" {{ request('minggu_ke') == '1' ? 'selected' : '' }}>Minggu 1</option>
                            <option value="2" {{ request('minggu_ke') == '2' ? 'selected' : '' }}>Minggu 2</option>
                            <option value="3" {{ request('minggu_ke') == '3' ? 'selected' : '' }}>Minggu 3</option>
                            <option value="4" {{ request('minggu_ke') == '4' ? 'selected' : '' }}>Minggu 4</option>
                        </select>
                    </div>
                </div>

                <!-- Bulan field -->
                <div id="bulan-field" class="{{ request('periode') != 'bulan' ? 'hidden' : '' }}">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Bulan (YYYY-MM)</label>
                    <input type="month" name="bulan" value="{{ request('bulan') }}" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                </div>

                <!-- Tahun field -->
                <div id="tahun-field" class="{{ request('periode') != 'tahun' ? 'hidden' : '' }}">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Tahun</label>
                    <input type="number" name="tahun" value="{{ request('tahun') }}" min="2000" max="2030" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm">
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
                        <option value="">Semua Status</option>
                        <option value="Sedang Sewa" {{ request('status_transaksi') == 'Sedang Sewa' ? 'selected' : '' }}>Sedang Sewa</option>
                        <option value="Selesai" {{ request('status_transaksi') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Masa Berlaku Habis" {{ request('status_transaksi') == 'Masa Berlaku Habis' ? 'selected' : '' }}>Masa Berlaku Habis</option>
                    </select>
                </div>

                <div class="flex items-end md:col-span-2">
                    <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-slate-900 border border-transparent rounded-xl font-medium text-sm text-white hover:bg-slate-800 transition shadow-sm h-[42px]">
                        <i data-lucide="search" class="w-4 h-4 mr-1.5"></i>
                        Filter Data
                    </button>
                </div>
            </form>

            <script>
                function togglePeriodeFields() {
                    const periode = document.getElementById('periode').value;
                    document.getElementById('harian-fields').classList.toggle('hidden', periode !== 'harian');
                    document.getElementById('minggu-field').classList.toggle('hidden', periode !== 'minggu');
                    document.getElementById('bulan-field').classList.toggle('hidden', periode !== 'bulan');
                    document.getElementById('tahun-field').classList.toggle('hidden', periode !== 'tahun');
                }
                // Run on load to set initial state
                document.addEventListener('DOMContentLoaded', togglePeriodeFields);
            </script>
        </div>
    </div>

    <!-- Grouped lists by Day -->
    <div class="space-y-6">
        @forelse($groupedTransaksis as $hari => $transaksis)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden filter drop-shadow-sm transition hover:shadow-md">
            <!-- Header Hari -->
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                        <i data-lucide="calendar" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-bold text-lg text-slate-800">{{ $hari }}</h3>
                </div>
                <div class="flex space-x-4 text-sm text-slate-500">
                    <span class="font-medium bg-white px-3 py-1 rounded-full border border-slate-200">{{ $transaksis->count() }} Transaksi</span>
                </div>
            </div>

            <!-- List Penyewa -->
            <div class="divide-y divide-slate-100 p-0 m-0">
                @foreach($transaksis as $tx)
                <div class="p-6 flex flex-col md:flex-row md:items-center justify-between hover:bg-slate-50/50 transition">
                    <div class="flex items-start space-x-4">
                        @if($tx->iphone && $tx->iphone->foto)
                            <img src="{{ asset('storage/' . $tx->iphone->foto) }}" class="w-14 h-14 rounded-xl object-cover border border-slate-200 shadow-sm flex-shrink-0">
                        @else
                            <div class="w-14 h-14 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 border border-slate-200 flex-shrink-0">
                                <i data-lucide="smartphone" class="w-6 h-6"></i>
                            </div>
                        @endif
                        
                        <div>
                            <div class="flex items-center space-x-2">
                                <h4 class="font-bold text-slate-800 text-lg">{{ $tx->nama_penyewa }}</h4>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $tx->status_badge_class }}">{{ $tx->status_transaksi }}</span>
                            </div>
                            <p class="text-sm text-slate-500 mt-1 flex items-center">
                                <i data-lucide="phone" class="w-3.5 h-3.5 mr-1.5 text-slate-400"></i> {{ $tx->no_hp_penyewa ?? 'Tidak ada nomor HP' }}
                            </p>
                            <p class="text-sm font-medium text-slate-700 mt-1"><span class="text-slate-500 font-normal">Sewa Item:</span> {{ $tx->iphone->nama_iphone ?? 'iPhone Dihapus' }}</p>
                            
                            @if(in_array($tx->status_transaksi, ['Sedang Sewa', 'Masa Berlaku Habis']))
                            <p class="text-xs text-red-500 mt-2 font-medium bg-red-50 inline-block px-2 py-1 rounded">Batas Pengembalian: {{ $tx->tanggal_kembali->format('d M Y') }}</p>
                            @else
                            <p class="text-xs text-emerald-500 mt-2 font-medium bg-emerald-50 inline-block px-2 py-1 rounded">Disewa Tanggal: {{ $tx->tanggal_pinjam->format('d M Y') }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 md:mt-0 pt-4 md:pt-0 border-t md:border-0 border-slate-100 flex md:flex-col items-center md:items-end justify-between md:justify-center">
                        <div class="text-left md:text-right">
                            <p class="text-xs text-slate-500 font-medium uppercase tracking-wider mb-1">TRX ID</p>
                            <p class="font-bold text-slate-700">{{ $tx->no_transaksi }}</p>
                        </div>
                        <a href="{{ route('transaksi.show', $tx) }}" class="mt-2 inline-flex items-center px-4 py-1.5 bg-blue-50 border border-blue-100 rounded-lg text-sm font-medium text-blue-700 hover:bg-blue-100 transition shadow-sm">
                            Lihat Detail
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-12 text-center">
            <div class="w-16 h-16 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="calendar-x" class="w-8 h-8"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Tidak ada data</h3>
            <p class="text-slate-500 mt-1">Belum ada transaksi di rentang tanggal ini.</p>
        </div>
        @endforelse
    </div>
</x-app-layout>

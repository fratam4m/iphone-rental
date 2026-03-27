<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('transaksi.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                <i data-lucide="arrow-left" class="w-6 h-6"></i>
            </a>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Edit Transaksi') }}: {{ $transaksi->no_transaksi }}
            </h2>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto">
        <form action="{{ route('transaksi.update', $transaksi) }}" method="POST" id="transaksiForm">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column: Form Fields -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                            <h3 class="font-semibold text-slate-800">Data Penyewa</h3>
                        </div>
                        <div class="p-6 space-y-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap Penyewa <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_penyewa" value="{{ old('nama_penyewa', $transaksi->nama_penyewa) }}" required class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">
                                @error('nama_penyewa') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Nomor HP</label>
                                <input type="text" name="no_hp_penyewa" value="{{ old('no_hp_penyewa', $transaksi->no_hp_penyewa) }}" class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                                <textarea name="alamat_penyewa" rows="3" required class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">{{ old('alamat_penyewa', $transaksi->alamat_penyewa) }}</textarea>
                                @error('alamat_penyewa') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                            <h3 class="font-semibold text-slate-800">Detail Sewa</h3>
                        </div>
                        <div class="p-6 space-y-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Pilih iPhone <span class="text-red-500">*</span></label>
                                <select name="iphone_id" id="iphone_id" required class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">
                                    <option value="" data-harga="0">-- Pilih iPhone --</option>
                                    @foreach($iphones as $iphone)
                                    <!-- Only show if stock available or it's currently selected in this transaction -->
                                    @if($iphone->stok > 0 || $iphone->id == $transaksi->iphone_id)
                                    <option value="{{ $iphone->id }}" data-harga="{{ $iphone->harga_sewa_per_hari }}" {{ old('iphone_id', $transaksi->iphone_id) == $iphone->id ? 'selected' : '' }}>
                                        {{ $iphone->nama_iphone }} ({{ $iphone->id == $transaksi->iphone_id ? 'Pilihan Saat Ini' : 'Stok: '.$iphone->stok }}) - Rp {{ number_format($iphone->harga_sewa_per_hari, 0, ',', '.') }}/hari
                                    </option>
                                    @endif
                                    @endforeach
                                </select>
                                @error('iphone_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Mulai Pinjam <span class="text-red-500">*</span></label>
                                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ old('tanggal_pinjam', $transaksi->tanggal_pinjam->format('Y-m-d')) }}" required class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">
                                    @error('tanggal_pinjam') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Kembali <span class="text-red-500">*</span></label>
                                    <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="{{ old('tanggal_kembali', $transaksi->tanggal_kembali->format('Y-m-d')) }}" required class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">
                                    @error('tanggal_kembali') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Sales / Affiliate (Opsional)</label>
                                <select name="sales_id" id="sales_id" class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">
                                    <option value="" data-komisi="0">-- Tanpa Sales --</option>
                                    @foreach($sales as $sales_item)
                                    <option value="{{ $sales_item->id }}" data-komisi="{{ $sales_item->komisi_persen }}" {{ old('sales_id', $transaksi->sales_id) == $sales_item->id ? 'selected' : '' }}>
                                        {{ $sales_item->nama_sales }} (Komisi: {{ $sales_item->komisi_persen }}%)
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Catatan Tambahan</label>
                                <textarea name="catatan" rows="3" class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">{{ old('catatan', $transaksi->catatan) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Summary Box -->
                <div class="lg:col-span-1">
                    <div class="bg-slate-900 rounded-2xl shadow-lg border border-slate-800 p-6 sticky top-6">
                        <h3 class="font-bold text-white text-lg mb-6 flex items-center">
                            <i data-lucide="calculator" class="w-5 h-5 mr-3 text-blue-400"></i>
                            Ringkasan Transaksi
                        </h3>

                        <div class="space-y-4 mb-6 relative">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-400">Harga per Hari</span>
                                <span class="font-medium text-white" id="summary_harga">Rp 0</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-400">Lama Sewa</span>
                                <span class="font-medium text-white"><span id="summary_lama">1</span> Hari</span>
                            </div>
                            
                            <hr class="border-slate-800">
                            
                            <div class="flex justify-between items-center text-lg">
                                <span class="text-slate-300 font-medium">Total Harga</span>
                                <span class="font-bold text-blue-400 text-2xl" id="summary_total">Rp 0</span>
                            </div>

                            <hr class="border-slate-800">

                            <div class="flex justify-between text-sm">
                                <span class="text-emerald-400/80">Est. Komisi Sales (<span id="summary_komisi_persen">0</span>%)</span>
                                <span class="font-medium text-emerald-400" id="summary_komisi_rp">Rp 0</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full px-5 py-3.5 bg-blue-600 border border-transparent rounded-xl text-sm font-bold text-white hover:bg-blue-700 shadow-sm transition flex justify-center items-center group">
                            <i data-lucide="save" class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform"></i>
                            Perbarui Transaksi
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const iphoneSelect = document.getElementById('iphone_id');
            const salesSelect = document.getElementById('sales_id');
            const pinjamInput = document.getElementById('tanggal_pinjam');
            const kembaliInput = document.getElementById('tanggal_kembali');

            const summaryHarga = document.getElementById('summary_harga');
            const summaryLama = document.getElementById('summary_lama');
            const summaryTotal = document.getElementById('summary_total');
            const summaryKomisiPersen = document.getElementById('summary_komisi_persen');
            const summaryKomisiRp = document.getElementById('summary_komisi_rp');

            function calculate() {
                // Harga Per Hari
                const selectedIphone = iphoneSelect.options[iphoneSelect.selectedIndex];
                const hargaPerHari = selectedIphone ? parseInt(selectedIphone.getAttribute('data-harga')) || 0 : 0;

                // Lama Sewa
                const d1 = new Date(pinjamInput.value);
                const d2 = new Date(kembaliInput.value);
                let diffTime = Math.abs(d2 - d1);
                let lamaSewa = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                
                if (d2 < d1) lamaSewa = 0;
                else if (lamaSewa === 0) lamaSewa = 1;

                const totalHarga = hargaPerHari * lamaSewa;

                // Komisi
                const selectedSales = salesSelect.options[salesSelect.selectedIndex];
                const komisiPersen = selectedSales ? parseFloat(selectedSales.getAttribute('data-komisi')) || 0 : 0;
                const komisiRp = totalHarga * (komisiPersen / 100);

                // Update UI
                summaryHarga.innerText = 'Rp ' + hargaPerHari.toLocaleString('id-ID');
                summaryLama.innerText = lamaSewa;
                summaryTotal.innerText = 'Rp ' + totalHarga.toLocaleString('id-ID');
                summaryKomisiPersen.innerText = komisiPersen;
                summaryKomisiRp.innerText = 'Rp ' + komisiRp.toLocaleString('id-ID');
            }

            iphoneSelect.addEventListener('change', calculate);
            salesSelect.addEventListener('change', calculate);
            pinjamInput.addEventListener('change', calculate);
            kembaliInput.addEventListener('change', calculate);

            calculate();
        });
    </script>
</x-app-layout>

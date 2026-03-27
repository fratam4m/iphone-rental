<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('iphones.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                <i data-lucide="arrow-left" class="w-6 h-6"></i>
            </a>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Edit Data iPhone') }}: {{ $iphone->nama_iphone }}
            </h2>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <form action="{{ route('iphones.update', $iphone) }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nama iPhone <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_iphone" value="{{ old('nama_iphone', $iphone->nama_iphone) }}" required class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">
                            @error('nama_iphone') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Merek <span class="text-red-500">*</span></label>
                            <input type="text" name="merek" value="{{ old('merek', $iphone->merek) }}" required class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">
                            @error('merek') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Warna</label>
                                <input type="text" name="warna" value="{{ old('warna', $iphone->warna) }}" class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Kapasitas</label>
                                <input type="text" name="kapasitas" value="{{ old('kapasitas', $iphone->kapasitas) }}" class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Harga Sewa / Hari <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-slate-500 sm:text-sm">Rp</span>
                                </div>
                                <input type="number" name="harga_sewa_per_hari" value="{{ old('harga_sewa_per_hari', intval($iphone->harga_sewa_per_hari)) }}" required min="0" class="pl-10 w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">
                            </div>
                            @error('harga_sewa_per_hari') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Stok Saat Ini <span class="text-red-500">*</span></label>
                                <input type="number" name="stok" value="{{ old('stok', $iphone->stok) }}" required min="0" class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">
                                @error('stok') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Status Unit <span class="text-red-500">*</span></label>
                                <select name="status_unit" required class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">
                                    <option value="Tersedia" {{ old('status_unit', $iphone->status_unit) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="Disewa" {{ old('status_unit', $iphone->status_unit) == 'Disewa' ? 'selected' : '' }}>Disewa</option>
                                    <option value="Maintenance" {{ old('status_unit', $iphone->status_unit) == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Foto Unit</label>
                            @if($iphone->foto)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $iphone->foto) }}" alt="{{ $iphone->nama_iphone }}" class="w-24 h-24 object-cover rounded-xl border border-slate-200 shadow-sm">
                            </div>
                            @endif
                            <input type="file" name="foto" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
                            <p class="mt-1 text-xs text-slate-500">Kosongkan jika tidak ingin mengubah foto. Format: JPG, PNG.</p>
                            @error('foto') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Tambahan</label>
                            <textarea name="deskripsi" rows="3" class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">{{ old('deskripsi', $iphone->deskripsi) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-slate-100 flex justify-end space-x-3">
                    <a href="{{ route('iphones.index') }}" class="px-5 py-2.5 bg-white border border-slate-300 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50 shadow-sm transition">Batal</a>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 border border-transparent rounded-xl text-sm font-medium text-white hover:bg-blue-700 shadow-sm transition flex items-center">
                        <i data-lucide="save" class="w-4 h-4 mr-2"></i> Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

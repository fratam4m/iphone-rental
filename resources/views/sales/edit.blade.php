<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('sales.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                <i data-lucide="arrow-left" class="w-6 h-6"></i>
            </a>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Edit Data Sales') }}: {{ $sale->nama_sales }}
            </h2>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <form action="{{ route('sales.update', $sale) }}" method="POST" class="p-6 sm:p-8 space-y-6">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Sales <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_sales" value="{{ old('nama_sales', $sale->nama_sales) }}" required class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">
                    @error('nama_sales') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nomor HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $sale->no_hp) }}" class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">
                        @error('no_hp') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Komisi (%) <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" name="komisi_persen" value="{{ old('komisi_persen', floatval($sale->komisi_persen)) }}" required min="0" max="100" class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">
                        @error('komisi_persen') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Status Aktif <span class="text-red-500">*</span></label>
                    <select name="status_aktif" required class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">
                        <option value="1" {{ old('status_aktif', $sale->status_aktif) == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('status_aktif', $sale->status_aktif) == '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Keterangan Tambahan</label>
                    <textarea name="keterangan" rows="3" class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 shadow-sm sm:text-sm">{{ old('keterangan', $sale->keterangan) }}</textarea>
                </div>

                <div class="pt-6 border-t border-slate-100 flex justify-end space-x-3">
                    <a href="{{ route('sales.index') }}" class="px-5 py-2.5 bg-white border border-slate-300 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50 shadow-sm transition">Batal</a>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 border border-transparent rounded-xl text-sm font-medium text-white hover:bg-blue-700 shadow-sm transition flex items-center">
                        <i data-lucide="save" class="w-4 h-4 mr-2"></i> Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

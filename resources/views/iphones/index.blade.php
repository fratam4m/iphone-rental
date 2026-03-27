<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Data Jenis iPhone') }}
            </h2>
            <a href="{{ route('iphones.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-xl font-medium text-sm text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-sm transition">
                <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah Data
            </a>
        </div>
    </x-slot>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <form action="{{ route('iphones.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari unit iPhone..." class="pl-10 w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm transition">
                </div>
                <div class="w-full sm:w-48">
                    <select name="status" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 shadow-sm transition">
                        <option value="">Semua Status</option>
                        <option value="Tersedia" {{ request('status') === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Disewa" {{ request('status') === 'Disewa' ? 'selected' : '' }}>Disewa</option>
                        <option value="Maintenance" {{ request('status') === 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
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
                        <th class="p-4 font-medium border-b border-slate-100">Gambar</th>
                        <th class="p-4 font-medium border-b border-slate-100">Informasi Unit</th>
                        <th class="p-4 font-medium border-b border-slate-100">Harga Sewa / Hari</th>
                        <th class="p-4 font-medium border-b border-slate-100">Stok</th>
                        <th class="p-4 font-medium border-b border-slate-100">Status</th>
                        <th class="p-4 font-medium border-b border-slate-100 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($iphones as $iphone)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-4">
                            @if($iphone->foto)
                            <img src="{{ asset('storage/' . $iphone->foto) }}" alt="{{ $iphone->nama_iphone }}" class="w-16 h-16 object-cover rounded-xl shadow-sm border border-slate-200">
                            @else
                            <div class="w-16 h-16 bg-slate-100 rounded-xl flex items-center justify-center border border-slate-200 text-slate-400">
                                <i data-lucide="image" class="w-6 h-6"></i>
                            </div>
                            @endif
                        </td>
                        <td class="p-4">
                            <div class="font-bold text-slate-800 text-base">{{ $iphone->nama_iphone }}</div>
                            <div class="text-slate-500 mt-0.5 space-x-2">
                                <span>{{ $iphone->kapasitas }}</span>
                                <span class="text-slate-300">•</span>
                                <span>{{ $iphone->warna ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="p-4 font-medium text-slate-700">Rp {{ number_format($iphone->harga_sewa_per_hari, 0, ',', '.') }}</td>
                        <td class="p-4">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full {{ $iphone->stok > 0 ? 'bg-blue-50 text-blue-700 font-bold' : 'bg-red-50 text-red-600 font-bold' }}">
                                {{ $iphone->stok }}
                            </span>
                        </td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ $iphone->status_unit === 'Tersedia' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                {{ $iphone->status_unit === 'Disewa' ? 'bg-amber-100 text-amber-800' : '' }}
                                {{ $iphone->status_unit === 'Maintenance' ? 'bg-red-100 text-red-800' : '' }}
                            ">
                                {{ $iphone->status_unit }}
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('iphones.show', $iphone) }}" class="text-slate-400 hover:text-blue-500 transition p-1" title="Detail">
                                    <i data-lucide="eye" class="w-5 h-5"></i>
                                </a>
                                <a href="{{ route('iphones.edit', $iphone) }}" class="text-slate-400 hover:text-indigo-500 transition p-1" title="Edit">
                                    <i data-lucide="edit" class="w-5 h-5"></i>
                                </a>
                                <form action="{{ route('iphones.destroy', $iphone) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');" class="inline">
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
                                <i data-lucide="database" class="w-10 h-10 text-slate-300 mb-3"></i>
                                <p>Tidak ada data iPhone yang ditemukan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($iphones->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $iphones->links() }}
        </div>
        @endif
    </div>
</x-app-layout>

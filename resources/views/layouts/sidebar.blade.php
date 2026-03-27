<aside class="flex-shrink-0 w-64 bg-slate-900 text-slate-300 hidden md:block">
    <div class="h-full flex flex-col">
        <!-- Logo -->
        <div class="h-16 flex items-center px-6 border-b border-slate-800 bg-slate-950/50">
            <span class="text-xl font-bold text-white tracking-wide">iRental<span class="text-blue-500">Pro</span></span>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="layout-dashboard" class="mr-3 h-5 w-5 {{ request()->routeIs('dashboard') ? 'text-blue-400' : 'text-slate-400 group-hover:text-white' }}"></i>
                Dashboard
            </a>

            @if(auth()->user()->role === 'admin')
            <div class="pt-4 pb-2">
                <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Master Data</p>
            </div>
            <a href="{{ route('iphones.index') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('iphones.*') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="smartphone" class="mr-3 h-5 w-5 {{ request()->routeIs('iphones.*') ? 'text-blue-400' : 'text-slate-400 group-hover:text-white' }}"></i>
                Jenis iPhone
            </a>
            <a href="{{ route('sales.index') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('sales.*') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="users" class="mr-3 h-5 w-5 {{ request()->routeIs('sales.*') ? 'text-blue-400' : 'text-slate-400 group-hover:text-white' }}"></i>
                Sales / Affiliate
            </a>
            <a href="{{ route('users.index') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('users.*') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="user-cog" class="mr-3 h-5 w-5 {{ request()->routeIs('users.*') ? 'text-blue-400' : 'text-slate-400 group-hover:text-white' }}"></i>
                Data User
            </a>
            @endif

            <div class="pt-4 pb-2">
                <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Transaksi</p>
            </div>
            <a href="{{ route('transaksi.index') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('transaksi.*') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="receipt" class="mr-3 h-5 w-5 {{ request()->routeIs('transaksi.*') ? 'text-blue-400' : 'text-slate-400 group-hover:text-white' }}"></i>
                Penyewaan
            </a>

            <div class="pt-4 pb-2">
                <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Laporan</p>
            </div>
            <a href="{{ route('laporan.index') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('laporan.index') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="file-bar-chart" class="mr-3 h-5 w-5 {{ request()->routeIs('laporan.index') ? 'text-blue-400' : 'text-slate-400 group-hover:text-white' }}"></i>
                Laporan Transaksi
            </a>
            <a href="{{ route('laporan.penyewa_harian') }}" class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('laporan.penyewa_harian') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="calendar-days" class="mr-3 h-5 w-5 {{ request()->routeIs('laporan.penyewa_harian') ? 'text-blue-400' : 'text-slate-400 group-hover:text-white' }}"></i>
                Penyewa per Hari
            </a>
        </nav>
    </div>
</aside>

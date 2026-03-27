<header class="h-16 flex justify-between items-center px-6 bg-white border-b border-slate-200">
    <div class="flex items-center">
        <!-- Mobile menu button -->
        <button class="text-slate-500 hover:text-slate-600 mr-4 md:hidden">
            <i data-lucide="menu" class="h-6 w-6"></i>
        </button>
        <span class="text-sm font-medium text-slate-500 bg-slate-100 px-3 py-1 rounded-full uppercase tracking-wider">
            {{ auth()->user()->role }}
        </span>
    </div>

    <!-- User Dropdown Menu -->
    <div class="flex items-center space-x-4">
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center space-x-2 text-slate-600 hover:text-slate-900 focus:outline-none">
                <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                <i data-lucide="chevron-down" class="h-4 w-4"></i>
            </button>
            <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-100 py-1 z-50" style="display: none;">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<nav class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/80 shadow-sm" aria-label="Navigasi Utama">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4 py-3.5">
            <!-- Brand & Menu Links -->
            <div class="flex flex-wrap items-center gap-6 sm:gap-8">
                <a href="{{ route('products.index') }}" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-sm shadow-indigo-200 group-hover:bg-indigo-700 transition-colors">
                        <span class="material-icons text-[20px]" aria-hidden="true">menu_book</span>
                    </div>
                    <span class="font-bold text-lg tracking-tight text-slate-900">
                        Toko <span class="text-indigo-600">Buku</span>
                    </span>
                </a>

                <div class="flex flex-wrap items-center gap-1.5 text-sm font-medium">
                    <a href="{{ route('products.index') }}"
                       @if (request()->routeIs('products.*')) aria-current="page" @endif
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl transition-all duration-150 {{ request()->routeIs('products.*') ? 'bg-indigo-50 text-indigo-700 font-semibold border border-indigo-100/80 shadow-sm shadow-indigo-100/50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 border border-transparent' }}">
                        <span class="material-icons text-[18px] {{ request()->routeIs('products.*') ? 'text-indigo-600' : 'text-slate-400' }}" aria-hidden="true">inventory_2</span>
                        Item/Produk
                    </a>
                    <a href="{{ route('transactions.index') }}"
                       @if (request()->routeIs('transactions.index')) aria-current="page" @endif
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl transition-all duration-150 {{ request()->routeIs('transactions.index') ? 'bg-indigo-50 text-indigo-700 font-semibold border border-indigo-100/80 shadow-sm shadow-indigo-100/50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 border border-transparent' }}">
                        <span class="material-icons text-[18px] {{ request()->routeIs('transactions.index') ? 'text-indigo-600' : 'text-slate-400' }}" aria-hidden="true">point_of_sale</span>
                        Transaksi
                    </a>
                    <a href="{{ route('transactions.history') }}"
                       @if (request()->routeIs('transactions.history')) aria-current="page" @endif
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl transition-all duration-150 {{ request()->routeIs('transactions.history') ? 'bg-indigo-50 text-indigo-700 font-semibold border border-indigo-100/80 shadow-sm shadow-indigo-100/50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 border border-transparent' }}">
                        <span class="material-icons text-[18px] {{ request()->routeIs('transactions.history') ? 'text-indigo-600' : 'text-slate-400' }}" aria-hidden="true">receipt_long</span>
                        Riwayat
                    </a>
                </div>
            </div>

            <!-- Logout -->
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm font-medium text-rose-600 bg-white hover:bg-rose-50 border border-slate-200/80 hover:border-rose-200 shadow-sm transition-all duration-150 cursor-pointer">
                    <span class="material-icons text-[18px]" aria-hidden="true">logout</span>
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>
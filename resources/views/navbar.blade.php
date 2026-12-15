<nav class="bg-white border-b border-slate-200 shadow-sm mb-6" aria-label="Navigasi Utama">
    <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap justify-between items-center gap-4">
        <div class="flex flex-wrap items-center gap-6 sm:gap-8">
            <span class="font-bold text-lg text-indigo-600 tracking-wide flex items-center gap-2">
                <span class="material-icons text-xl" aria-hidden="true">menu_book</span>
                Toko Buku
            </span>
            <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-sm font-medium">
                <a href="{{ route('products.index') }}"
                   @if (request()->routeIs('products.*')) aria-current="page" @endif
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('products.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    <span class="material-icons text-base" aria-hidden="true">inventory_2</span>
                    Item/Produk
                </a>
                <a href="{{ route('transactions.index') }}"
                   @if (request()->routeIs('transactions.index')) aria-current="page" @endif
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('transactions.index') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    <span class="material-icons text-base" aria-hidden="true">point_of_sale</span>
                    Transaksi
                </a>
                <a href="{{ route('transactions.history') }}"
                   @if (request()->routeIs('transactions.history')) aria-current="page" @endif
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('transactions.history') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    <span class="material-icons text-base" aria-hidden="true">receipt_long</span>
                    Riwayat
                </a>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                <span class="material-icons text-base" aria-hidden="true">logout</span>
                Logout
            </button>
        </form>
    </div>
</nav>

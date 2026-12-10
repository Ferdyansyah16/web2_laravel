<header class="bg-white shadow-sm mb-6 border-b border-gray-200">
    <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap justify-between items-center gap-4">
        <div class="flex flex-wrap items-center gap-6">
            <span class="font-bold text-lg text-blue-600 tracking-wide">Toko Buku</span>
            <nav aria-label="Navigasi Utama" class="flex flex-wrap items-center gap-2 sm:gap-4 text-sm font-medium">
                <a href="{{ route('products.index') }}"
                   @if (request()->routeIs('products.*')) aria-current="page" @endif
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('products.*') ? 'bg-blue-50 text-blue-700 font-semibold underline decoration-2 underline-offset-4' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                    <span class="material-icons text-base" aria-hidden="true">inventory_2</span>
                    Item/Produk
                </a>
                <a href="{{ route('transactions.index') }}"
                   @if (request()->routeIs('transactions.index')) aria-current="page" @endif
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('transactions.index') ? 'bg-blue-50 text-blue-700 font-semibold underline decoration-2 underline-offset-4' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                    <span class="material-icons text-base" aria-hidden="true">point_of_sale</span>
                    Transaksi
                </a>
                <a href="{{ route('transactions.history') }}"
                   @if (request()->routeIs('transactions.history')) aria-current="page" @endif
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('transactions.history') ? 'bg-blue-50 text-blue-700 font-semibold underline decoration-2 underline-offset-4' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                    <span class="material-icons text-base" aria-hidden="true">receipt_long</span>
                    Riwayat
                </a>
            </nav>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 transition">
                <span class="material-icons text-base" aria-hidden="true">logout</span>
                Logout
            </button>
        </form>
    </div>
</header>

<nav class="bg-white shadow-sm mb-6">
    <div class="w-full px-6 py-3 flex justify-between items-center">
        <div class="flex items-center gap-8">
            <span class="font-bold text-lg text-blue-600 tracking-wide">Toko Buku</span>
            <div class="flex gap-5 text-sm font-medium">
                <a href="{{ route('products.index') }}" 
                class="{{ request()->routeIs('products.index') ? 'text-blue-600' : 'text-gray-600' }}">
                <span class="material-icons text-base">inventory_2</span>
                Buku
                </a>
                <a href="#" 
                class="{{ request()->routeIs('products.index') ? 'text-blue-600' : 'text-gray-600' }}">
                <span class="material-icons text-base">receipt_long</span>
                Transaksi
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-blue-600 hover:text-gray-600 flex items-center gap-1 transition">
                        <span class="material-icons text-base">logout</span>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
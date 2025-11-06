<div class="container mx-auto px-4 py-8">
    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <nav class="mb-8 text-sm">
        <a href="{{ route('home') }}" wire:navigate class="text-blue-600 hover:underline">Home</a>
        <span class="mx-2">/</span>
        <a href="{{ route('home') }}" wire:navigate class="text-blue-600 hover:underline">Produk</a>
        <span class="mx-2">/</span>
        <span class="text-gray-600">{{ $product->name }}</span>
    </nav>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8">

            <div class="space-y-4">
                @if($product->image)
                    <img 
                        src="{{ Storage::url($product->image) }}" 
                        alt="{{ $product->name }}"
                        class="w-full h-96 object-cover rounded-lg"
                    >
                @else
                    <div class="w-full h-96 bg-gray-200 flex items-center justify-center rounded-lg">
                        <svg class="w-32 h-32 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                @endif
            </div>

            <div class="space-y-6">

                <div>
                    <span class="inline-block bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full">
                        {{ $product->category->name }}
                    </span>
                </div>

                <h1 class="text-3xl font-bold text-gray-800">{{ $product->name }}</h1>

                <div class="border-t border-b border-gray-200 py-4">
                    <span class="text-4xl font-bold text-blue-600">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex items-center space-x-2">
                    <span class="text-gray-700 font-semibold">Ketersediaan:</span>
                    @if($product->stock > 0)
                        <span class="text-green-600 font-semibold">{{ $product->stock }} unit tersedia</span>
                    @else
                        <span class="text-red-600 font-semibold">Stok Habis</span>
                    @endif
                </div>

                <div>
                    <h2 class="text-xl font-semibold text-gray-800 mb-3">Deskripsi Produk</h2>
                    <div class="text-gray-600 prose">
                        {!! $product->description !!}
                    </div>
                </div>


                @if($product->stock > 0)
                    <div class="space-y-4">

                        <div class="flex items-center space-x-4">
                            <span class="text-gray-700 font-semibold">Jumlah:</span>
                            <div class="flex items-center border border-gray-300 rounded-lg">
                                <button 
                                    wire:click="decrement"
                                    class="px-4 py-2 text-gray-600 hover:bg-gray-100"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                    </svg>
                                </button>
                                <span class="px-6 py-2 text-lg font-semibold">{{ $quantity }}</span>
                                <button 
                                    wire:click="increment"
                                    class="px-4 py-2 text-gray-600 hover:bg-gray-100"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <button 
                            wire:click="addToCart"
                            class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-300 text-lg font-semibold"
                        >
                            <svg class="w-6 h-6 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Tambah ke Keranjang
                        </button>

                        <a 
                            href="{{ route('home') }}"
                            wire:navigate
                            class="block w-full text-center border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50 transition duration-300"
                        >
                            Kembali ke Produk
                        </a>
                    </div>
                @else
                    <button 
                        disabled
                        class="w-full bg-gray-300 text-gray-500 px-6 py-3 rounded-lg cursor-not-allowed"
                    >
                        Stok Habis
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
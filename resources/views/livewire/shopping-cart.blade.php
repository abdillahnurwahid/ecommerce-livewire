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

    <h1 class="text-3xl font-bold mb-8 text-gray-800">Keranjang Belanja</h1>

    @if($cartItems->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2 space-y-4">
                @foreach($cartItems as $item)
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex flex-col md:flex-row items-center gap-4">

                            <div class="w-full md:w-32 h-32 flex-shrink-0">
                                @if($item->product->image)
                                    <img 
                                        src="{{ Storage::url($item->product->image) }}" 
                                        alt="{{ $item->product->name }}"
                                        class="w-full h-full object-cover rounded-lg"
                                    >
                                @else
                                    <div class="w-full h-full bg-gray-200 flex items-center justify-center rounded-lg">
                                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1 space-y-2">
                                <h3 class="text-lg font-semibold text-gray-800">{{ $item->product->name }}</h3>
                                <p class="text-sm text-gray-500">{{ $item->product->category->name }}</p>
                                <p class="text-xl font-bold text-blue-600">
                                    Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="flex items-center space-x-4">
                                <div class="flex items-center border border-gray-300 rounded-lg">
                                    <button 
                                        wire:click="updateQuantity({{ $item->id }}, 'decrement')"
                                        class="px-3 py-2 text-gray-600 hover:bg-gray-100"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                        </svg>
                                    </button>
                                    <span class="px-4 py-2 font-semibold">{{ $item->quantity }}</span>
                                    <button 
                                        wire:click="updateQuantity({{ $item->id }}, 'increment')"
                                        class="px-3 py-2 text-gray-600 hover:bg-gray-100"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                    </button>
                                </div>

                                <button 
                                    wire:click="removeItem({{ $item->id }})"
                                    wire:confirm="Apakah Anda yakin ingin menghapus item ini?"
                                    class="text-red-600 hover:text-red-800"
                                >
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>

                            <div class="text-right">
                                <p class="text-sm text-gray-500">Subtotal</p>
                                <p class="text-lg font-bold text-gray-800">
                                    Rp {{ number_format($item->quantity * $item->product->price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach

                <button 
                    wire:click="clearCart"
                    wire:confirm="Apakah Anda yakin ingin mengosongkan keranjang?"
                    class="text-red-600 hover:text-red-800 font-semibold"
                >
                    <svg class="w-5 h-5 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Kosongkan Keranjang
                </button>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                    <h2 class="text-xl font-bold mb-4 text-gray-800">Ringkasan Pesanan</h2>
                    
                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal ({{ $cartItems->sum('quantity') }} item)</span>
                            <span class="font-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Ongkos Kirim</span>
                            <span class="font-semibold">-</span>
                        </div>
                        <div class="border-t pt-3 flex justify-between text-lg font-bold">
                            <span>Total</span>
                            <span class="text-blue-600">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <a 
                        href="{{ route('checkout') }}"
                        wire:navigate
                        class="block w-full bg-blue-600 text-white text-center px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-300 font-semibold"
                    >
                        Lanjutkan ke Checkout
                    </a>

                    <a 
                        href="{{ route('home') }}"
                        wire:navigate
                        class="block w-full text-center text-blue-600 px-6 py-3 rounded-lg hover:bg-blue-50 transition duration-300 mt-2"
                    >
                        Lanjut Belanja
                    </a>
                </div>
            </div>
        </div>
    @else

    <div class="text-center py-16">
            <svg class="w-32 h-32 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            <p class="text-gray-500 text-xl mb-6">Keranjang Anda kosong</p>
            <a 
                href="{{ route('home') }}"
                wire:navigate
                class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition duration-300"
            >
                Mulai Belanja
            </a>
        </div>
    @endif
</div>
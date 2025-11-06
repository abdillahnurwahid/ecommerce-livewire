<x-layouts.app>
    <div class="container mx-auto px-4 py-16">
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-lg p-8 text-center">
            <div class="mb-6">
                <svg class="w-24 h-24 mx-auto text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>

            <h1 class="text-3xl font-bold text-gray-800 mb-4">Pesanan Berhasil Dibuat!</h1>
            <p class="text-gray-600 mb-6">Terima kasih telah berbelanja di toko kami.</p>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                <p class="text-sm text-gray-600 mb-2">Nomor Pesanan Anda:</p>
                <p class="text-2xl font-bold text-blue-600">{{ $orderNumber }}</p>
            </div>

            <p class="text-gray-600 mb-8">
                Pesanan Anda sedang diproses. Kami akan mengirimkan konfirmasi ke email Anda segera.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a 
                    href="{{ route('home') }}"
                    wire:navigate
                    class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition duration-300 font-semibold"
                >
                    Kembali Berbelanja
                </a>
            </div>
        </div>
    </div>
</x-layouts.app>
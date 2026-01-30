<x-layouts.mobile-order>
    <div class="flex-1 flex flex-col items-center p-8 bg-white min-h-screen">

        <!-- Outlet Info (Top) -->
        <div class="mt-8 mb-10 text-center animate-fade-in-down w-full">
            <div
                class="w-24 h-24 bg-gray-100 rounded-full mx-auto mb-4 overflow-hidden shadow-md border border-gray-100">
                <img src="{{ $outlet['logo'] }}" class="w-full h-full object-cover">
            </div>
            <h1 class="text-2xl font-bold text-gray-900 mb-1 leading-tight">{{ $outlet['name'] }}</h1>
            <p class="text-gray-500 text-sm px-4 leading-relaxed">{{ $outlet['address'] }}</p>
        </div>

        <!-- Table Info Card -->
        <div
            class="w-full bg-orange-50 rounded-2xl p-8 text-center border border-orange-100 mb-8 relative overflow-hidden shrink-0">
            <!-- Background Decoration -->
            <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-orange-200/50 rounded-full blur-2xl"></div>
            <div class="absolute bottom-0 left-0 -ml-4 -mb-4 w-24 h-24 bg-orange-200/50 rounded-full blur-2xl"></div>

            <div class="relative z-10">
                <p class="text-gray-600 text-sm font-medium uppercase tracking-wider mb-2">Nomor Meja Anda</p>
                <div class="text-6xl font-black text-gray-900 tracking-tighter tabular-nums mb-2">
                    {{ $table }}
                </div>
                <div
                    class="inline-flex items-center px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-green-500 mr-2 animate-pulse"></span>
                    Meja Terkonfirmasi
                </div>
            </div>
        </div>

        <!-- Action Button -->
        <div class="w-full space-y-4 mb-auto">
            <a href="{{ route('self-order.menu', $table) }}"
                class="block w-full bg-gray-900 hover:bg-black text-white text-center font-semibold py-4 rounded-xl shadow-lg shadow-gray-200 transform transition active:scale-[0.98] duration-200">
                Mulai Pesan
            </a>

            <p class="text-center text-xs text-gray-400">
                Butuh bantuan? <a href="#" class="text-orange-600 font-medium ml-1">Panggil Staff</a>
            </p>
        </div>

        <!-- Footer / Powered By -->
        <div class="mt-8 text-center opacity-70">
            <p class="text-[10px] text-gray-400 mb-1 uppercase tracking-widest">Powered by</p>
            <img src="{{ asset('assets/media/reso_logo.png') }}"
                class="h-6 mx-auto opacity-50 grayscale hover:grayscale-0 transition" alt="RESO Logo">
        </div>
    </div>
</x-layouts.mobile-order>
@extends('layouts.mobile_order')

@section('content')
    <div x-data="checkoutPage()">
        <!-- Header -->
        <div class="fixed top-0 left-0 right-0 bg-white z-40 px-4 py-3 shadow-sm flex items-center gap-3">
            <a href="{{ route('self-order.index', $table) }}/menu"
                class="p-2 -ml-2 text-gray-600 rounded-full hover:bg-gray-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <h1 class="text-lg font-bold text-gray-900">Checkout</h1>
        </div>

        <!-- Main Content -->
        <div class="pt-20 pb-32 px-4">
            <!-- Order Summary -->
            <h2 class="font-bold text-gray-800 mb-4 text-sm uppercase tracking-wide">Pesanan Anda</h2>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <template x-if="cart.length === 0">
                    <div class="p-8 text-center text-gray-500">
                        <p class="mb-4">Keranjang masih kosong</p>
                        <a href="{{ route('self-order.index', $table) }}/menu"
                            class="text-primary-600 font-bold hover:underline">Tambah Menu</a>
                    </div>
                </template>

                <template x-for="(item, index) in cart" :key="index">
                    <div class="p-4 border-b border-gray-50 last:border-0">
                        <div class="flex gap-4">
                            <div class="w-16 h-16 bg-gray-100 rounded-lg shrink-0 overflow-hidden">
                                <img :src="item.image || '{{ asset('assets/media/reso_item_placeholder.jpg') }}'"
                                    class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-start mb-1">
                                    <h3 class="font-bold text-gray-900 text-sm truncate pr-2" x-text="item.name"></h3>
                                    <span class="font-bold text-gray-900 text-sm whitespace-nowrap">Rp <span
                                            x-text="formatNumber(item.price * item.qty)"></span></span>
                                </div>

                                <!-- Modifiers -->
                                <div class="text-xs text-gray-500 space-y-0.5 mb-2">
                                    <!-- Main Variant -->
                                    <div x-show="item.variant" class="flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                                        <span x-text="item.variant"></span>
                                    </div>

                                    <template x-for="addon in item.addons">
                                        <div class="flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                                            <span x-text="addon"></span>
                                        </div>
                                    </template>
                                    <div x-show="item.notes" class="text-orange-600 italic mt-1">
                                        "<span x-text="item.notes"></span>"
                                    </div>
                                </div>

                                <!-- Qty Control -->
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center border border-gray-200 rounded-lg p-0.5 sm:p-1 w-max">
                                        <button @click="updateQty(index, -1)"
                                            class="w-6 h-6 sm:w-7 sm:h-7 flex items-center justify-center text-gray-500 hover:bg-gray-100 rounded">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 12H4"></path>
                                            </svg>
                                        </button>
                                        <span class="w-6 sm:w-8 text-center text-sm font-bold text-gray-900"
                                            x-text="item.qty"></span>
                                        <button @click="updateQty(index, 1)"
                                            class="w-6 h-6 sm:w-7 sm:h-7 flex items-center justify-center text-gray-500 hover:bg-gray-100 rounded">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 4v16m8-8H4"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <button @click="removeItem(index)"
                                        class="text-xs text-red-500 font-medium hover:underline p-1">Hapus</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Payment Method -->
            <h2 class="font-bold text-gray-800 mb-4 text-sm uppercase tracking-wide">Metode Pembayaran</h2>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <label
                    class="flex items-center gap-4 p-4 border-b border-gray-50 cursor-pointer hover:bg-gray-50 transition">
                    <input type="radio" name="payment" value="qris" checked
                        class="w-5 h-5 text-primary-600 focus:ring-primary-500 border-gray-300">
                    <div class="flex-1">
                        <div class="font-bold text-gray-900">QRIS (ShopeePay, GoPay, OVO, Dana)</div>
                        <div class="text-xs text-gray-500">Scan QR Code untuk pembayaran instan</div>
                    </div>
                    <!-- Mock QRIS Logo -->
                    <div
                        class="w-12 h-8 bg-gray-200 rounded flex items-center justify-center text-[10px] text-gray-500 font-bold border border-gray-300">
                        QRIS</div>
                </label>
                <label class="flex items-center gap-4 p-4 cursor-pointer hover:bg-gray-50 transition opacity-50">
                    <input type="radio" name="payment" value="cash" disabled
                        class="w-5 h-5 text-gray-400 border-gray-300 cursor-not-allowed">
                    <div class="flex-1">
                        <div class="font-bold text-gray-400">Kasir</div>
                        <div class="text-xs text-gray-400">Bayar manual di kasir (Tidak tersedia)</div>
                    </div>
                    <div class="w-8 h-8 flex items-center justify-center text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </label>
            </div>

            <!-- Bill Details -->
            <h2 class="font-bold text-gray-800 mb-4 text-sm uppercase tracking-wide">Rincian Pembayaran</h2>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 space-y-3 mb-6">
                <div class="flex justify-between text-gray-600 text-sm">
                    <span>Subtotal</span>
                    <span>Rp <span x-text="formatNumber(subtotal)"></span></span>
                </div>
                <div class="flex justify-between text-gray-600 text-sm">
                    <span>Pajak (10%)</span>
                    <span>Rp <span x-text="formatNumber(tax)"></span></span>
                </div>
                <div class="flex justify-between text-gray-600 text-sm">
                    <span>Service (5%)</span>
                    <span>Rp <span x-text="formatNumber(service)"></span></span>
                </div>
                <div class="h-px bg-gray-200 my-2"></div>
                <div class="flex justify-between text-gray-900 font-bold text-lg">
                    <span>Total</span>
                    <span class="text-primary-600">Rp <span x-text="formatNumber(grandTotal)"></span></span>
                </div>
            </div>

        </div>

        <!-- Bottom Action -->
        <div
            class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 shadow-[0_-4px_20px_-5px_rgba(0,0,0,0.1)] z-40">
            <button
                class="w-full bg-primary-600 hover:bg-primary-700 text-white py-4 rounded-xl font-bold shadow-lg shadow-primary-200 transition active:scale-95 flex items-center justify-center gap-2"
                :disabled="cart.length === 0" :class="{'opacity-50 cursor-not-allowed': cart.length === 0}">
                <span>Bayar Sekarang</span>
                <span class="bg-primary-700 px-2 py-0.5 rounded text-xs">Rp <span
                        x-text="formatNumber(grandTotal)"></span></span>
            </button>
        </div>
    </div>

    <script>
        function checkoutPage() {
            return {
                cart: [],

                init() {
                    const savedCart = localStorage.getItem('reso_cart_table_{{ $table }}');
                    if (savedCart) {
                        this.cart = JSON.parse(savedCart);
                    }

                    this.$watch('cart', (value) => {
                        localStorage.setItem('reso_cart_table_{{ $table }}', JSON.stringify(value));
                    });
                },

                get subtotal() {
                    return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
                },

                get tax() {
                    return this.subtotal * 0.1;
                },

                get service() {
                    return this.subtotal * 0.05;
                },

                get grandTotal() {
                    return this.subtotal + this.tax + this.service;
                },

                updateQty(index, validation) {
                    if (validation === -1 && this.cart[index].qty === 1) {
                        this.removeItem(index);
                        return;
                    }
                    this.cart[index].qty += validation;
                },

                removeItem(index) {
                    if (confirm('Hapus item ini dari keranjang?')) {
                        this.cart.splice(index, 1);
                    }
                },

                formatNumber(num) {
                    return new Intl.NumberFormat('id-ID').format(num);
                }
            }
        }
    </script>
@endsection
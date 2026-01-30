<x-layouts.mobile-order>
    <div x-data="orderSystem()" class="flex flex-col min-h-screen">
        <!-- Header -->
        <header class="sticky top-0 z-40 bg-white shadow-sm transition-all duration-300"
            :class="{ 'shadow-md': scrolled }">
            <div class="px-4 h-16 flex items-center justify-between">
                <div class="flex flex-col">
                    <h1 class="text-lg font-bold text-gray-900 leading-tight">Steakhouse Prime</h1>
                    <span class="text-xs text-primary-500 font-medium flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        Table {{ $table }}
                    </span>
                </div>
                <!-- Search Toggle -->
                <button @click="showSearch = !showSearch; if(showSearch) $nextTick(() => $refs.searchInput.focus())"
                    class="p-2 rounded-full hover:bg-gray-100 text-gray-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
            </div>

            <!-- Category Tabs -->
            <div class="px-4 pb-0 overflow-x-auto hide-scrollbar flex gap-4 border-b border-gray-100">
                @foreach ($categories as $category)
                    <button @click="scrollToCategory('{{ $category['id'] }}')" id="tab-{{ $category['id'] }}" :class="activeCategory === '{{ $category['id'] }}' 
                                    ? 'border-primary-500 text-primary-600 font-bold' 
                                    : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                        class="pb-3 border-b-2 whitespace-nowrap text-sm transition-colors duration-200">
                        {{ $category['name'] }}
                    </button>
                @endforeach
            </div>
        </header>

        <!-- Search Modal Overlay -->
        <div x-show="showSearch" style="display: none;" class="fixed inset-0 z-50 bg-white flex flex-col"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-full"
            x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-full">

            <!-- Modal Header -->
            <div class="p-4 shadow-sm border-b border-gray-100 flex items-center gap-3">
                <button @click="showSearch = false; searchQuery = ''"
                    class="p-2 rounded-full hover:bg-gray-100 text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <div class="flex-1 relative">
                    <input x-model="searchQuery" x-ref="searchInput" type="text" placeholder="Cari nama menu..."
                        class="w-full bg-gray-100 border-none rounded-xl py-2.5 pl-4 pr-10 text-sm focus:ring-2 focus:ring-primary-500 focus:bg-white transition-all">
                    <button x-show="searchQuery.length > 0" @click="searchQuery = ''"
                        class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Modal Search Results -->
            <div class="flex-1 overflow-y-auto p-4 bg-gray-50">
                <template x-if="searchQuery.length === 0">
                    <div class="flex flex-col items-center justify-center h-64 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mb-4 opacity-50" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <p class="text-sm">Ketik untuk mencari menu</p>
                    </div>
                </template>

                <template x-if="searchQuery.length > 0 && filteredItems.length === 0">
                    <div class="text-center py-12 text-gray-500">
                        <p>Tidak ditemukan menu dengan kata kunci "<span x-text="searchQuery" class="font-bold"></span>"
                        </p>
                    </div>
                </template>

                <div x-show="searchQuery.length > 0" class="grid grid-cols-2 gap-4">
                    <template x-for="item in filteredItems" :key="item.id">
                        <div @click="selectItem(item); showSearch = false"
                            class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 flex flex-col h-full active:scale-95 transition-transform duration-200 cursor-pointer">
                            <div class="aspect-square bg-gray-200 rounded-lg mb-3 relative overflow-hidden">
                                <img :src="item.image" class="object-cover w-full h-full" :alt="item.name">
                            </div>
                            <div class="flex-1 flex flex-col">
                                <h3 class="font-bold text-gray-900 text-sm leading-tight mb-1" x-text="item.name"></h3>
                                <div class="mt-auto flex items-center justify-between pt-2">
                                    <span class="font-bold text-primary-600 text-sm">Rp <span
                                            x-text="formatNumber(item.price)"></span></span>
                                    <button @click.stop="selectItem(item); showSearch = false"
                                        class="w-8 h-8 bg-primary-50 text-primary-600 rounded-full flex items-center justify-center hover:bg-primary-600 hover:text-white transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v16m8-8H4" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Item Detail Bottom Sheet (Moved) -->

        <!-- Menu Content -->
        <div class="p-4 pb-32 space-y-8 bg-gray-50 flex-grow" @scroll.window="onScroll">
            
            <!-- Search Results State -->
            <div x-show="searchQuery.length > 0" class="space-y-4">
                <template x-if="filteredItems.length === 0">
                    <div class="text-center py-12 text-gray-500">
                        <p>Tidak ditemukan menu dengan kata kunci "<span x-text="searchQuery" class="font-bold"></span>"</p>
                    </div>
                </template>

                <div x-show="searchQuery.length > 0" class="grid grid-cols-2 gap-4">
                     <template x-for="item in filteredItems" :key="item.id">
                         <div @click="selectItem(item); showSearch = false" class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 flex flex-col h-full active:scale-95 transition-transform duration-200 cursor-pointer">
                            <div class="aspect-square bg-gray-200 rounded-lg mb-3 relative overflow-hidden">
                                <img :src="item.image || getPlaceholderImage()" class="object-cover w-full h-full" :alt="item.name">
                            </div>
                            <div class="flex-1 flex flex-col">
                                <h3 class="font-bold text-gray-900 text-sm leading-tight mb-1" x-text="item.name"></h3>
                                <div class="mt-auto flex items-center justify-between pt-2">
                                    <span class="font-bold text-primary-600 text-sm">Rp <span x-text="formatNumber(item.price)"></span></span>
                                    <button @click.stop="selectItem(item); showSearch = false" class="w-8 h-8 bg-primary-50 text-primary-600 rounded-full flex items-center justify-center hover:bg-primary-600 hover:text-white transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                         </div>
                    </template>
                </div>
            </div>

            <!-- Default Category List -->
            <div>
                @foreach ($categories as $category)
                    <section id="category-{{ $category['id'] }}" class="scroll-mt-36 observer-section mb-6" data-id="{{ $category['id'] }}">
                        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                            {{ $category['name'] }}
                            <span class="text-xs font-normal text-gray-400 bg-gray-200 px-2 py-0.5 rounded-full">{{ count($category['items']) }}</span>
                        </h2>

                        <div class="{{ $loop->first ? 'grid grid-cols-2 gap-4' : 'space-y-3' }}">
                            @foreach ($category['items'] as $item)
                                @if ($loop->parent->first)
                                    <!-- Grid Card -->
                                    <div @click="selectItem({{ json_encode($item) }})" class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 flex flex-col h-full transform transition active:scale-95 duration-200 cursor-pointer relative overflow-hidden group">
                                         <!-- Selection Border -->
                                        <div class="absolute inset-0 border-2 border-primary-500 rounded-xl opacity-0 transition-opacity duration-200 pointer-events-none" 
                                             :class="{ 'opacity-100': isSelected({{ $item['id'] }}) }"></div>

                                        <div class="aspect-square bg-gray-200 rounded-lg mb-3 relative overflow-hidden bg-gray-100">
                                            <img src="{{ $item['image'] ?: asset('assets/media/reso_item_placeholder.jpg') }}" class="object-cover w-full h-full transition duration-500 group-hover:scale-110" alt="{{ $item['name'] }}">
                                            @if($item['is_bestseller'])
                                                <div class="absolute top-2 left-2 bg-yellow-400 text-[10px] font-bold px-2 py-0.5 rounded text-black shadow-sm flex items-center gap-1">
                                                    Best
                                                </div>
                                            @endif
                                            <!-- Qty Badge -->
                                            <div x-show="getItemQty({{ $item['id'] }}) > 0" 
                                                 x-transition.scale
                                                 class="absolute bottom-2 right-2 bg-primary-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold shadow-md ring-2 ring-white">
                                                <span x-text="getItemQty({{ $item['id'] }})"></span>
                                            </div>
                                        </div>
                                        <div class="flex-1 flex flex-col">
                                            <h3 class="font-bold text-gray-900 text-sm leading-tight mb-1 line-clamp-2">{{ $item['name'] }}</h3>
                                            <div class="mt-auto flex items-center justify-between pt-2">
                                                <span class="font-bold text-primary-600 text-sm">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                                                <button @click.stop="selectItem({{ json_encode($item) }})" 
                                                        class="w-7 h-7 rounded-full flex items-center justify-center transition shadow-sm bg-gray-50 text-primary-600 hover:bg-primary-600 hover:text-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <!-- List Card -->
                                    <div @click="selectItem({{ json_encode($item) }})" class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 flex gap-3 relative overflow-hidden transition active:bg-gray-50 cursor-pointer">
                                        <!-- Selection Border -->
                                        <div class="absolute inset-0 border-2 border-primary-500 rounded-xl opacity-0 transition-opacity duration-200 pointer-events-none" 
                                             :class="{ 'opacity-100': isSelected({{ $item['id'] }}) }"></div>

                                        <div class="w-24 h-24 bg-gray-200 rounded-lg shrink-0 overflow-hidden relative">
                                            <img src="{{ $item['image'] ?: asset('assets/media/reso_item_placeholder.jpg') }}" class="object-cover w-full h-full" alt="{{ $item['name'] }}">
                                            <!-- Qty Badge -->
                                            <div x-show="getItemQty({{ $item['id'] }}) > 0" 
                                                 x-transition.scale
                                                 class="absolute bottom-1 right-1 bg-primary-600 text-white w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold shadow-md ring-1 ring-white">
                                                <span x-text="getItemQty({{ $item['id'] }})"></span>
                                            </div>
                                        </div>
                                        <div class="flex-1 flex flex-col justify-center min-w-0">
                                            <h3 class="font-bold text-gray-900 text-sm leading-tight mb-1 truncate pr-2">{{ $item['name'] }}</h3>
                                            <p class="text-xs text-gray-500 mb-2 line-clamp-2 leading-relaxed">{{ $item['description'] }}</p>
                                            <div class="mt-auto flex items-center justify-between">
                                                <span class="font-bold text-primary-600 text-sm">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                                                <button @click.stop="selectItem({{ json_encode($item) }})" 
                                                        class="w-7 h-7 rounded-full flex items-center justify-center border transition bg-primary-50 border-primary-100 text-primary-600 hover:bg-primary-600 hover:text-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        </div>

        <!-- Sticky Bottom Cart Bar -->
        <x-slot:bottomBar>
            <div x-show="cartTotal > 0" 
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="translate-y-full"
                 x-transition:enter-end="translate-y-0"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="translate-y-0"
                 x-transition:leave-end="translate-y-full"
                 class="bg-white border-t border-gray-200 p-4 shadow-[0_-4px_20px_-5px_rgba(0,0,0,0.1)]">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex flex-col flex-1 min-w-0">
                        <span class="text-xs text-gray-500 font-medium flex items-center gap-1">
                            Total (<span x-text="cartCount">0</span> items)
                        </span>
                        <span class="text-lg font-bold text-gray-900 truncate">Rp <span x-text="formatNumber(cartTotal)">0</span></span>
                    </div>
                    <a href="{{ route('self-order.checkout', $table) }}" class="shrink-0 bg-primary-600 hover:bg-primary-700 text-white px-6 py-3.5 rounded-xl font-bold shadow-lg shadow-primary-200 transition active:scale-95 flex items-center justify-center gap-4">
                        <span class="pl-2">Checkout</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </x-slot>

        <!-- Item Detail Bottom Sheet (Moved to bottom for z-index stacking) -->
        <div x-show="selectedItem" 
             style="display: none; z-index: 9999;"
             class="fixed inset-0 flex items-end justify-center">
            
            <!-- Backdrop -->
            <div x-show="selectedItem" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="closeDetail()"
                 class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>

            <!-- Modal Content -->
            <div x-show="selectedItem" 
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="translate-y-full"
                 x-transition:enter-end="translate-y-0"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="translate-y-0"
                 x-transition:leave-end="translate-y-full"
                 class="bg-white w-full max-w-[430px] rounded-t-3xl shadow-2xl max-h-[85vh] flex flex-col relative mb-0">
                
                <!-- Handle Bar -->
                <div class="w-full flex justify-center pt-3 pb-1 shrink-0" @click="closeDetail()">
                    <div class="w-12 h-1.5 bg-gray-300 rounded-full"></div>
                </div>

                <!-- Scrollable Content -->
                <div class="overflow-y-auto flex-1 p-6 pt-0 overscroll-contain relative">
                    <!-- Sticky Back Button -->
                    <button @click="closeDetail()" class="absolute top-4 left-4 z-10 w-10 h-10 bg-white text-gray-900 rounded-full flex items-center justify-center shadow-md border border-gray-100 hover:bg-gray-50 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <!-- Image -->
                    <div class="aspect-square w-full bg-gray-200 rounded-2xl mb-6 mt-2 overflow-hidden shadow-sm shrink-0">
                        <img :src="selectedItem?.image || getPlaceholderImage()" class="w-full h-full object-cover">
                    </div>

                    <!-- Header -->
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-1 leading-tight" x-text="selectedItem?.name"></h2>
                        <p class="text-lg font-bold text-primary-600 mb-2">Rp <span x-text="formatNumber(selectedItem?.price)"></span></p>
                        <p class="text-gray-500 text-sm leading-relaxed" x-text="selectedItem?.description"></p>
                    </div>

                    <!-- Variants (Single Group - Main Product Variant) -->
                    <template x-if="selectedItem?.variants">
                        <div class="mb-6">
                            <h3 class="font-bold text-gray-800 mb-3 flex items-center justify-between">
                                <span x-text="selectedItem.variants.name"></span>
                                <span class="text-xs font-bold text-red-500 bg-red-50 px-2 py-0.5 rounded-full" x-show="selectedItem.variants.required">Wajib</span>
                            </h3>
                            <div class="space-y-4">
                                <template x-for="option in selectedItem.variants.options" :key="option.name">
                                    <label class="flex items-center gap-3 p-3 border rounded-xl cursor-pointer transition-all active:scale-[0.99]"
                                           :class="detail.variant === option.name ? 'border-primary-500 bg-primary-50 ring-1 ring-primary-500' : 'border-gray-200 hover:border-gray-300'">
                                        <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0"
                                             :class="detail.variant === option.name ? 'border-primary-600 bg-primary-600' : 'border-gray-300'">
                                            <div class="w-2.5 h-2.5 bg-white rounded-full" x-show="detail.variant === option.name"></div>
                                        </div>
                                        <input type="radio" :name="'variant-'+selectedItem.id" :value="option.name" x-model="detail.variant" class="hidden">
                                        <div class="flex-1 flex justify-between items-center">
                                            <span class="text-sm font-medium text-gray-700" x-text="option.name"></span>
                                            <span class="text-sm text-gray-500 font-medium" x-show="option.price > 0" x-text="'Rp ' + formatNumber(option.price)"></span>
                                        </div>
                                    </label>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Addons (Multiple Groups) -->
                    <template x-if="selectedItem?.addons && selectedItem.addons.length > 0">
                        <div class="space-y-6 mb-6">
                            <template x-for="(group, index) in selectedItem.addons" :key="group.name">
                                <div>
                                    <h3 class="font-bold text-gray-800 mb-3 flex items-center justify-between">
                                        <span x-text="group.name"></span>
                                        <span class="text-xs font-bold text-red-500 bg-red-50 px-2 py-0.5 rounded-full" x-show="group.required">Wajib</span>
                                    </h3>
                                    <div class="space-y-4">
                                        <template x-for="option in group.options" :key="option.name">
                                            <label class="flex items-center gap-3 p-3 border rounded-xl cursor-pointer transition-all active:scale-[0.99]"
                                                   :class="(group.type === 'single' ? detail.addons[group.name] === option.name : detail.addons[group.name].includes(option.name)) ? 'border-primary-500 bg-primary-50 ring-1 ring-primary-500' : 'border-gray-200 hover:border-gray-300'">
                                                
                                                <!-- Radio Indicator -->
                                                <div x-show="group.type === 'single'" class="w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0"
                                                     :class="detail.addons[group.name] === option.name ? 'border-primary-600 bg-primary-600' : 'border-gray-300'">
                                                    <div class="w-2.5 h-2.5 bg-white rounded-full" x-show="detail.addons[group.name] === option.name"></div>
                                                </div>

                                                <!-- Checkbox Indicator -->
                                                <div x-show="group.type === 'multiple'" class="w-5 h-5 rounded border-2 flex items-center justify-center shrink-0"
                                                     :class="detail.addons[group.name].includes(option.name) ? 'border-primary-600 bg-primary-600' : 'border-gray-300'">
                                                    <svg x-show="detail.addons[group.name].includes(option.name)" class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                                </div>

                                                <!-- Input -->
                                                <input x-show="group.type === 'single'" type="radio" :name="'addon-'+group.name" :value="option.name" x-model="detail.addons[group.name]" class="hidden">
                                                <input x-show="group.type === 'multiple'" type="checkbox" :value="option.name" x-model="detail.addons[group.name]" class="hidden">

                                                <div class="flex-1 flex justify-between items-center">
                                                    <span class="text-sm font-medium text-gray-700" x-text="option.name"></span>
                                                    <span class="text-sm text-gray-500" x-show="option.price > 0" x-text="'+Rp ' + formatNumber(option.price)"></span>
                                                </div>
                                            </label>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>

                    <!-- Notes -->
                    <div class="mb-6">
                        <h3 class="font-bold text-gray-800 mb-3">Catatan</h3>
                        <textarea x-model="detail.notes" 
                                  placeholder="Contoh: Jangan terlalu pedas, saus dipisah..." 
                                  class="w-full border-gray-200 rounded-xl text-sm focus:ring-primary-500 focus:border-primary-500 bg-gray-50 p-3 min-h-[80px]"></textarea>
                    </div>
                </div>

                <!-- Footer Action -->
                <div class="p-4 bg-white border-t border-gray-100 shadow-[0_-4px_20px_-5px_rgba(0,0,0,0.1)] z-10 shrink-0 pb-6">
                    <div class="flex items-center gap-4">
                        <div class="flex items-center border border-gray-200 rounded-lg p-1">
                            <button @click="if(detail.qty > 1) detail.qty--" class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100 rounded-md transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                            </button>
                            <span class="w-10 text-center font-bold text-gray-900 text-lg" x-text="detail.qty"></span>
                            <button @click="detail.qty++" class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100 rounded-md transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </button>
                        </div>
                        <div class="flex-1">
                            <button @click="addToCartFromDetail()" 
                                    :disabled="!canAddToCart"
                                    :class="canAddToCart ? 'bg-primary-600 hover:bg-primary-700 shadow-lg shadow-primary-200 text-white' : 'bg-gray-200 text-gray-400 cursor-not-allowed'"
                                    class="w-full py-3.5 rounded-xl font-bold transition active:scale-95 flex items-center justify-between px-6">
                                <span>Tambah</span>
                                <span class="text-sm font-medium opacity-90" x-text="'Rp ' + formatNumber(totalDetailPrice)"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Frontend Logic -->
    <script>
        function orderSystem() {
            return {
                activeCategory: '{{ $categories[0]["id"] }}',
                cart: [],
                scrolled: false,
                showSearch: false,
                searchQuery: '',
                selectedItem: null, // For modal
                detail: {
                    variant: null,
                    addons: {}, // Object: { "Size": "Large", "Sauce": ["Mushroom", "Pepper"] }
                    notes: '',
                    qty: 1
                },
                searchResults: [],
                isLoading: false,

                init() {
                    // Load cart from local storage
                    const savedCart = localStorage.getItem('reso_cart_table_{{ $table }}');
                    if (savedCart) {
                        this.cart = JSON.parse(savedCart);
                    }

                    // Watch for changes and save to local storage
                    this.$watch('cart', (value) => {
                        localStorage.setItem('reso_cart_table_{{ $table }}', JSON.stringify(value));
                    });

                    this.initScroll();
                    this.$watch('searchQuery', (value) => {
                        this.debouncedSearch(value);
                    });
                },

                getPlaceholderImage() {
                    return "{{ asset('assets/media/reso_item_placeholder.jpg') }}";
                },

                // Debounce implementation
                debouncedSearch: null, // Initialized in init or construction

                get filteredItems() {
                    return this.searchResults;
                },

                get cartCount() {
                    return this.cart.reduce((sum, item) => sum + item.qty, 0);
                },

                get cartTotal() {
                    return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
                },

                get totalDetailPrice() {
                    if (!this.selectedItem) return 0;
                    let price = this.selectedItem.price;

                    // Override base price if variant is selected (Variants are Full Price)
                    if (this.selectedItem.variants && this.detail.variant) {
                        const option = this.selectedItem.variants.options.find(o => o.name === this.detail.variant);
                        if (option && option.price > 0) {
                            price = option.price;
                        }
                    }

                    // Add addons price (Multi-group)
                    if (this.selectedItem.addons && Array.isArray(this.selectedItem.addons)) {
                        this.selectedItem.addons.forEach(group => {
                            const selection = this.detail.addons[group.name];
                            if (!selection) return;

                            if (group.type === 'single') {
                                const option = group.options.find(o => o.name === selection);
                                if (option) price += option.price;
                            } else {
                                // Multiple
                                if (Array.isArray(selection)) {
                                    selection.forEach(selName => {
                                        const option = group.options.find(o => o.name === selName);
                                        if (option) price += option.price;
                                    });
                                }
                            }
                        });
                    }

                    return price * this.detail.qty;
                },

                get canAddToCart() {
                    if (!this.selectedItem) return false;
                    
                    // Check main variant requirement
                    if (this.selectedItem.variants && this.selectedItem.variants.required) {
                        if (!this.detail.variant) return false;
                    }

                    // Check required addon groups (e.g. Size)
                    if (this.selectedItem.addons && Array.isArray(this.selectedItem.addons)) {
                        for (let group of this.selectedItem.addons) {
                            if (group.required) {
                                const selection = this.detail.addons[group.name];
                                if (!selection || (Array.isArray(selection) && selection.length === 0)) {
                                    return false;
                                }
                            }
                        }
                    }
                    return true;
                },

                async performSearch(query) {
                    if (!query || query.length < 2) {
                        this.searchResults = [];
                        return;
                    }
                    
                    this.isLoading = true;
                    try {
                        const response = await fetch(`{{ route('self-order.search', $table) }}?q=${encodeURIComponent(query)}`);
                        const data = await response.json();
                        this.searchResults = data;
                    } catch (error) {
                        console.error('Search failed:', error);
                        this.searchResults = [];
                    } finally {
                        this.isLoading = false;
                    }
                },

                initScroll() {
                    // Debounce setup
                    this.debouncedSearch = (function(fn, delay) {
                        let timeoutId;
                        return function(...args) {
                            if (timeoutId) clearTimeout(timeoutId);
                            timeoutId = setTimeout(() => {
                                fn.apply(this, args);
                            }, delay);
                        };
                    })(this.performSearch.bind(this), 300);

                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                this.activeCategory = entry.target.dataset.id;
                                // Optional: auto scroll tabs
                                const tabBtn = document.getElementById('tab-' + this.activeCategory);
                                if(tabBtn) tabBtn.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
                            }
                        });
                    }, { threshold: 0.5, rootMargin: "-100px 0px -200px 0px" });

                    document.querySelectorAll('.observer-section').forEach(section => {
                        observer.observe(section);
                    });
                },

                onScroll() {
                    this.scrolled = window.scrollY > 10;
                },

                scrollToCategory(id) {
                    this.activeCategory = id;
                    const el = document.getElementById('category-' + id);
                    if (el) {
                        const offset = 150; // header height + padding
                        const bodyRect = document.body.getBoundingClientRect().top;
                        const elementRect = el.getBoundingClientRect().top;
                        const elementPosition = elementRect - bodyRect;
                        const offsetPosition = elementPosition - offset;

                        window.scrollTo({
                            top: offsetPosition,
                            behavior: 'smooth'
                        });
                    }
                },

                addToCartFromDetail() {
                    if (!this.canAddToCart) return;

                    // Serialize addons for cart display and key generation
                    // Format: { "Size": "Large", "Sauces": ["Mushroom"] } -> "Size: Large, Sauces: Mushroom"
                    const flattenedAddons = [];
                    if (this.detail.addons) {
                        Object.entries(this.detail.addons).forEach(([groupName, selection]) => {
                            if (Array.isArray(selection)) {
                                selection.forEach(s => flattenedAddons.push(`${groupName}: ${s}`));
                            } else if (selection) {
                                flattenedAddons.push(`${groupName}: ${selection}`);
                            }
                        });
                    }
                    flattenedAddons.sort();

                    const itemToAdd = {
                        id: this.selectedItem.id,
                        name: this.selectedItem.name,
                        price: this.selectedItem.price + (this.totalDetailPrice / this.detail.qty) - this.selectedItem.price,
                        originalPrice: this.selectedItem.price,
                        image: this.selectedItem.image,
                        qty: this.detail.qty,
                        variant: this.detail.variant, // Main variant
                        addons: flattenedAddons, // Array of strings e.g. ["Size: Jumbo", "Sauce: Mushroom"]
                        notes: this.detail.notes,
                        cartKey: `${this.selectedItem.id}-${this.detail.variant || ''}-${flattenedAddons.join('|')}`
                    };

                    // Check if exactly same config exists
                    let existing = this.cart.find(i => i.cartKey === itemToAdd.cartKey);
                    
                    if (existing) {
                        existing.qty += itemToAdd.qty;
                    } else {
                        this.cart.push(itemToAdd);
                    }

                    // Haptic feedback
                    if (navigator.vibrate) navigator.vibrate([10, 30, 10]);
                    
                    this.closeDetail();
                },

                selectItem(item) {
                    this.selectedItem = item;
                    // Initialize addons structure based on item definition
                    let addonsInit = {};
                    if (item.addons && Array.isArray(item.addons)) {
                        item.addons.forEach(group => {
                            addonsInit[group.name] = group.type === 'multiple' ? [] : null;
                        });
                    }

                    this.detail = {
                        variant: null,
                        addons: addonsInit,
                        notes: '',
                        qty: 1
                    };
                    document.body.style.overflow = 'hidden';
                },

                closeDetail() {
                    this.selectedItem = null;
                    document.body.style.overflow = '';
                },

                isSelected(id) {
                    return this.selectedItem && this.selectedItem.id === id;
                },

                getItemQty(id) {
                    // Sum quantity of all variations of this item
                    return this.cart.filter(i => i.id === id).reduce((sum, i) => sum + i.qty, 0);
                },

                formatNumber(num) {
                    return new Intl.NumberFormat('id-ID').format(num);
                }
            }
        }
    </script>
    <style>
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</x-layouts.mobile-order>
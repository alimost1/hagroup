<x-layout>
    <x-slot:title>{{ $product->name }} | HA GROUP Maroc</x-slot:title>
    <x-slot:description>{{ Str::limit(strip_tags($product->description), 160) }}</x-slot:description>

    <div class="py-12 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumbs -->
            <nav class="flex mb-8 text-xs font-semibold text-slate-400 uppercase tracking-wider" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1.5 md:space-x-2">
                    <li class="inline-flex items-center">
                        <a href="{{ route('home') }}" class="hover:text-primary-600 transition flex items-center gap-1">
                            <i data-lucide="home" class="w-3.5 h-3.5"></i>
                            Accueil
                        </a>
                    </li>
                    @if ($product->category)
                        <li class="flex items-center gap-1.5">
                            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                            <a href="{{ route('categories.show', $product->category->slug) }}" class="hover:text-primary-600 transition">
                                {{ $product->category->name }}
                            </a>
                        </li>
                    @endif
                    <li class="flex items-center gap-1.5 text-slate-600" aria-current="page">
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                        <span class="line-clamp-1">{{ $product->name }}</span>
                    </li>
                </ol>
            </nav>

            <!-- Product Main Showcase -->
            <div class="bg-white border border-slate-100 rounded-3xl p-8 sm:p-12 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-12 mb-16 relative overflow-hidden">
                <!-- Abstract details -->
                <div class="absolute top-0 right-0 w-24 h-24 bg-primary-600/5 rounded-bl-full pointer-events-none"></div>

                <!-- Left Column: Image Gallery -->
                <div class="lg:col-span-6 flex flex-col gap-6">
                    <div class="h-80 sm:h-96 w-full bg-slate-50/50 rounded-2xl border border-slate-100 flex items-center justify-center p-8 relative overflow-hidden group"
                         x-data="{ mainImage: '{{ $product->image_url }}' }">
                        <img :src="mainImage" src="{{ $product->image_url }}" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain transition-transform duration-500 group-hover:scale-105">
                    </div>
                    @if ($product->images->count() > 1)
                        <div class="flex gap-3 overflow-x-auto pb-2">
                            @foreach ($product->images as $img)
                                <button @click="mainImage = '{{ $img->url }}'"
                                    class="w-16 h-16 flex-shrink-0 rounded-xl border-2 border-slate-100 hover:border-primary-300 transition overflow-hidden bg-slate-50/50 p-1.5 focus:outline-none">
                                    <img src="{{ $img->url }}" alt="{{ $img->alt ?? $product->name }}" class="w-full h-full object-contain">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Right Column: Product Purchasing & Call-To-Actions -->
                <div class="lg:col-span-6 flex flex-col justify-between" x-data="{ qty: 1 }">
                    <div class="space-y-6">
                        <!-- Brand & SKU Info -->
                        <div class="flex justify-between items-center">
                            <span class="inline-flex px-3 py-1 rounded bg-slate-100 text-xs font-bold text-slate-500 tracking-wider uppercase font-mono">{{ $product->brand?->name }}</span>
                            <span class="text-xs font-mono text-slate-400">SKU: {{ $product->sku }} | Réf: {{ $product->reference }}</span>
                        </div>

                        <!-- Product Title -->
                        <h1 class="text-2xl sm:text-3.5xl font-black text-darknavy font-mono leading-tight">{{ $product->name }}</h1>

                        <!-- Short Description -->
                        <p class="text-sm text-slate-500 leading-relaxed font-light">
                            {{ $product->description ?? 'Matériel informatique B2B de haute performance. Garantie officielle du constructeur.' }}
                        </p>

                        <!-- B2B Pricing Details -->
                        <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
                            <div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Tarif Grossiste Professionnel HT</div>
                                <div class="flex items-baseline gap-2 mt-1">
                                    @if ($product->is_promo && $product->promo_price)
                                        <span class="text-2xl sm:text-3xl font-black font-mono text-primary-600">{{ number_format($product->promo_price, 2, ',', ' ') }} DH</span>
                                        <span class="text-sm text-slate-400 line-through font-mono">{{ number_format($product->price, 2, ',', ' ') }} DH</span>
                                    @else
                                        <span class="text-2xl sm:text-3xl font-black font-mono text-darknavy">{{ number_format($product->price, 2, ',', ' ') }} DH</span>
                                    @endif
                                </div>
                                <div class="text-[9px] text-slate-400 mt-1 font-semibold">* Vente en volume uniquement. Devis soumis à validation.</div>
                            </div>
                            <div>
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider px-3.5 py-1.5 rounded-full
                                    @if ($product->stock_status === 'in_stock') bg-emerald-50 text-emerald-600 border border-emerald-100 @elseif ($product->stock_status === 'on_demand') bg-amber-50 text-amber-600 border border-amber-100 @else bg-rose-50 text-rose-600 border border-rose-100 @endif">
                                    <span class="w-1.5 h-1.5 rounded-full @if ($product->stock_status === 'in_stock') bg-emerald-500 @elseif ($product->stock_status === 'on_demand') bg-amber-500 @else bg-rose-500 @endif"></span>
                                    {{ $product->stock_label }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Quote adding options -->
                    <div class="pt-8 border-t border-slate-100 mt-8 space-y-4">
                        @if ($product->stock_status !== 'out_of_stock')
                            <div class="flex flex-col sm:flex-row gap-4">
                                <!-- Qty Selector -->
                                <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden self-start sm:self-auto bg-slate-50">
                                    <button @click="if(qty > 1) qty--" class="px-4 py-3 hover:bg-slate-100 text-slate-600 font-bold transition focus:outline-none">-</button>
                                    <span class="px-6 py-3 font-mono text-sm bg-white text-slate-800 font-bold border-x border-slate-200" x-text="qty"></span>
                                    <button @click="qty++" class="px-4 py-3 hover:bg-slate-100 text-slate-600 font-bold transition focus:outline-none">+</button>
                                </div>

                                <!-- Add CTA -->
                                <button @click="addToQuote({{ $product->id }}, qty)" class="flex-1 bg-gradient-to-r from-primary-600 to-indigo-600 text-white font-bold text-sm px-8 py-4 rounded-xl shadow-lg shadow-primary-500/20 hover:shadow-xl hover:shadow-primary-500/30 transition-all duration-300 flex items-center justify-center gap-2 focus:outline-none">
                                    <i data-lucide="file-plus-2" class="w-5 h-5"></i>
                                    <span>Ajouter à ma Demande de Devis</span>
                                </button>
                            </div>
                        @else
                            <div class="bg-rose-50 border border-rose-100 p-4 rounded-xl text-rose-700 text-xs font-semibold">
                                Ce produit est temporairement en rupture de stock. Contactez notre équipe commerciale ci-dessous pour réserver un arrivage.
                            </div>
                        @endif

                        <!-- Direct commercial hotline triggers -->
                        <div class="grid grid-cols-2 gap-4 pt-2">
                            <a href="tel:+212635854545" class="flex items-center justify-center gap-2 border border-slate-200 hover:border-primary-200 hover:bg-slate-50 text-slate-700 font-bold text-xs py-3 rounded-xl transition">
                                <i data-lucide="phone-call" class="w-4 h-4 text-primary-500"></i>
                                <span>Commercial: 06 35 85 45 45</span>
                            </a>
                            <a href="{{ route('whatsapp', ['product' => $product->sku]) }}" target="_blank" class="flex items-center justify-center gap-2 border border-slate-200 hover:border-emerald-200 hover:bg-slate-50 text-slate-700 font-bold text-xs py-3 rounded-xl transition">
                                <i data-lucide="message-square" class="w-4 h-4 text-emerald-500"></i>
                                <span>WhatsApp Direct</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detailed Specifications Table -->
            @if (is_array($product->specs) && count($product->specs) > 0)
                <div class="bg-white border border-slate-100 rounded-3xl p-8 sm:p-12 shadow-sm mb-16">
                    <h2 class="text-lg font-bold text-darknavy font-mono border-b border-slate-100 pb-4 mb-6 flex items-center gap-2">
                        <i data-lucide="sliders" class="w-5 h-5 text-primary-600"></i>
                        Fiche Technique Spécifications
                    </h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="text-xs text-slate-400 uppercase bg-slate-50 border-b border-slate-100 font-mono">
                                <tr>
                                    <th scope="col" class="px-6 py-4 rounded-l-xl">Caractéristique</th>
                                    <th scope="col" class="px-6 py-4 rounded-r-xl">Détails & Spécifications</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-600">
                                @foreach ($product->specs as $key => $value)
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <td class="px-6 py-4 font-bold text-darknavy font-mono w-1/3">{{ $key }}</td>
                                        <td class="px-6 py-4 text-slate-500">{{ $value }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- Related Products Section -->
            @if (isset($related) && $related->count() > 0)
                <div>
                    <h2 class="text-xl font-bold text-darknavy font-mono mb-8 flex items-center gap-2">
                        <i data-lucide="package-search" class="w-5 h-5 text-primary-600"></i>
                        Produits Similaires Recommandés
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                        @foreach ($related as $p)
                            <div class="group bg-white border border-slate-100 rounded-3xl p-6 shadow-sm hover:shadow-xl hover:border-slate-200/50 transition duration-300 flex flex-col justify-between">
                                <div class="h-36 w-full bg-slate-50/50 rounded-2xl flex items-center justify-center p-4 mb-4">
                                    <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="max-h-full max-w-full object-contain">
                                </div>
                                <div class="space-y-4">
                                    <div>
                                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">{{ $p->brand?->name }}</span>
                                        <h3 class="text-xs font-bold text-darknavy line-clamp-2 hover:text-primary-600 transition">
                                            <a href="{{ route('products.show', $p->slug) }}">{{ $p->name }}</a>
                                        </h3>
                                    </div>
                                    <div class="flex justify-between items-center pt-3 border-t border-slate-100">
                                        <span class="text-sm font-black font-mono text-primary-600">{{ number_format($p->current_price, 2, ',', ' ') }} DH</span>
                                        <button @click="addToQuote({{ $p->id }})" class="p-2 rounded-lg bg-slate-50 text-slate-700 hover:bg-primary-600 hover:text-white transition"><i data-lucide="file-plus" class="w-4 h-4"></i></button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-layout>

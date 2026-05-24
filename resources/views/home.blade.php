<x-layout>
    <x-slot:title>HA GROUP | Grossiste Matériel Informatique Marrakech & Maroc</x-slot:title>
    <x-slot:description>HA GROUP : Distributeur et grossiste informatique leader à Marrakech et partout au Maroc. Imprimantes HP, portables Lenovo ThinkPad, composants PC et réseaux Cisco.</x-slot:description>

    <!-- SECTION 1: HERO (100vh with tech particle canvas & GSAP animations) -->
    <section class="relative min-h-[90vh] flex items-center justify-center bg-darknavy text-white overflow-hidden" id="hero-section">
        <!-- Canvas for dynamic tech particles -->
        <canvas id="hero-canvas" class="absolute inset-0 pointer-events-none opacity-45"></canvas>
        
        <!-- Abstract gradient overlays -->
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(37,99,235,0.15),transparent_65%)] pointer-events-none"></div>
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-primary-600/20 rounded-full filter blur-[100px] pointer-events-none"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-indigo-600/20 rounded-full filter blur-[100px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Hero Text Content -->
            <div class="lg:col-span-7 space-y-8 text-center lg:text-left">
                <!-- Trust Pill -->
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-800/80 border border-slate-700/50 backdrop-blur-md text-xs font-semibold tracking-wider text-primary-400 uppercase shadow-xl animate-fade-in shadow-primary-950/10">
                    <span class="w-2 h-2 rounded-full bg-primary-500 animate-ping"></span>
                    Grossiste Officiel & Prix Directs
                </div>

                <!-- Hero Heading (GSAP targets) -->
                <h1 class="text-4xl sm:text-5xl lg:text-6.5xl font-black tracking-tight leading-tight" id="hero-title">
                    Le Partenaire IT B2B<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-400 via-blue-500 to-indigo-400">De Votre Croissance</span>
                </h1>

                <!-- Subtitle -->
                <p class="text-base sm:text-lg text-slate-400 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-light" id="hero-desc">
                    Matériel informatique, solutions d'impression professionnelles, serveurs et infrastructures réseau en stock à Marrakech. Livraison express dans tout le Maroc.
                </p>

                <!-- CTAs -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start pt-4" id="hero-ctas">
                    <a href="{{ route('products.index') }}" class="flex items-center justify-center gap-2 bg-gradient-to-r from-primary-600 to-blue-600 text-white font-bold px-8 py-4 rounded-full shadow-lg shadow-primary-500/25 hover:shadow-xl hover:shadow-primary-500/40 hover:-translate-y-0.5 transition-all duration-300">
                        <span>Explorer le Catalogue</span>
                        <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </a>
                    <a href="{{ route('partner.index') }}" class="flex items-center justify-center gap-2 bg-slate-800 hover:bg-slate-700/80 text-white font-bold px-8 py-4 rounded-full border border-slate-700/50 backdrop-blur-md hover:-translate-y-0.5 transition-all duration-300">
                        <span>Devenir Partenaire</span>
                        <i data-lucide="handshake" class="w-5 h-5"></i>
                    </a>
                </div>

                <!-- Small Trust Badges -->
                <div class="grid grid-cols-3 gap-6 pt-12 border-t border-slate-800/80 max-w-lg mx-auto lg:mx-0" id="hero-badges">
                    <div class="text-center lg:text-left">
                        <div class="text-2xl sm:text-3xl font-black text-white font-mono">100%</div>
                        <div class="text-xs text-slate-500 font-semibold uppercase tracking-wider mt-1">B2B Pro</div>
                    </div>
                    <div class="text-center lg:text-left border-x border-slate-800/80 px-4">
                        <div class="text-2xl sm:text-3xl font-black text-white font-mono">24/48h</div>
                        <div class="text-xs text-slate-500 font-semibold uppercase tracking-wider mt-1">Livraison</div>
                    </div>
                    <div class="text-center lg:text-left">
                        <div class="text-2xl sm:text-3xl font-black text-white font-mono">10+</div>
                        <div class="text-xs text-slate-500 font-semibold uppercase tracking-wider mt-1">Marques IT</div>
                    </div>
                </div>
            </div>

            <!-- Hero Tech Card Mockup (Lenis/GSAP Floating) -->
            <div class="lg:col-span-5 hidden lg:block relative" id="hero-card-container">
                <!-- Floating geometric elements -->
                <div class="absolute -top-10 -left-10 w-20 h-20 bg-indigo-500/10 rounded-xl border border-indigo-500/20 rotate-12 float-anim-1"></div>
                <div class="absolute -bottom-10 -right-10 w-24 h-24 bg-primary-500/10 rounded-full border border-primary-500/20 float-anim-2"></div>
                
                <!-- Main Glass Card -->
                <div class="glass border border-slate-800/80 rounded-3xl p-8 shadow-2xl relative z-10 overflow-hidden transform hover:scale-[1.02] transition-all duration-500">
                    <div class="flex justify-between items-center mb-6">
                        <div class="flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                            <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                            <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                        </div>
                        <span class="text-xs font-mono text-slate-500">HA-GROUP // MARRAKECH</span>
                    </div>

                    <!-- Tech Detail Graphic -->
                    <div class="space-y-6 font-mono text-xs text-slate-400">
                        <div class="flex items-center gap-3 bg-slate-900/60 p-4 rounded-xl border border-slate-800/50">
                            <i data-lucide="printer" class="w-8 h-8 text-primary-500"></i>
                            <div>
                                <div class="text-white font-bold">HP LaserJet Pro M283fdw</div>
                                <div>Grossiste Référence: 7KW75A</div>
                                <div class="text-emerald-400 font-bold mt-1">En Stock permanent</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 bg-slate-900/60 p-4 rounded-xl border border-slate-800/50">
                            <i data-lucide="laptop" class="w-8 h-8 text-indigo-400"></i>
                            <div>
                                <div class="text-white font-bold">Lenovo ThinkPad L14 Gen 4</div>
                                <div>Gamme Professionnelle Intel Core i5</div>
                                <div class="text-emerald-400 font-bold mt-1">En Stock permanent</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 bg-slate-900/60 p-4 rounded-xl border border-slate-800/50">
                            <i data-lucide="shield" class="w-8 h-8 text-amber-500"></i>
                            <div>
                                <div class="text-white font-bold">Infrastructures Réseaux Cisco</div>
                                <div>Routeurs & Commutateurs d'Entreprise</div>
                                <div class="text-amber-400 font-bold mt-1">Sur Commande (24h)</div>
                            </div>
                        </div>
                    </div>

                    <!-- Glowing accent lines -->
                    <div class="absolute bottom-0 left-0 right-0 h-1.5 bg-gradient-to-r from-primary-500 to-indigo-600"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: CATEGORIES (Sticky-Stack visual decks) -->
    <section class="py-24 bg-slate-50 relative overflow-hidden" id="categories-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-20 space-y-4">
                <h2 class="text-xs font-bold text-primary-600 uppercase tracking-widest">Nos Univers B2B</h2>
                <p class="text-3xl sm:text-4xl font-black tracking-tight text-darknavy font-mono">
                    Découvrez nos Catégories Professionnelles
                </p>
                <div class="w-16 h-1 bg-primary-600 mx-auto rounded"></div>
            </div>

            <!-- Sticky Stack Deck of Cards -->
            <div class="space-y-16 max-w-5xl mx-auto">
                @foreach ($categories as $index => $category)
                    <div class="sticky top-28 bg-white border border-slate-100 rounded-3xl p-8 sm:p-12 shadow-xl flex flex-col md:flex-row gap-8 items-center transform transition-all duration-500 hover:shadow-2xl card-stack-item" style="margin-top: {{ $index * 12 }}px; z-index: {{ 10 + $index }}">
                        <!-- Left Icon Box -->
                        <div class="w-20 h-20 sm:w-28 sm:h-28 rounded-2xl bg-gradient-to-tr from-primary-50 to-primary-100/50 text-primary-600 flex items-center justify-center flex-shrink-0 shadow-inner">
                            <i data-lucide="{{ $category->icon ?? 'cpu' }}" class="w-10 h-10 sm:w-14 sm:h-14"></i>
                        </div>

                        <!-- Main Content -->
                        <div class="flex-1 space-y-4 text-center md:text-left">
                            <div class="flex flex-col md:flex-row md:items-center gap-2 justify-center md:justify-start">
                                <h3 class="text-xl sm:text-2xl font-black text-darknavy tracking-tight uppercase font-mono">{{ $category->name }}</h3>
                                <span class="inline-flex self-center px-3 py-1 rounded-full bg-slate-100 text-xs font-bold text-slate-500">{{ $category->products_count }} produits</span>
                            </div>
                            <p class="text-sm text-slate-500 leading-relaxed max-w-xl mx-auto md:mx-0">
                                {{ $category->description ?? 'Gamme de matériel informatique professionnel au meilleur prix grossiste.' }}
                            </p>

                            <!-- Sub-items or Featured list -->
                            <div class="flex flex-wrap gap-2 justify-center md:justify-start pt-2">
                                @foreach ($category->products as $p)
                                    <a href="{{ route('products.show', $p->slug) }}" class="text-xs font-semibold bg-slate-50 border border-slate-150 px-3.5 py-1.5 rounded-full text-slate-600 hover:bg-primary-50 hover:border-primary-200 hover:text-primary-600 transition">
                                        {{ $p->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- CTA Right -->
                        <div class="flex-shrink-0">
                            <a href="{{ route('categories.show', $category->slug) }}" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-bold px-6 py-3 rounded-full transition shadow-md shadow-primary-500/10">
                                <span>Voir l'Univers</span>
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 3: PROMOS (Horizontal scrolling rows) -->
    @if ($promoBanners->count() > 0)
        <section class="py-24 bg-darknavy text-white overflow-hidden relative" id="promo-section">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-12 flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
                <div class="space-y-3">
                    <h2 class="text-xs font-bold text-primary-400 uppercase tracking-widest">Offres Spéciales</h2>
                    <p class="text-3xl font-black font-mono">Nos Ventes Flash & Promos Grossiste</p>
                </div>
                <div class="flex gap-2">
                    <button id="promo-prev-btn" class="w-12 h-12 rounded-full border border-slate-800 flex items-center justify-center hover:bg-slate-800 text-slate-400 hover:text-white transition">
                        <i data-lucide="arrow-left" class="w-5 h-5"></i>
                    </button>
                    <button id="promo-next-btn" class="w-12 h-12 rounded-full border border-slate-800 flex items-center justify-center hover:bg-slate-800 text-slate-400 hover:text-white transition">
                        <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <!-- Horizontal Container (GSAP animation target) -->
            <div class="flex gap-8 overflow-x-auto px-4 sm:px-6 lg:px-8 pb-12 snap-x scrollbar-hide" id="promo-carousel" style="scroll-behavior: smooth;">
                @foreach ($promoBanners as $banner)
                    <div class="flex-shrink-0 w-[290px] sm:w-[450px] bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden snap-center group relative hover:border-slate-700 transition duration-300">
                        <div class="absolute inset-0">
                            <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="w-full h-full object-cover opacity-30 group-hover:opacity-40 transition-opacity duration-300">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/80 to-slate-900/40"></div>
                        </div>
                        <div class="p-8 sm:p-10 flex flex-col justify-between h-[300px] relative z-10">
                            <div class="space-y-4">
                                <span class="inline-block px-3 py-1 rounded bg-primary-600/30 text-xs font-bold text-primary-400 tracking-wider uppercase">Vente en Volume</span>
                                <h3 class="text-xl sm:text-2xl font-bold font-mono tracking-tight leading-tight group-hover:text-primary-400 transition">{{ $banner->title }}</h3>
                                <p class="text-xs sm:text-sm text-slate-400 font-light leading-relaxed line-clamp-2">{{ $banner->subtitle }}</p>
                            </div>

                            <div>
                                <a href="{{ $banner->link }}" class="inline-flex items-center gap-2 text-xs font-bold text-white group-hover:text-primary-400 transition uppercase tracking-wider">
                                    <span>Profiter de l'offre</span>
                                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Glowing abstract backdrops -->
                        <div class="absolute -bottom-10 -right-10 w-44 h-44 bg-primary-600/10 rounded-full filter blur-xl group-hover:bg-primary-600/20 transition-all duration-300"></div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- SECTION 4: FEATURED PRODUCTS (Interactive grid carousel with quote triggers) -->
    <section class="py-24 bg-white" id="featured-products-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-16">
                <div class="space-y-3">
                    <h2 class="text-xs font-bold text-primary-600 uppercase tracking-widest">Matériel en Stock</h2>
                    <p class="text-3xl sm:text-4xl font-black text-darknavy font-mono">Produits Vedettes HA GROUP</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('products.index') }}" class="text-sm font-bold bg-primary-50 text-primary-600 hover:bg-primary-600 hover:text-white px-5 py-2.5 rounded-full transition flex items-center gap-2">
                        <span>Voir tout le catalogue</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach ($featuredProducts as $product)
                    <div class="group bg-white border border-slate-100 rounded-3xl p-6 shadow-sm hover:shadow-xl hover:border-slate-200/50 transition-all duration-300 flex flex-col justify-between relative overflow-hidden">
                        <!-- Promo label -->
                        @if ($product->is_promo)
                            <div class="absolute top-4 left-4 bg-amber-500 text-white font-mono text-[10px] font-black px-2.5 py-1 rounded-full uppercase tracking-wider z-10 shadow-sm shadow-amber-500/10">
                                Promo
                            </div>
                        @endif

                        <!-- Product image container -->
                        <div class="h-44 w-full bg-slate-50/50 rounded-2xl flex items-center justify-center p-4 mb-6 group-hover:scale-[1.02] transition-transform duration-300 overflow-hidden">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain">
                        </div>

                        <!-- Meta details -->
                        <div class="space-y-2.5 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-center text-[10px] text-slate-400 uppercase font-bold tracking-wider">
                                    <span>{{ $product->brand?->name }}</span>
                                    <span>{{ $product->sku }}</span>
                                </div>
                                <h3 class="text-sm font-bold text-darknavy hover:text-primary-600 transition line-clamp-2 mt-1">
                                    <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                                </h3>
                            </div>

                            <div class="pt-4 border-t border-slate-100">
                                <!-- Price & Stock -->
                                <div class="flex justify-between items-end">
                                    <div>
                                        <div class="text-[10px] text-slate-400 uppercase font-semibold">Prix Grossiste HT</div>
                                        <div class="flex items-center gap-2">
                                            @if ($product->is_promo && $product->promo_price)
                                                <span class="text-base font-black font-mono text-primary-600">{{ number_format($product->promo_price, 2, ',', ' ') }} DH</span>
                                                <span class="text-xs text-slate-400 line-through font-mono">{{ number_format($product->price, 2, ',', ' ') }} DH</span>
                                            @else
                                                <span class="text-base font-black font-mono text-darknavy">{{ number_format($product->price, 2, ',', ' ') }} DH</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded
                                            @if ($product->stock_status === 'in_stock') bg-emerald-50 text-emerald-600 @elseif ($product->stock_status === 'on_demand') bg-amber-50 text-amber-600 @else bg-rose-50 text-rose-600 @endif">
                                            {{ $product->stock_label }}
                                        </span>
                                    </div>
                                </div>

                                <!-- AJAX Quote CTA -->
                                <div class="mt-4">
                                    @if ($product->stock_status !== 'out_of_stock')
                                        <button @click="addToQuote({{ $product->id }})" class="w-full bg-slate-900 hover:bg-primary-600 text-white hover:shadow-lg hover:shadow-primary-500/10 font-bold text-xs py-3 rounded-xl transition flex items-center justify-center gap-1.5 focus:outline-none">
                                            <i data-lucide="file-plus-2" class="w-4 h-4"></i>
                                            <span>Ajouter au Devis</span>
                                        </button>
                                    @else
                                        <a href="{{ route('contact.index', ['product' => $product->sku]) }}" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs py-3 rounded-xl transition flex items-center justify-center gap-1.5">
                                            <i data-lucide="mail" class="w-4 h-4"></i>
                                            <span>Nous Contacter</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 5: TOP VENTES / MEILLEURES ROTATIONS (Dynamic tabs with GSAP) -->
    <section class="py-24 bg-slate-50" id="top-ventes-section" x-data="{ activeTab: 'best' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                <h2 class="text-xs font-bold text-primary-600 uppercase tracking-widest">Fortes Demandes</h2>
                <p class="text-3xl sm:text-4xl font-black text-darknavy font-mono">Meilleures Rotations B2B</p>
                
                <!-- Tab Triggers -->
                <div class="inline-flex bg-white p-1.5 rounded-full border border-slate-200 shadow-sm mt-6">
                    <button @click="activeTab = 'best'" :class="activeTab === 'best' ? 'bg-primary-600 text-white' : 'text-slate-600 hover:text-darknavy'" class="px-6 py-2.5 rounded-full text-sm font-bold transition focus:outline-none">
                        Meilleures Ventes
                    </button>
                    <button @click="activeTab = 'news'" :class="activeTab === 'news' ? 'bg-primary-600 text-white' : 'text-slate-600 hover:text-darknavy'" class="px-6 py-2.5 rounded-full text-sm font-bold transition focus:outline-none">
                        Nouveaux Arrivages
                    </button>
                </div>
            </div>

            <!-- Tab 1 Content: Best Sellers -->
            <div x-show="activeTab === 'best'" x-transition:enter="transition ease-out duration-300" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach ($bestSellers as $product)
                    <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                        <div class="h-36 w-full bg-slate-50/50 rounded-2xl flex items-center justify-center p-4 mb-4">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain">
                        </div>
                        <div class="space-y-4">
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">{{ $product->brand?->name }}</span>
                                <h3 class="text-xs font-bold text-darknavy line-clamp-2 hover:text-primary-600 transition"><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
                            </div>
                            <div class="flex justify-between items-center pt-3 border-t border-slate-100">
                                <span class="text-sm font-black font-mono text-primary-600">{{ number_format($product->current_price, 2, ',', ' ') }} DH</span>
                                <button @click="addToQuote({{ $product->id }})" class="p-2 rounded-lg bg-slate-50 text-slate-700 hover:bg-primary-600 hover:text-white hover:shadow-md transition"><i data-lucide="file-plus" class="w-4 h-4"></i></button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Tab 2 Content: New Products -->
            <div x-show="activeTab === 'news'" x-transition:enter="transition ease-out duration-300" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8" x-cloak>
                @foreach ($newProducts as $product)
                    <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                        <div class="h-36 w-full bg-slate-50/50 rounded-2xl flex items-center justify-center p-4 mb-4">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain">
                        </div>
                        <div class="space-y-4">
                            <div>
                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">{{ $product->brand?->name }}</span>
                                <h3 class="text-xs font-bold text-darknavy line-clamp-2 hover:text-primary-600 transition"><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
                            </div>
                            <div class="flex justify-between items-center pt-3 border-t border-slate-100">
                                <span class="text-sm font-black font-mono text-primary-600">{{ number_format($product->current_price, 2, ',', ' ') }} DH</span>
                                <button @click="addToQuote({{ $product->id }})" class="p-2 rounded-lg bg-slate-50 text-slate-700 hover:bg-primary-600 hover:text-white hover:shadow-md transition"><i data-lucide="file-plus" class="w-4 h-4"></i></button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 6: MARQUES (Infinite loop marquee) -->
    <section class="py-16 bg-white border-y border-slate-100 overflow-hidden" id="brands-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
            <h3 class="text-center text-xs font-bold text-slate-400 uppercase tracking-widest">Nos Marques Distribuées</h3>
        </div>
        
        <!-- Infinite Marquee wrapper -->
        <div class="relative w-full flex items-center overflow-x-hidden py-4">
            <div class="flex gap-16 whitespace-nowrap animate-marquee flex-shrink-0">
                @foreach ($brands as $brand)
                    <div class="flex items-center justify-center w-36 h-16">
                        <img src="{{ $brand->logo_url }}" alt="{{ $brand->name }}" class="max-h-full max-w-full object-contain opacity-60 hover:opacity-100 transition duration-300">
                    </div>
                @endforeach
            </div>
            <!-- Duplicated for seamless loop -->
            <div class="flex gap-16 whitespace-nowrap animate-marquee flex-shrink-0" aria-hidden="true">
                @foreach ($brands as $brand)
                    <div class="flex items-center justify-center w-36 h-16">
                        <img src="{{ $brand->logo_url }}" alt="{{ $brand->name }}" class="max-h-full max-w-full object-contain opacity-60 hover:opacity-100 transition duration-300">
                    </div>
                @endforeach
            </div>
        </div>

        <style>
            @keyframes marquee {
                0% { transform: translateX(0%); }
                100% { transform: translateX(-100%); }
            }
            .animate-marquee {
                animation: marquee 25s linear infinite;
            }
        </style>
    </section>

    <!-- SECTION 7: SOLUTIONS B2B (High-tech service cards with Lucide icons) -->
    <section class="py-24 bg-white" id="solutions-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-20 space-y-4">
                <h2 class="text-xs font-bold text-primary-600 uppercase tracking-widest">Expertises Métiers</h2>
                <p class="text-3xl sm:text-4xl font-black text-darknavy font-mono">Solutions Informatiques Globales</p>
                <div class="w-16 h-1 bg-primary-600 mx-auto rounded"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Solutions Card 1 -->
                <div class="bg-slate-50 hover:bg-darknavy hover:text-white border border-slate-100 rounded-3xl p-8 transition-all duration-500 group shadow-sm hover:shadow-2xl hover:-translate-y-1">
                    <div class="w-12 h-12 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center mb-6 group-hover:bg-primary-600 group-hover:text-white transition">
                        <i data-lucide="printer" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-darknavy group-hover:text-white transition font-mono mb-3">Parc d'Impression</h3>
                    <p class="text-sm text-slate-500 group-hover:text-slate-400 transition leading-relaxed">
                        Gestion complète et optimisation de vos parcs d'impression professionnels avec matériels HP LaserJet & consommables garantis.
                    </p>
                </div>
                <!-- Solutions Card 2 -->
                <div class="bg-slate-50 hover:bg-darknavy hover:text-white border border-slate-100 rounded-3xl p-8 transition-all duration-500 group shadow-sm hover:shadow-2xl hover:-translate-y-1">
                    <div class="w-12 h-12 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center mb-6 group-hover:bg-primary-600 group-hover:text-white transition">
                        <i data-lucide="laptop" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-darknavy group-hover:text-white transition font-mono mb-3">Flotte Informatique</h3>
                    <p class="text-sm text-slate-500 group-hover:text-slate-400 transition leading-relaxed">
                        Équipez vos collaborateurs avec les PC portables professionnels de référence : Lenovo ThinkPad et Dell Latitude configurés sur-mesure.
                    </p>
                </div>
                <!-- Solutions Card 3 -->
                <div class="bg-slate-50 hover:bg-darknavy hover:text-white border border-slate-100 rounded-3xl p-8 transition-all duration-500 group shadow-sm hover:shadow-2xl hover:-translate-y-1">
                    <div class="w-12 h-12 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center mb-6 group-hover:bg-primary-600 group-hover:text-white transition">
                        <i data-lucide="server" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-darknavy group-hover:text-white transition font-mono mb-3">Infrastructures & Serveurs</h3>
                    <p class="text-sm text-slate-500 group-hover:text-slate-400 transition leading-relaxed">
                        Serveurs Dell PowerEdge et stockage haute capacité en stock pour assurer l'hébergement et la sécurité de vos données.
                    </p>
                </div>
                <!-- Solutions Card 4 -->
                <div class="bg-slate-50 hover:bg-darknavy hover:text-white border border-slate-100 rounded-3xl p-8 transition-all duration-500 group shadow-sm hover:shadow-2xl hover:-translate-y-1">
                    <div class="w-12 h-12 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center mb-6 group-hover:bg-primary-600 group-hover:text-white transition">
                        <i data-lucide="shield-alert" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-darknavy group-hover:text-white transition font-mono mb-3">Réseaux & Sécurité</h3>
                    <p class="text-sm text-slate-500 group-hover:text-slate-400 transition leading-relaxed">
                        Solutions de commutation et pare-feu professionnels Cisco & TP-Link pour sécuriser vos transmissions locales et distantes.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 8: ACTUALITÉS (News blog layout) -->
    @if ($news->count() > 0)
        <section class="py-24 bg-slate-50" id="actualites-section">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-16">
                    <div class="space-y-3 text-center md:text-left">
                        <h2 class="text-xs font-bold text-primary-600 uppercase tracking-widest">Actu & Événements</h2>
                        <p class="text-3xl sm:text-4xl font-black text-darknavy font-mono">Le Blog HA GROUP</p>
                    </div>
                    <div>
                        <a href="{{ route('news.index') }}" class="text-sm font-bold bg-white text-slate-800 hover:bg-slate-900 hover:text-white px-5 py-2.5 rounded-full border border-slate-200 shadow-sm transition flex items-center gap-2 justify-center">
                            <span>Lire toutes les actualités</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach ($news as $article)
                        <article class="bg-white border border-slate-100 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl hover:border-slate-200/50 transition-all duration-300 flex flex-col justify-between group">
                            <div>
                                <!-- Image with hover scale -->
                                <div class="h-48 w-full overflow-hidden relative">
                                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent z-10"></div>
                                </div>

                                <div class="p-6 space-y-4">
                                    <time class="text-xs font-mono text-slate-400" datetime="{{ $article->published_at }}">{{ $article->published_at?->format('d/m/Y') }}</time>
                                    <h3 class="text-base font-bold text-darknavy hover:text-primary-600 transition font-mono leading-snug line-clamp-2">
                                        <a href="{{ route('news.show', $article->slug) }}">{{ $article->title }}</a>
                                    </h3>
                                    <p class="text-xs text-slate-500 leading-relaxed line-clamp-3">
                                        {{ $article->excerpt }}
                                    </p>
                                </div>
                            </div>

                            <div class="p-6 pt-0">
                                <a href="{{ route('news.show', $article->slug) }}" class="inline-flex items-center gap-1 text-xs font-bold text-primary-600 hover:text-darknavy transition">
                                    <span>Lire l'article</span>
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- SECTION 9: DEVENIR PARTENAIRE (Premium dark recruitment block with submission form) -->
    <section class="py-24 bg-darknavy text-white relative overflow-hidden" id="partner-section" x-data="partnerFormStore">
        <!-- background dynamic effects -->
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,rgba(37,99,235,0.1),transparent_50%)] pointer-events-none"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Info Panel -->
            <div class="lg:col-span-6 space-y-6">
                <span class="inline-block px-3 py-1 rounded bg-primary-600/30 text-xs font-bold text-primary-400 uppercase tracking-widest">Rejoignez le Réseau</span>
                <h2 class="text-3xl sm:text-4xl font-black font-mono leading-tight">Devenez Revendeur<br>Agréé HA GROUP</h2>
                <p class="text-slate-400 text-sm leading-relaxed max-w-lg">
                    Vous êtes un intégrateur, un revendeur de matériel ou un prestataire informatique au Maroc ? Associez-vous à HA GROUP pour bénéficier de conditions grossistes exceptionnelles : stocks disponibles, prix préférentiels, formations certifiées et hotline commerciale prioritaire.
                </p>

                <!-- Key Benefits -->
                <ul class="space-y-3.5 pt-4">
                    <li class="flex items-center gap-3 text-sm">
                        <div class="w-6 h-6 rounded-full bg-primary-500/20 text-primary-400 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <span>Tarifs revendeurs exclusifs non publics</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm">
                        <div class="w-6 h-6 rounded-full bg-primary-500/20 text-primary-400 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <span>Hotline GSM dédiée pour devis instantanés</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm">
                        <div class="w-6 h-6 rounded-full bg-primary-500/20 text-primary-400 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <span>Livraison express partout au Maroc</span>
                    </li>
                </ul>
            </div>

            <!-- Right Interactive Form -->
            <div class="lg:col-span-6">
                <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 sm:p-10 shadow-2xl relative">
                    <!-- Loading Cover -->
                    <div x-show="loading" class="absolute inset-0 bg-slate-900/80 backdrop-blur-sm rounded-3xl flex items-center justify-center z-20" x-cloak>
                        <div class="flex flex-col items-center gap-3">
                            <span class="w-8 h-8 rounded-full border-4 border-slate-700 border-t-primary-500 animate-spin"></span>
                            <span class="text-xs font-mono text-slate-400">Transmission en cours...</span>
                        </div>
                    </div>

                    <!-- Success State -->
                    <template x-if="success">
                        <div class="text-center py-10 space-y-6">
                            <div class="w-16 h-16 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 rounded-full flex items-center justify-center mx-auto shadow-lg shadow-emerald-500/10">
                                <i data-lucide="check-circle" class="w-8 h-8"></i>
                            </div>
                            <div class="space-y-2">
                                <h3 class="text-lg font-bold font-mono text-white">Demande Transmise !</h3>
                                <p class="text-xs text-slate-400 max-w-[320px] mx-auto">Notre service de partenariat B2B étudie votre dossier. Vous recevrez une réponse sous 24h par email ou téléphone.</p>
                            </div>
                            <button @click="success = false" class="bg-slate-800 hover:bg-slate-750 text-white text-xs font-bold px-6 py-3 rounded-full transition">Envoyer une autre demande</button>
                        </div>
                    </template>

                    <!-- Form Content -->
                    <form @submit.prevent="submitForm" x-show="!success" class="space-y-5" x-cloak>
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Entreprise *</label>
                                <input type="text" x-model="form.company" required placeholder="SARL, Auto-entrepreneur..." class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition text-white">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Nom du Contact *</label>
                                <input type="text" x-model="form.contact_name" required placeholder="Votre nom complet" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition text-white">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Email Professionnel *</label>
                                <input type="email" x-model="form.email" required placeholder="contact@votreentreprise.ma" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition text-white">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Téléphone *</label>
                                <input type="tel" x-model="form.phone" required placeholder="06XXXXXXXX" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition text-white">
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Secteur d'Activité *</label>
                            <select x-model="form.sector" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition text-slate-400">
                                <option value="retail">Revendeur de Matériel Informatique</option>
                                <option value="integrator">Intégrateur & Installateur Réseau</option>
                                <option value="corporate">Prestataire Services IT & Infogérance</option>
                                <option value="other">Autre Entreprise IT</option>
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Votre Message & ICE</label>
                            <textarea x-model="form.message" rows="3" placeholder="Présentez brièvement vos besoins ou indiquez votre ICE..." class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition text-white"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-primary-600 hover:bg-primary-500 hover:shadow-lg hover:shadow-primary-500/20 text-white font-bold py-3.5 rounded-xl transition flex items-center justify-center gap-2">
                            <span>Soumettre ma Demande</span>
                            <i data-lucide="send" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 10: CONTACT & MAP DETAILS (Direct communication center) -->
    <section class="py-24 bg-white" id="contact-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <!-- Left Contact Info Details -->
            <div class="lg:col-span-5 space-y-8">
                <div class="space-y-3">
                    <h2 class="text-xs font-bold text-primary-600 uppercase tracking-widest">Nous Contacter</h2>
                    <p class="text-3xl sm:text-4xl font-black text-darknavy font-mono">Discutons de vos Projets IT</p>
                </div>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Notre équipe commerciale et technique basée à Marrakech est à votre entière disposition pour répondre à toutes vos demandes de cotation en volume et de projets réseau.
                </p>

                <!-- Direct Links Boxes -->
                <div class="space-y-4">
                    <div class="flex items-center gap-4 bg-slate-50 p-5 rounded-2xl border border-slate-100 hover:border-primary-200 hover:shadow-md transition duration-300">
                        <div class="w-11 h-11 rounded bg-primary-100/50 text-primary-600 flex items-center justify-center flex-shrink-0 border border-primary-100">
                            <i data-lucide="phone" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Téléphone Principal</div>
                            <a href="tel:+212635854545" class="text-base font-bold text-darknavy hover:text-primary-600 transition font-mono">06 35 85 45 45</a>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 bg-slate-50 p-5 rounded-2xl border border-slate-100 hover:border-emerald-200 hover:shadow-md transition duration-300">
                        <div class="w-11 h-11 rounded bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 border border-emerald-100">
                            <i data-lucide="message-square" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">WhatsApp Direct</div>
                            <a href="{{ route('whatsapp') }}" target="_blank" class="text-base font-bold text-emerald-600 hover:text-emerald-700 transition font-mono">+212 635 854545</a>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 bg-slate-50 p-5 rounded-2xl border border-slate-100 hover:border-indigo-200 hover:shadow-md transition duration-300">
                        <div class="w-11 h-11 rounded bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0 border border-indigo-100">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Email Support</div>
                            <a href="mailto:contact@hagroup.ma" class="text-base font-bold text-indigo-600 hover:text-indigo-700 transition font-mono">contact@hagroup.ma</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Map Block (Clean corporate styled visual box) -->
            <div class="lg:col-span-7">
                <div class="bg-slate-50 border border-slate-100 rounded-3xl p-4 shadow-sm overflow-hidden h-[400px] flex flex-col justify-between group">
                    <div class="rounded-2xl overflow-hidden bg-slate-200 h-[280px] w-full relative flex items-center justify-center">
                        <!-- Abstract high-tech styled map placeholder with coordinates -->
                        <div class="absolute inset-0 bg-darknavy flex flex-col items-center justify-center text-center p-6 space-y-4">
                            <div class="w-12 h-12 bg-primary-600 text-white rounded-full flex items-center justify-center animate-bounce shadow-lg shadow-primary-500/20">
                                <i data-lucide="map-pin" class="w-6 h-6"></i>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-white font-mono font-bold text-base">HA GROUP HEADQUARTERS</h3>
                                <p class="text-slate-400 text-xs font-light">Quartier Industriel, Marrakech, Maroc</p>
                            </div>
                            <a href="https://maps.google.com" target="_blank" class="bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold px-4 py-2 rounded-full border border-slate-700 transition">
                                Ouvrir sur Google Maps
                            </a>
                        </div>
                    </div>

                    <div class="p-4 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-500">
                        <span class="flex items-center gap-1.5"><i data-lucide="clock" class="w-4 h-4 text-primary-500"></i> Lun - Ven: 8h30 - 12h30 / 14h30 - 18h30</span>
                        <span class="flex items-center gap-1.5"><i data-lucide="calendar" class="w-4 h-4 text-primary-500"></i> Sam: 9h00 - 13h00</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive GSAP & Canvas particles scripts -->
    <script>
        // Hero Dynamic Tech Particles Canvas
        const canvas = document.getElementById('hero-canvas');
        if (canvas) {
            const ctx = canvas.getContext('2d');
            let width = canvas.width = canvas.offsetWidth;
            let height = canvas.height = canvas.offsetHeight;

            window.addEventListener('resize', () => {
                width = canvas.width = canvas.offsetWidth;
                height = canvas.height = canvas.offsetHeight;
            });

            const particles = [];
            const particleCount = 65;

            for (let i = 0; i < particleCount; i++) {
                particles.push({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    size: Math.random() * 2 + 1,
                    speedX: Math.random() * 0.4 - 0.2,
                    speedY: Math.random() * 0.4 - 0.2,
                    alpha: Math.random() * 0.5 + 0.2
                });
            }

            function animateParticles() {
                ctx.clearRect(0, 0, width, height);
                ctx.fillStyle = 'rgba(59, 130, 246, ';

                for (let i = 0; i < particleCount; i++) {
                    const p = particles[i];
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(59, 130, 246, ${p.alpha})`;
                    ctx.fill();

                    p.x += p.speedX;
                    p.y += p.speedY;

                    if (p.x < 0 || p.x > width) p.speedX *= -1;
                    if (p.y < 0 || p.y > height) p.speedY *= -1;
                }

                // Connect particles with faint lines
                ctx.strokeStyle = 'rgba(59, 130, 246, 0.05)';
                ctx.lineWidth = 0.5;
                for (let i = 0; i < particleCount; i++) {
                    for (let j = i + 1; j < particleCount; j++) {
                        const dist = Math.hypot(particles[i].x - particles[j].x, particles[i].y - particles[j].y);
                        if (dist < 100) {
                            ctx.beginPath();
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(particles[j].x, particles[j].y);
                            ctx.stroke();
                        }
                    }
                }

                requestAnimationFrame(animateParticles);
            }
            animateParticles();
        }

        // GSAP reveals on hero & stack
        document.addEventListener('DOMContentLoaded', () => {
            gsap.registerPlugin(ScrollTrigger);

            // Stagger hero elements
            gsap.from('#hero-title', { opacity: 0, y: 30, duration: 1, ease: 'power4.out', delay: 0.2 });
            gsap.from('#hero-desc', { opacity: 0, y: 20, duration: 1, ease: 'power4.out', delay: 0.4 });
            gsap.from('#hero-ctas', { opacity: 0, y: 20, duration: 1, ease: 'power4.out', delay: 0.5 });
            gsap.from('#hero-badges', { opacity: 0, duration: 1.2, ease: 'power3.out', delay: 0.7 });
            gsap.from('#hero-card-container', { opacity: 0, scale: 0.95, duration: 1.2, ease: 'power4.out', delay: 0.4 });

            // GSAP card stack scrub animation
            const cards = gsap.utils.toArray('.card-stack-item');
            if (cards.length > 0 && window.innerWidth >= 768) {
                cards.forEach((card, i) => {
                    if (i < cards.length - 1) {
                        gsap.to(card, {
                            scale: 0.94 - (cards.length - 1 - i) * 0.015,
                            scrollTrigger: {
                                trigger: card,
                                start: 'top top+=112',
                                endTrigger: cards[cards.length - 1],
                                end: 'top top+=112',
                                scrub: true,
                            }
                        });
                    }
                });
            }
        });

        // Alpine Partner Form controller
        document.addEventListener('alpine:init', () => {
            Alpine.data('partnerFormStore', () => ({
                loading: false,
                success: false,
                form: {
                    company: '',
                    contact_name: '',
                    email: '',
                    phone: '',
                    sector: 'retail',
                    message: ''
                },

                submitForm() {
                    this.loading = true;
                    fetch('{{ route("partner.store") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(this.form)
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.loading = false;
                        this.success = true;
                        // Reset form
                        this.form = { company: '', contact_name: '', email: '', phone: '', sector: 'retail', message: '' };
                        // Re-trigger Lucide icons dynamically
                        this.$nextTick(() => lucide.createIcons());
                    })
                    .catch(err => {
                        this.loading = false;
                        console.error(err);
                        alert("Une erreur s'est produite lors de l'envoi de votre demande.");
                    });
                }
            }));
        });
    </script>
</x-layout>

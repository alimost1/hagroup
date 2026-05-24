<x-layout>
    <x-slot:title>Catalogue Matériel Informatique B2B | HA GROUP grossiste</x-slot:title>
    <x-slot:description>Découvrez l'ensemble de notre catalogue informatique professionnel : impression, ordinateurs, composants PC et réseau. Tarifs grossistes en stock à Marrakech.</x-slot:description>

    <div class="py-12 bg-slate-50 min-h-screen">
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
                    <li class="flex items-center gap-1.5 text-slate-600" aria-current="page">
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                        <span>Produits</span>
                    </li>
                </ol>
            </nav>

            <!-- Page Title Header -->
            <div class="bg-gradient-to-r from-darknavy to-slate-900 text-white rounded-3xl p-8 sm:p-12 shadow-xl border border-slate-800 mb-12 relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 w-44 h-44 bg-primary-600/10 rounded-full filter blur-xl"></div>
                <div class="max-w-3xl space-y-4 relative z-10">
                    <span class="text-xs font-mono font-bold text-primary-400 uppercase tracking-widest">Grossiste Matériel Informatique Maroc</span>
                    <h1 class="text-2xl sm:text-4xl font-black font-mono tracking-tight">Le Catalogue B2B HA GROUP</h1>
                    <p class="text-sm text-slate-400 font-light leading-relaxed max-w-2xl">
                        Explorez notre gamme complète de matériels informatiques stockés à Marrakech : imprimantes HP LaserJet, ordinateurs professionnels Lenovo ThinkPad, solutions réseau Cisco et accessoires.
                    </p>
                </div>
            </div>

            <!-- Main Layout Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left Column: Filters Sidebar -->
                <aside class="lg:col-span-3 bg-white border border-slate-100 rounded-3xl p-6 shadow-sm sticky top-28 space-y-6">
                    <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                        <h2 class="text-sm font-bold text-darknavy uppercase font-mono flex items-center gap-1.5">
                            <i data-lucide="sliders-horizontal" class="w-4 h-4 text-primary-600"></i>
                            Filtres
                        </h2>
                        @if (request()->hasAny(['category', 'brand', 'promo', 'q']))
                            <a href="{{ route('products.index') }}" class="text-[10px] font-bold text-rose-500 hover:text-rose-700 transition uppercase tracking-wider flex items-center gap-0.5">
                                <i data-lucide="x" class="w-3.5 h-3.5"></i> Effacer
                            </a>
                        @endif
                    </div>

                    <!-- Search Input -->
                    <form method="GET" action="{{ route('products.index') }}" class="space-y-3">
                        @if (request()->category) <input type="hidden" name="category" value="{{ request()->category }}"> @endif
                        @if (request()->brand) <input type="hidden" name="brand" value="{{ request()->brand }}"> @endif
                        @if (request()->promo) <input type="hidden" name="promo" value="{{ request()->promo }}"> @endif

                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Recherche</h3>
                        <div class="relative">
                            <input type="text" name="q" placeholder="Nom, SKU, référence..." value="{{ request()->q }}" class="w-full bg-slate-50 border border-slate-100 rounded-xl pl-10 pr-4 py-2.5 text-xs text-slate-700 focus:outline-none focus:border-primary-500 focus:bg-white transition font-semibold">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        </div>
                    </form>

                    <!-- Category Filter -->
                    <form method="GET" action="{{ route('products.index') }}" class="space-y-3">
                        @if (request()->brand) <input type="hidden" name="brand" value="{{ request()->brand }}"> @endif
                        @if (request()->promo) <input type="hidden" name="promo" value="{{ request()->promo }}"> @endif
                        @if (request()->q) <input type="hidden" name="q" value="{{ request()->q }}"> @endif

                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Filtrer par catégorie</h3>
                        <select name="category" onchange="this.form.submit()" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-3.5 py-2.5 text-xs text-slate-600 focus:outline-none focus:border-primary-500 transition">
                            <option value="">Toutes les catégories</option>
                            <option value="impression" {{ request()->category === 'impression' ? 'selected' : '' }}>Impression</option>
                            <option value="ordinateurs" {{ request()->category === 'ordinateurs' ? 'selected' : '' }}>Ordinateurs</option>
                            <option value="composants" {{ request()->category === 'composants' ? 'selected' : '' }}>Composants</option>
                            <option value="accessoires" {{ request()->category === 'accessoires' ? 'selected' : '' }}>Accessoires</option>
                            <option value="reseau-securite" {{ request()->category === 'reseau-securite' ? 'selected' : '' }}>Réseau & Sécurité</option>
                        </select>
                    </form>

                    <!-- Brand Filter -->
                    <form method="GET" action="{{ route('products.index') }}" class="space-y-3">
                        @if (request()->category) <input type="hidden" name="category" value="{{ request()->category }}"> @endif
                        @if (request()->promo) <input type="hidden" name="promo" value="{{ request()->promo }}"> @endif
                        @if (request()->q) <input type="hidden" name="q" value="{{ request()->q }}"> @endif

                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Filtrer par marque</h3>
                        <select name="brand" onchange="this.form.submit()" class="w-full bg-slate-50 border border-slate-100 rounded-xl px-3.5 py-2.5 text-xs text-slate-600 focus:outline-none focus:border-primary-500 transition">
                            <option value="">Toutes les marques</option>
                            <option value="hp" {{ request()->brand === 'hp' ? 'selected' : '' }}>HP</option>
                            <option value="lenovo" {{ request()->brand === 'lenovo' ? 'selected' : '' }}>Lenovo</option>
                            <option value="dell" {{ request()->brand === 'dell' ? 'selected' : '' }}>Dell</option>
                            <option value="asus" {{ request()->brand === 'asus' ? 'selected' : '' }}>ASUS</option>
                            <option value="canon" {{ request()->brand === 'canon' ? 'selected' : '' }}>Canon</option>
                            <option value="epson" {{ request()->brand === 'epson' ? 'selected' : '' }}>Epson</option>
                            <option value="logitech" {{ request()->brand === 'logitech' ? 'selected' : '' }}>Logitech</option>
                            <option value="microsoft" {{ request()->brand === 'microsoft' ? 'selected' : '' }}>Microsoft</option>
                            <option value="tp-link" {{ request()->brand === 'tp-link' ? 'selected' : '' }}>TP-Link</option>
                            <option value="cisco" {{ request()->brand === 'cisco' ? 'selected' : '' }}>Cisco</option>
                        </select>
                    </form>

                    <!-- Promotions toggle -->
                    <div class="flex items-center justify-between pt-2">
                        <span class="text-xs font-bold text-slate-500">Offres en Promotion</span>
                        <a href="{{ route('products.index', array_merge(request()->except('promo'), request()->promo ? [] : ['promo' => 1])) }}" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none {{ request()->promo ? 'bg-primary-600' : 'bg-slate-200' }}">
                            <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ request()->promo ? 'translate-x-5' : 'translate-x-0' }}"></span>
                        </a>
                    </div>
                </aside>

                <!-- Right Column: Product grid listing -->
                <main class="lg:col-span-9 space-y-8">
                    @if ($products->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                            @foreach ($products as $product)
                                <div class="group bg-white border border-slate-100 rounded-3xl p-6 shadow-sm hover:shadow-xl hover:border-slate-200/50 transition-all duration-300 flex flex-col justify-between relative overflow-hidden">
                                    <!-- Promo label -->
                                    @if ($product->is_promo)
                                        <div class="absolute top-4 left-4 bg-amber-500 text-white font-mono text-[10px] font-black px-2.5 py-1 rounded-full uppercase tracking-wider z-10">
                                            Promo
                                        </div>
                                    @endif

                                    <!-- Product image container -->
                                    <div class="h-40 w-full bg-slate-50/50 rounded-2xl flex items-center justify-center p-4 mb-6">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain group-hover:scale-[1.02] transition-transform duration-300">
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
                                                    <div class="text-[10px] text-slate-400 uppercase font-semibold">Prix HT</div>
                                                    <div class="flex items-center gap-2">
                                                        @if ($product->is_promo && $product->promo_price)
                                                            <span class="text-base font-black font-mono text-primary-600">{{ number_format($product->promo_price, 2, ',', ' ') }} DH</span>
                                                        @else
                                                            <span class="text-base font-black font-mono text-darknavy">{{ number_format($product->price, 2, ',', ' ') }} DH</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <span class="inline-flex items-center gap-1 text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 rounded
                                                        @if ($product->stock_status === 'in_stock') bg-emerald-50 text-emerald-600 @elseif ($product->stock_status === 'on_demand') bg-amber-50 text-amber-600 @else bg-rose-50 text-rose-600 @endif">
                                                        {{ $product->stock_label }}
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- AJAX Quote CTA -->
                                            <div class="mt-4">
                                                @if ($product->stock_status !== 'out_of_stock')
                                                    <button @click="addToQuote({{ $product->id }})" class="w-full bg-slate-900 hover:bg-primary-600 text-white font-bold text-xs py-3 rounded-xl transition flex items-center justify-center gap-1.5 focus:outline-none">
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

                        <!-- Pagination Links -->
                        <div class="pt-10 border-t border-slate-200">
                            {{ $products->links() }}
                        </div>
                    @else
                        <!-- Empty Grid State -->
                        <div class="bg-white border border-slate-100 rounded-3xl p-16 text-center shadow-sm flex flex-col items-center justify-center">
                            <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 mb-4 border border-slate-100">
                                <i data-lucide="package-open" class="w-8 h-8"></i>
                            </div>
                            <h3 class="text-sm font-bold text-darknavy font-mono">Aucun produit trouvé</h3>
                            <p class="text-xs text-slate-400 mt-1 max-w-[280px] leading-relaxed">Il n'y a aucun produit correspondant à vos filtres de recherche dans notre catalogue.</p>
                            <a href="{{ route('products.index') }}" class="mt-6 text-xs font-bold bg-primary-50 text-primary-600 px-5 py-2.5 rounded-full hover:bg-primary-600 hover:text-white transition">Réinitialiser la recherche</a>
                        </div>
                    @endif
                </main>
            </div>
        </div>
    </div>
</x-layout>

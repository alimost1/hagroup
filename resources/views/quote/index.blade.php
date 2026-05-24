<x-layout>
    <x-slot:title>Ma Demande de Devis B2B | HA GROUP grossiste informatique</x-slot:title>
    <x-slot:description>Validez votre demande de devis grossiste pour matériel informatique à Marrakech et partout au Maroc. Obtenez une cotation B2B sur-mesure sous 24h.</x-slot:description>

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
                        <span>Mon Devis</span>
                    </li>
                </ol>
            </nav>

            <div class="text-center max-w-3xl mx-auto mb-12 space-y-4">
                <h1 class="text-3xl sm:text-4xl font-black text-darknavy font-mono tracking-tight">Votre Panier de Devis B2B</h1>
                <p class="text-sm text-slate-400 font-light leading-relaxed">
                    Veuillez vérifier les articles ci-dessous et remplir les informations de votre entreprise pour recevoir une proposition commerciale formelle (cotation HT, conditions de livraison et de paiement).
                </p>
            </div>

            <!-- Main Layout Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left Column: Items list (Dynamic Alpine.js binding) -->
                <div class="lg:col-span-7 bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                        <h2 class="text-sm font-bold text-darknavy font-mono uppercase flex items-center gap-1.5">
                            <i data-lucide="file-text" class="w-4 h-4 text-primary-600"></i>
                            Articles du devis
                        </h2>
                        <span class="inline-flex px-3 py-1 rounded-full bg-slate-100 text-xs font-bold text-slate-500 font-mono" x-text="cartItems.length + ' ligne(s)'"></span>
                    </div>

                    <!-- Cart Empty State -->
                    <div x-show="cartItems.length === 0" class="text-center py-16 flex flex-col items-center justify-center">
                        <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 mb-4 border border-slate-100">
                            <i data-lucide="file-question" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-sm font-bold text-slate-700">Aucun produit dans votre devis</h3>
                        <p class="text-xs text-slate-500 mt-1 max-w-[280px]">Explorez notre catalogue et ajoutez des articles à votre demande.</p>
                        <a href="{{ route('home') }}" class="mt-6 text-xs font-bold bg-primary-600 text-white px-5 py-2.5 rounded-full hover:bg-primary-700 transition">Retour à l'accueil</a>
                    </div>

                    <!-- Items List -->
                    <div x-show="cartItems.length > 0" class="divide-y divide-slate-100" x-cloak>
                        <template x-for="item in cartItems" :key="item.id">
                            <div class="flex py-6 first:pt-0 last:pb-0 items-start">
                                <div class="h-20 w-20 flex-shrink-0 overflow-hidden rounded-xl border border-slate-100 bg-slate-50 flex items-center justify-center p-2">
                                    <img :src="item.image" :alt="item.name" class="max-h-full max-w-full object-contain">
                                </div>
                                <div class="ml-4 flex flex-1 flex-col">
                                    <div>
                                        <div class="flex justify-between text-sm font-bold text-darknavy">
                                            <h3 class="line-clamp-2" x-text="item.name"></h3>
                                            <p class="ml-4 font-mono text-primary-600" x-text="formatPrice(item.price * item.quantity) + ' DH'"></p>
                                        </div>
                                        <p class="mt-1 text-xs text-slate-400 font-mono" x-text="'SKU: ' + item.sku"></p>
                                    </div>
                                    <div class="flex flex-1 items-end justify-between text-xs mt-4">
                                        <div class="flex items-center border border-slate-200 rounded-lg overflow-hidden bg-slate-50">
                                            <button @click="updateQuantity(item.id, item.quantity - 1)" class="px-2.5 py-1.5 hover:bg-slate-100 font-bold text-slate-600 transition focus:outline-none">-</button>
                                            <span class="px-3.5 py-1.5 font-mono bg-white text-slate-800 font-bold border-x border-slate-200" x-text="item.quantity"></span>
                                            <button @click="updateQuantity(item.id, item.quantity + 1)" class="px-2.5 py-1.5 hover:bg-slate-100 font-bold text-slate-600 transition focus:outline-none">+</button>
                                        </div>
                                        <button type="button" @click="removeFromQuote(item.id)" class="font-bold text-rose-500 hover:text-rose-700 transition flex items-center gap-1">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            <span>Retirer</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Totals Estimation -->
                    <div x-show="cartItems.length > 0" class="pt-6 border-t border-slate-100 flex justify-between items-center bg-slate-50/50 p-6 rounded-2xl border border-slate-100" x-cloak>
                        <div>
                            <div class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Estimation Totale B2B HT</div>
                            <div class="text-xs text-slate-400 mt-0.5">* Hors frais de livraison / taxes applicables</div>
                        </div>
                        <span class="font-mono text-xl sm:text-2xl font-black text-primary-600" x-text="formatPrice(cartItems.reduce((acc, item) => acc + (item.price * item.quantity), 0)) + ' DH'"></span>
                    </div>
                </div>

                <!-- Right Column: B2B Checkout Form -->
                <div class="lg:col-span-5" x-show="cartItems.length > 0" x-cloak>
                    <div class="bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
                        <div class="pb-4 border-b border-slate-100">
                            <h2 class="text-sm font-bold text-darknavy font-mono uppercase flex items-center gap-1.5">
                                <i data-lucide="shield-check" class="w-4 h-4 text-primary-600"></i>
                                Informations Entreprise
                            </h2>
                        </div>

                        <!-- Success Alert from Backend Session -->
                        @if (session('success'))
                            <div class="bg-emerald-50 border border-emerald-100 p-5 rounded-2xl text-center space-y-3">
                                <div class="w-12 h-12 bg-emerald-500/20 text-emerald-600 border border-emerald-500/30 rounded-full flex items-center justify-center mx-auto">
                                    <i data-lucide="check" class="w-6 h-6"></i>
                                </div>
                                <div class="text-xs text-emerald-800 font-bold leading-relaxed">{{ session('success') }}</div>
                                <a href="{{ route('home') }}" class="inline-block mt-2 text-xs font-bold bg-slate-900 text-white px-4 py-2 rounded-full transition">Continuer mes recherches</a>
                            </div>
                        @else
                            <!-- Checkout Submission Form -->
                            <form method="POST" action="{{ route('quote.store') }}" class="space-y-5">
                                @csrf

                                <!-- Hidden items bound dynamically to Alpine.js -->
                                <template x-for="(item, index) in cartItems" :key="item.id">
                                    <div>
                                        <input type="hidden" :name="'items['+index+'][product_id]'" :value="item.id">
                                        <input type="hidden" :name="'items['+index+'][product_name]'" :value="item.name">
                                        <input type="hidden" :name="'items['+index+'][quantity]'" :value="item.quantity">
                                    </div>
                                </template>

                                <div class="space-y-1.5">
                                    <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Nom de l'entreprise *</label>
                                    <input type="text" name="company" required placeholder="SARL, SA, Auto-entrepreneur..." value="{{ old('company') }}" class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-800 font-semibold">
                                </div>

                                <div class="space-y-1.5">
                                    <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Identifiant Commun de l'Entreprise (ICE)</label>
                                    <input type="text" name="ice" placeholder="Numéro ICE (15 chiffres)" value="{{ old('ice') }}" class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-800 font-semibold">
                                </div>

                                <div class="space-y-1.5">
                                    <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Nom du contact complet *</label>
                                    <input type="text" name="name" required placeholder="Votre nom complet" value="{{ old('name') }}" class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-800 font-semibold">
                                </div>

                                <div class="space-y-1.5">
                                    <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Email Professionnel *</label>
                                    <input type="email" name="email" required placeholder="contact@votreentreprise.ma" value="{{ old('email') }}" class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-800 font-semibold">
                                </div>

                                <div class="space-y-1.5">
                                    <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Téléphone de contact *</label>
                                    <input type="tel" name="phone" required placeholder="06XXXXXXXX" value="{{ old('phone') }}" class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-800 font-semibold font-mono">
                                </div>

                                <div class="space-y-1.5">
                                    <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Instructions spéciales ou Détails de livraison</label>
                                    <textarea name="message" rows="3" placeholder="Ex: Livraison demandée à Casablanca, paiement par chèque, etc..." class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-800 font-light">{{ old('message') }}</textarea>
                                </div>

                                <button type="submit" class="w-full bg-gradient-to-r from-primary-600 to-indigo-600 hover:from-primary-500 hover:to-indigo-500 hover:shadow-lg hover:shadow-primary-500/20 text-white font-bold py-3.5 rounded-xl transition flex items-center justify-center gap-2">
                                    <span>Valider ma Demande de Devis</span>
                                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>

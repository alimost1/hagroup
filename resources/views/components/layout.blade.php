<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'HA GROUP - Grossiste Matériel Informatique & Réseau au Maroc' }}</title>
    <meta name="description" content="{{ $description ?? 'HA GROUP : Grossiste informatique de confiance à Marrakech. Distribution de matériel informatique, impression, ordinateurs, composants et réseau partout au Maroc.' }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS (compiled or via script for local ease) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#2563eb', // Spec primary blue
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        },
                        darknavy: '#0F172A', // Spec dark navy
                        emerald: {
                            600: '#059669', // Spec green
                        },
                        amber: {
                            500: '#F59E0B', // Spec amber
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- GSAP & ScrollTrigger -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    
    <!-- Lenis Smooth Scroll -->
    <script src="https://unpkg.com/@studio-freight/lenis@1.0.42/dist/lenis.min.js"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Style tweaks -->
    <style>
        [x-cloak] { display: none !important; }
        .lenis.lenis-smooth { scroll-behavior: auto !important; }
        .lenis.lenis-smooth [data-lenis-prevent] { overscroll-behavior: contain; }
        .lenis.lenis-stopped { overflow: hidden; }
        .lenis.lenis-scrolling iframe { pointer-events: none; }
        
        /* Premium custom scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0F172A; }
        ::-webkit-scrollbar-thumb { background: #3b82f6; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #2563eb; }
        
        /* Glassmorphism utility */
        .glass {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased selection:bg-primary-500 selection:text-white"
      x-data="quoteCartStore"
      @keydown.escape="isDrawerOpen = false">

    <!-- Top Announcement Bar -->
    <div class="bg-darknavy text-white text-xs py-2.5 px-4 sm:px-6 lg:px-8 border-b border-slate-800 relative z-50">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-4">
                <span class="flex items-center gap-1.5 text-slate-300">
                    <i data-lucide="truck" class="w-3.5 h-3.5 text-primary-400"></i>
                    Livraison partout au Maroc (24h/48h)
                </span>
                <span class="hidden md:inline text-slate-500">|</span>
                <span class="hidden md:flex items-center gap-1.5 text-slate-300">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-400"></i>
                    Garantie & Support Officiel
                </span>
            </div>
            <div class="flex items-center gap-5">
                <a href="tel:+212635854545" class="flex items-center gap-1.5 text-primary-400 hover:text-white transition font-mono font-semibold">
                    <i data-lucide="phone-call" class="w-3.5 h-3.5"></i>
                    06 35 85 45 45
                </a>
                <a href="{{ route('whatsapp') }}" target="_blank" class="flex items-center gap-1.5 text-emerald-400 hover:text-white transition">
                    <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                    WhatsApp Commercial
                </a>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="sticky top-0 bg-white/90 backdrop-blur-md shadow-sm border-b border-slate-100 z-40 transition-all duration-300" id="main-header">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex justify-between items-center relative">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <div class="w-10 h-10 rounded-lg bg-gradient-to-tr from-primary-600 to-indigo-600 flex items-center justify-center text-white shadow-md shadow-primary-500/20 group-hover:scale-105 transition-transform duration-300">
                    <i data-lucide="cpu" class="w-5.5 h-5.5"></i>
                </div>
                <div class="flex flex-col">
                    <span class="text-xl font-black tracking-tight text-darknavy font-mono">HA <span class="text-primary-600">GROUP</span></span>
                    <span class="text-[9px] font-semibold text-slate-400 tracking-wider -mt-1">DISTRIBUTEUR IT B2B</span>
                </div>
            </a>

            <!-- Desktop Menu Options -->
            <div class="hidden lg:flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-sm font-semibold {{ request()->routeIs('home') ? 'text-primary-600' : 'text-slate-600 hover:text-primary-600' }} transition">Accueil</a>
                
                <!-- Mega Menu Trigger -->
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button class="flex items-center gap-1 text-sm font-semibold text-slate-600 hover:text-primary-600 transition focus:outline-none">
                        Produits
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    
                    <!-- Mega Menu Panel -->
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-2"
                         class="absolute left-1/2 -translate-x-1/2 mt-0 w-[600px] bg-white rounded-2xl shadow-xl border border-slate-100 p-6 grid grid-cols-2 gap-8 z-50"
                         x-cloak>
                        <div>
                            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Univers Produits</h3>
                            <div class="space-y-3">
                                <a href="/categories/impression" class="flex items-center gap-3 p-2 rounded-lg hover:bg-slate-50 transition group">
                                    <div class="w-8 h-8 rounded bg-primary-50 text-primary-600 flex items-center justify-center group-hover:bg-primary-600 group-hover:text-white transition">
                                        <i data-lucide="printer" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-slate-800">Impression</div>
                                        <div class="text-xs text-slate-500">HP LaserJet, Canon, Epson...</div>
                                    </div>
                                </a>
                                <a href="/categories/ordinateurs" class="flex items-center gap-3 p-2 rounded-lg hover:bg-slate-50 transition group">
                                    <div class="w-8 h-8 rounded bg-primary-50 text-primary-600 flex items-center justify-center group-hover:bg-primary-600 group-hover:text-white transition">
                                        <i data-lucide="laptop" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-slate-800">Ordinateurs</div>
                                        <div class="text-xs text-slate-500">ThinkPad, Latitude, ROG Strix...</div>
                                    </div>
                                </a>
                                <a href="/categories/composants" class="flex items-center gap-3 p-2 rounded-lg hover:bg-slate-50 transition group">
                                    <div class="w-8 h-8 rounded bg-primary-50 text-primary-600 flex items-center justify-center group-hover:bg-primary-600 group-hover:text-white transition">
                                        <i data-lucide="cpu" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-slate-800">Composants</div>
                                        <div class="text-xs text-slate-500">Cartes mères, disques SSD...</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Autres Univers</h3>
                            <div class="space-y-3">
                                <a href="/categories/accessoires" class="flex items-center gap-3 p-2 rounded-lg hover:bg-slate-50 transition group">
                                    <div class="w-8 h-8 rounded bg-primary-50 text-primary-600 flex items-center justify-center group-hover:bg-primary-600 group-hover:text-white transition">
                                        <i data-lucide="keyboard" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-slate-800">Accessoires</div>
                                        <div class="text-xs text-slate-500">Logitech MX, Microsoft...</div>
                                    </div>
                                </a>
                                <a href="/categories/reseau-securite" class="flex items-center gap-3 p-2 rounded-lg hover:bg-slate-50 transition group">
                                    <div class="w-8 h-8 rounded bg-primary-50 text-primary-600 flex items-center justify-center group-hover:bg-primary-600 group-hover:text-white transition">
                                        <i data-lucide="shield" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-slate-800">Réseau & Sécurité</div>
                                        <div class="text-xs text-slate-500">Cisco, TP-Link Switches...</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('news.index') }}" class="text-sm font-semibold {{ request()->routeIs('news.*') ? 'text-primary-600' : 'text-slate-600 hover:text-primary-600' }} transition">Actualités</a>
                <a href="{{ route('partner.index') }}" class="text-sm font-semibold {{ request()->routeIs('partner.index') ? 'text-primary-600' : 'text-slate-600 hover:text-primary-600' }} transition">Devenir Partenaire</a>
                <a href="{{ route('contact.index') }}" class="text-sm font-semibold {{ request()->routeIs('contact.index') ? 'text-primary-600' : 'text-slate-600 hover:text-primary-600' }} transition">Contact</a>
            </div>

            <!-- Header Action Buttons -->
            <div class="flex items-center gap-4">
                <!-- Cart Button -->
                <button @click="isDrawerOpen = true" class="relative p-2.5 rounded-full hover:bg-slate-100 text-slate-700 transition focus:outline-none">
                    <i data-lucide="file-text" class="w-6 h-6"></i>
                    <!-- Badge -->
                    <template x-if="cartItems.length > 0">
                        <span class="absolute top-0 right-0 w-5 h-5 rounded-full bg-primary-600 text-white text-[10px] font-bold flex items-center justify-center animate-bounce" x-text="cartItems.reduce((acc, item) => acc + item.quantity, 0)"></span>
                    </template>
                </button>

                <!-- Devis CTA -->
                <a href="{{ route('quote.index') }}" class="hidden md:flex items-center gap-2 bg-gradient-to-r from-primary-600 to-blue-600 text-white font-semibold text-sm px-5 py-2.5 rounded-full hover:shadow-lg hover:shadow-primary-500/20 transition-all duration-300">
                    <span>Demander un Devis</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>

                <!-- Mobile Menu Button -->
                <button @click="isMobileMenuOpen = !isMobileMenuOpen" class="lg:hidden p-2 rounded-lg text-slate-700 hover:bg-slate-100 transition focus:outline-none">
                    <i data-lucide="menu" class="w-6 h-6" x-show="!isMobileMenuOpen"></i>
                    <i data-lucide="x" class="w-6 h-6" x-show="isMobileMenuOpen" x-cloak></i>
                </button>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div x-show="isMobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-4"
                 class="absolute top-full left-0 right-0 bg-white border-b border-slate-100 shadow-xl p-6 flex flex-col gap-4 lg:hidden z-50"
                 x-cloak>
                <a href="{{ route('home') }}" class="text-base font-bold text-slate-800 py-2 border-b border-slate-50">Accueil</a>
                <div class="py-2 border-b border-slate-50 flex flex-col gap-2">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Univers Produits</span>
                    <div class="grid grid-cols-2 gap-2 mt-2">
                        <a href="/categories/impression" class="text-sm font-semibold text-slate-700 hover:text-primary-600">Impression</a>
                        <a href="/categories/ordinateurs" class="text-sm font-semibold text-slate-700 hover:text-primary-600">Ordinateurs</a>
                        <a href="/categories/composants" class="text-sm font-semibold text-slate-700 hover:text-primary-600">Composants</a>
                        <a href="/categories/accessoires" class="text-sm font-semibold text-slate-700 hover:text-primary-600">Accessoires</a>
                        <a href="/categories/reseau-securite" class="text-sm font-semibold text-slate-700 hover:text-primary-600">Réseau & Sécurité</a>
                    </div>
                </div>
                <a href="{{ route('news.index') }}" class="text-base font-bold text-slate-800 py-2 border-b border-slate-50">Actualités</a>
                <a href="{{ route('partner.index') }}" class="text-base font-bold text-slate-800 py-2 border-b border-slate-50">Devenir Partenaire</a>
                <a href="{{ route('contact.index') }}" class="text-base font-bold text-slate-800 py-2 border-b border-slate-50">Contact</a>
                <a href="{{ route('quote.index') }}" class="flex items-center justify-center gap-2 bg-primary-600 text-white font-bold py-3 rounded-xl mt-2">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                    Mon Devis
                </a>
            </div>
        </nav>
    </header>

    <!-- Main Content Area -->
    <main>
        {{ $slot }}
    </main>

    <!-- Interactive Quick Quote Slide-Over Drawer -->
    <div x-show="isDrawerOpen" class="fixed inset-0 overflow-hidden z-50" x-cloak>
        <div class="absolute inset-0 overflow-hidden">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" 
                 x-show="isDrawerOpen"
                 x-transition:enter="ease-in-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in-out duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="isDrawerOpen = false"></div>

            <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                <!-- Panel -->
                <div class="pointer-events-auto w-screen max-w-md transform transition ease-in-out duration-500 sm:duration-700"
                     x-show="isDrawerOpen"
                     x-transition:enter="transform transition ease-in-out duration-500"
                     x-transition:enter-start="translate-x-full"
                     x-transition:enter-end="translate-x-0"
                     x-transition:leave="transform transition ease-in-out duration-500"
                     x-transition:leave-start="translate-x-0"
                     x-transition:leave-end="translate-x-full">
                    
                    <div class="flex h-full flex-col bg-white shadow-2xl border-l border-slate-100">
                        <div class="flex-1 overflow-y-auto py-6 px-4 sm:px-6" data-lenis-prevent>
                            <div class="flex items-start justify-between pb-6 border-b border-slate-100">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="file-text" class="w-6 h-6 text-primary-600"></i>
                                    <h2 class="text-lg font-bold text-darknavy font-mono">Demande de Devis</h2>
                                </div>
                                <button type="button" @click="isDrawerOpen = false" class="rounded-full p-1.5 hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition">
                                    <i data-lucide="x" class="w-5 h-5"></i>
                                </button>
                            </div>

                            <!-- Cart Items List -->
                            <div class="mt-8">
                                <div class="flow-root">
                                    <!-- Empty State -->
                                    <template x-if="cartItems.length === 0">
                                        <div class="text-center py-16 flex flex-col items-center justify-center">
                                            <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 mb-4 border border-slate-100">
                                                <i data-lucide="file-question" class="w-8 h-8"></i>
                                            </div>
                                            <h3 class="text-sm font-bold text-slate-700">Aucun produit dans votre devis</h3>
                                            <p class="text-xs text-slate-500 mt-1 max-w-[240px]">Explorez notre catalogue et ajoutez des articles à votre demande.</p>
                                            <button @click="isDrawerOpen = false" class="mt-6 text-sm font-semibold bg-primary-50 text-primary-600 px-4 py-2 rounded-full hover:bg-primary-600 hover:text-white transition">Continuer mes recherches</button>
                                        </div>
                                    </template>

                                    <!-- Items -->
                                    <ul role="list" class="-my-6 divide-y divide-slate-100">
                                        <template x-for="item in cartItems" :key="item.id">
                                            <li class="flex py-6">
                                                <div class="h-20 w-20 flex-shrink-0 overflow-hidden rounded-xl border border-slate-100 bg-slate-50 flex items-center justify-center p-2">
                                                    <img :src="item.image" :alt="item.name" class="max-h-full max-w-full object-contain">
                                                </div>
                                                <div class="ml-4 flex flex-1 flex-col">
                                                    <div>
                                                        <div class="flex justify-between text-sm font-bold text-darknavy">
                                                            <h3 class="line-clamp-2" x-text="item.name"></h3>
                                                            <p class="ml-4 font-mono text-primary-600" x-text="formatPrice(item.price * item.quantity) + ' DH'"></p>
                                                        </div>
                                                        <p class="mt-1 text-xs text-slate-400" x-text="'Réf: ' + item.reference"></p>
                                                    </div>
                                                    <div class="flex flex-1 items-end justify-between text-xs">
                                                        <div class="flex items-center border border-slate-200 rounded-lg overflow-hidden">
                                                            <button @click="updateQuantity(item.id, item.quantity - 1)" class="px-2 py-1 hover:bg-slate-50 font-bold">-</button>
                                                            <span class="px-3 py-1 font-mono bg-slate-50 text-slate-800 font-bold border-x border-slate-200" x-text="item.quantity"></span>
                                                            <button @click="updateQuantity(item.id, item.quantity + 1)" class="px-2 py-1 hover:bg-slate-50 font-bold">+</button>
                                                        </div>
                                                        <button type="button" @click="removeFromQuote(item.id)" class="font-semibold text-rose-500 hover:text-rose-700 transition flex items-center gap-1">
                                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                            Retirer
                                                        </button>
                                                    </div>
                                                </div>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Actions (Forms + Checkout CTA) -->
                        <div class="border-t border-slate-100 py-6 px-4 sm:px-6 bg-slate-50" x-show="cartItems.length > 0" x-cloak>
                            <div class="flex justify-between text-sm font-bold text-slate-900 mb-6">
                                <span>Estimation Totale</span>
                                <span class="font-mono text-lg text-primary-600" x-text="formatPrice(cartItems.reduce((acc, item) => acc + (item.price * item.quantity), 0)) + ' DH'"></span>
                            </div>
                            <div class="space-y-4">
                                <a href="{{ route('quote.index') }}" class="flex items-center justify-center gap-2 w-full rounded-full bg-gradient-to-r from-primary-600 to-indigo-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-primary-500/20 hover:shadow-xl hover:shadow-primary-500/30 transition-all duration-300">
                                    <span>Valider la Demande de Devis</span>
                                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                                </a>
                                <button @click="isDrawerOpen = false" class="w-full text-center text-xs font-semibold text-slate-500 hover:text-slate-800 transition">Continuer mes achats</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification (Alpine.js) -->
    <div class="fixed bottom-5 right-5 z-50 pointer-events-none" x-data="toastNotificationStore" @toast.window="showToast($event.detail)" x-cloak>
        <template x-if="visible">
            <div class="pointer-events-auto flex items-center gap-3 bg-darknavy text-white text-sm font-semibold px-5 py-4 rounded-xl shadow-2xl border border-slate-800 max-w-sm transform transition-all duration-300 animate-slide-up">
                <div class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center flex-shrink-0">
                    <i data-lucide="check" class="w-4 h-4"></i>
                </div>
                <span class="flex-1" x-text="message"></span>
            </div>
        </template>
    </div>

    <!-- Premium Dark Navy Footer -->
    <footer class="bg-darknavy text-slate-300 border-t border-slate-800 pt-16 pb-12 relative overflow-hidden z-10">
        <!-- Footer geometric background details -->
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_right,rgba(37,99,235,0.1),transparent_50%)] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                <!-- Brand Universe Column -->
                <div class="flex flex-col gap-6">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <div class="w-9 h-9 rounded bg-primary-600 flex items-center justify-center text-white font-bold">
                            <i data-lucide="cpu" class="w-5 h-5"></i>
                        </div>
                        <span class="text-lg font-black tracking-tight text-white font-mono">HA <span class="text-primary-500">GROUP</span></span>
                    </a>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        HA GROUP est le grossiste de référence à Marrakech et partout au Maroc pour le matériel informatique professionnel, l'impression, les réseaux et la sécurité.
                    </p>
                    <div class="flex items-center gap-4 text-slate-400">
                        <a href="#" class="hover:text-primary-500 transition"><i data-lucide="facebook" class="w-5 h-5"></i></a>
                        <a href="#" class="hover:text-primary-500 transition"><i data-lucide="linkedin" class="w-5 h-5"></i></a>
                        <a href="#" class="hover:text-primary-500 transition"><i data-lucide="instagram" class="w-5 h-5"></i></a>
                    </div>
                </div>

                <!-- Fast Links Column -->
                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-6">Nos Univers</h3>
                    <ul class="space-y-3.5 text-sm">
                        <li><a href="/categories/impression" class="hover:text-white hover:translate-x-1 inline-block transition text-slate-400">Impression & Consommables</a></li>
                        <li><a href="/categories/ordinateurs" class="hover:text-white hover:translate-x-1 inline-block transition text-slate-400">Ordinateurs & Serveurs</a></li>
                        <li><a href="/categories/composants" class="hover:text-white hover:translate-x-1 inline-block transition text-slate-400">Composants & Stockage</a></li>
                        <li><a href="/categories/accessoires" class="hover:text-white hover:translate-x-1 inline-block transition text-slate-400">Accessoires de Bureau</a></li>
                        <li><a href="/categories/reseau-securite" class="hover:text-white hover:translate-x-1 inline-block transition text-slate-400">Réseaux & Sécurité</a></li>
                    </ul>
                </div>

                <!-- B2B Section Column -->
                <div>
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-6">Espace Partenaires</h3>
                    <ul class="space-y-3.5 text-sm">
                        <li><a href="{{ route('partner.index') }}" class="hover:text-white hover:translate-x-1 inline-block transition text-slate-400">Devenir Revendeur Agréé</a></li>
                        <li><a href="{{ route('news.index') }}" class="hover:text-white hover:translate-x-1 inline-block transition text-slate-400">Actualités IT & Événements</a></li>
                        <li><a href="{{ route('quote.index') }}" class="hover:text-white hover:translate-x-1 inline-block transition text-slate-400">Demander un Devis Grossiste</a></li>
                        <li><a href="{{ route('sitemap') }}" class="hover:text-white hover:translate-x-1 inline-block transition text-slate-400">Plan du Site (Sitemap)</a></li>
                        <li><a href="{{ route('contact.index') }}" class="hover:text-white hover:translate-x-1 inline-block transition text-slate-400">Support Technique & Commercial</a></li>
                    </ul>
                </div>

                <!-- Direct Support Contact Column -->
                <div class="flex flex-col gap-6">
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-2">Support Commercial</h3>
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded bg-slate-800 text-primary-400 flex items-center justify-center flex-shrink-0 mt-0.5 border border-slate-700">
                            <i data-lucide="phone" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500">GSM Hotline Maroc</div>
                            <a href="tel:+212635854545" class="text-base font-bold text-white font-mono hover:text-primary-400 transition">06 35 85 45 45</a>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded bg-slate-800 text-emerald-400 flex items-center justify-center flex-shrink-0 mt-0.5 border border-slate-700">
                            <i data-lucide="message-square" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500">WhatsApp 24/7</div>
                            <a href="{{ route('whatsapp') }}" target="_blank" class="text-base font-bold text-emerald-400 hover:text-white transition">+212 635 854545</a>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded bg-slate-800 text-amber-500 flex items-center justify-center flex-shrink-0 mt-0.5 border border-slate-700">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500">Siège Social & Showroom</div>
                            <div class="text-sm text-slate-300 font-medium">Quartier Industriel, Marrakech</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright bar & Trust pillars -->
            <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-6 text-sm text-slate-500">
                <div>
                    &copy; {{ date('Y') }} HA GROUP. Tous droits réservés. Distribution IT grossiste au Maroc.
                </div>
                <div class="flex items-center gap-6">
                    <span class="flex items-center gap-1.5"><i data-lucide="credit-card" class="w-4 h-4"></i> Virement / Chèque / Effet</span>
                    <span class="flex items-center gap-1.5"><i data-lucide="shield" class="w-4 h-4"></i> SSL Sécurisé</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Global JavaScript Configurations -->
    <script>
        // Initialize Lenis Smooth Scrolling
        const lenis = new Lenis({
            duration: 1.2,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            orientation: 'vertical',
            gestureOrientation: 'vertical',
            smoothWheel: true,
            wheelMultiplier: 1,
            smoothTouch: false,
            touchMultiplier: 2,
            infinite: false,
        });

        function raf(time) {
            lenis.raf(time);
            requestAnimationFrame(raf);
        }
        requestAnimationFrame(raf);

        // Header scroll effect
        const header = document.getElementById('main-header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('py-2', 'shadow-md', 'bg-white');
                header.classList.remove('py-4');
            } else {
                header.classList.remove('py-2', 'shadow-md');
                header.classList.add('py-4');
            }
        });

        // Initialize Lucide Icons
        lucide.createIcons();

        // Define Global Alpine.js Quote Cart Store
        document.addEventListener('alpine:init', () => {
            Alpine.data('quoteCartStore', () => ({
                cartItems: [],
                isDrawerOpen: false,
                isMobileMenuOpen: false,

                init() {
                    this.fetchCart();
                },

                fetchCart() {
                    fetch('/api/v1/quote/cart')
                        .then(res => res.json())
                        .then(data => {
                            this.cartItems = Object.values(data);
                            // Re-render Lucide icons dynamically if new elements are added
                            this.$nextTick(() => lucide.createIcons());
                        })
                        .catch(err => console.error("Error fetching cart:", err));
                },

                addToQuote(productId, quantity = 1) {
                    fetch('/api/v1/quote/add', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ product_id: productId, quantity: quantity })
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.fetchCart();
                        this.isDrawerOpen = true;
                        
                        // Fire a toast event
                        window.dispatchEvent(new CustomEvent('toast', {
                            detail: { message: "Produit ajouté à votre demande de devis !" }
                        }));
                    })
                    .catch(err => console.error("Error adding to quote:", err));
                },

                removeFromQuote(productId) {
                    fetch('/api/v1/quote/remove', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ product_id: productId })
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.fetchCart();
                        window.dispatchEvent(new CustomEvent('toast', {
                            detail: { message: "Produit retiré du devis." }
                        }));
                    })
                    .catch(err => console.error("Error removing from quote:", err));
                },

                updateQuantity(productId, quantity) {
                    if (quantity < 1) {
                        this.removeFromQuote(productId);
                        return;
                    }
                    
                    fetch('/api/v1/quote/add', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ product_id: productId, quantity: quantity, overwrite: true })
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.fetchCart();
                    })
                    .catch(err => console.error("Error updating quantity:", err));
                },

                formatPrice(price) {
                    return new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(price);
                }
            }));

            Alpine.data('toastNotificationStore', () => ({
                visible: false,
                message: '',
                timeout: null,

                showToast(detail) {
                    this.message = detail.message;
                    this.visible = true;
                    
                    if (this.timeout) clearTimeout(this.timeout);
                    
                    this.timeout = setTimeout(() => {
                        this.visible = false;
                        // Dynamically refresh Lucide icons
                        this.$nextTick(() => lucide.createIcons());
                    }, 4000);
                    
                    this.$nextTick(() => lucide.createIcons());
                }
            }));
        });
    </script>
</body>
</html>

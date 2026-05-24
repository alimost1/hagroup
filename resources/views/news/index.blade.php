<x-layout>
    <x-slot:title>Actualités IT & Événements | HA GROUP grossiste informatique</x-slot:title>
    <x-slot:description>Suivez toute l'actualité informatique au Maroc, les nouveaux arrivages de matériel B2B, les partenariats HP, Lenovo, Cisco et les conseils d'experts de HA GROUP.</x-slot:description>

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
                        <span>Actualités</span>
                    </li>
                </ol>
            </nav>

            <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                <span class="inline-block px-3 py-1 rounded bg-primary-100 text-xs font-bold text-primary-600 uppercase tracking-widest">Le Blog B2B</span>
                <h1 class="text-3xl sm:text-4xl font-black text-darknavy font-mono tracking-tight">Actualités IT & Événements</h1>
                <p class="text-sm text-slate-400 font-light leading-relaxed">
                    Découvrez nos derniers partenariats avec les marques leaders (HP, Lenovo, Cisco), nos guides d'achat de matériel d'entreprise et toute la vie de notre showroom de Marrakech.
                </p>
            </div>

            <!-- News Grid -->
            @if ($news->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                    @foreach ($news as $article)
                        <article class="bg-white border border-slate-100 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl hover:border-slate-200/50 transition-all duration-300 flex flex-col justify-between group">
                            <div>
                                <!-- Image placeholder with dynamic styling -->
                                <div class="h-52 w-full overflow-hidden relative">
                                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                                    <div class="absolute bottom-4 left-4 bg-primary-600 text-white font-mono text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider z-10 shadow-sm">
                                        IT Actu
                                    </div>
                                </div>

                                <div class="p-6 space-y-4">
                                    <div class="flex items-center gap-2 text-xs font-mono text-slate-400">
                                        <i data-lucide="calendar" class="w-3.5 h-3.5 text-primary-500"></i>
                                        <span>{{ $article->published_at?->format('d F Y') ?? now()->format('d/m/Y') }}</span>
                                    </div>
                                    <h2 class="text-base sm:text-lg font-bold text-darknavy hover:text-primary-600 transition font-mono leading-snug line-clamp-2">
                                        <a href="{{ route('news.show', $article->slug) }}">{{ $article->title }}</a>
                                    </h2>
                                    <p class="text-xs text-slate-500 leading-relaxed line-clamp-3 font-light">
                                        {{ $article->excerpt }}
                                    </p>
                                </div>
                            </div>

                            <div class="p-6 pt-0 flex justify-between items-center border-t border-slate-50 mt-4">
                                <a href="{{ route('news.show', $article->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-primary-600 hover:text-darknavy transition uppercase tracking-wider">
                                    <span>Lire la suite</span>
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="pt-10 border-t border-slate-200">
                    {{ $news->links() }}
                </div>
            @else
                <!-- Empty Blog State -->
                <div class="bg-white border border-slate-100 rounded-3xl p-16 text-center shadow-sm flex flex-col items-center justify-center max-w-xl mx-auto">
                    <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 mb-4 border border-slate-100 animate-pulse">
                        <i data-lucide="newspaper" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-sm font-bold text-darknavy font-mono">Aucun article de blog publié</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-[280px] leading-relaxed">Nos rédacteurs travaillent sur les derniers guides et actualités. Repassez bientôt !</p>
                    <a href="{{ route('home') }}" class="mt-6 text-xs font-bold bg-primary-600 text-white px-5 py-2.5 rounded-full hover:bg-primary-700 transition">Retour à l'accueil</a>
                </div>
            @endif
        </div>
    </div>
</x-layout>

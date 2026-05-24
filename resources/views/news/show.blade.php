<x-layout>
    <x-slot:title>{{ $article->title }} | HA GROUP Maroc</x-slot:title>
    <x-slot:description>{{ Str::limit(strip_tags($article->excerpt), 160) }}</x-slot:description>

    <article class="py-12 bg-slate-50 min-h-screen">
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
                    <li class="flex items-center gap-1.5">
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                        <a href="{{ route('news.index') }}" class="hover:text-primary-600 transition">
                            Actualités
                        </a>
                    </li>
                    <li class="flex items-center gap-1.5 text-slate-600" aria-current="page">
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                        <span class="line-clamp-1">{{ $article->title }}</span>
                    </li>
                </ol>
            </nav>

            <!-- Grid Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <!-- Left Column: Article content -->
                <main class="lg:col-span-8 bg-white border border-slate-100 rounded-3xl p-8 sm:p-12 shadow-sm space-y-8">
                    <header class="space-y-4">
                        <div class="flex items-center gap-2 text-xs font-mono text-slate-400">
                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-primary-500"></i>
                            <span>{{ $article->published_at?->format('d F Y') ?? now()->format('d/m/Y') }}</span>
                        </div>
                        <h1 class="text-2xl sm:text-3.5xl font-black text-darknavy font-mono leading-tight">{{ $article->title }}</h1>
                        <p class="text-sm sm:text-base text-slate-500 leading-relaxed font-semibold border-l-4 border-primary-500 pl-4 bg-slate-50/50 py-3 rounded-r-xl">
                            {{ $article->excerpt }}
                        </p>
                    </header>

                    <!-- Article Body -->
                    <div class="text-slate-600 leading-relaxed space-y-6 text-sm sm:text-base font-light">
                        {!! nl2br(e($article->content)) !!}
                    </div>
                </main>

                <!-- Right Column: Sidebar (Related + Call to actions) -->
                <aside class="lg:col-span-4 space-y-8 sticky top-28">
                    <!-- Related Articles -->
                    @if ($related->count() > 0)
                        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm space-y-6">
                            <h2 class="text-sm font-bold text-darknavy font-mono uppercase border-b border-slate-100 pb-3 flex items-center gap-1.5">
                                <i data-lucide="newspaper" class="w-4 h-4 text-primary-600"></i>
                                Derniers Articles
                            </h2>
                            <div class="space-y-4">
                                @foreach ($related as $art)
                                    <div class="group flex gap-3 items-start border-b border-slate-100 last:border-b-0 pb-4 last:pb-0">
                                        <div class="w-16 h-16 rounded-xl overflow-hidden flex-shrink-0">
                                            <img src="{{ $art->image_url }}" alt="{{ $art->title }}" class="w-full h-full object-cover">
                                        </div>
                                        <div class="space-y-1">
                                            <time class="text-[10px] font-mono text-slate-400" datetime="{{ $art->published_at }}">{{ $art->published_at?->format('d/m/Y') }}</time>
                                            <h3 class="text-xs font-bold text-darknavy hover:text-primary-600 transition font-mono line-clamp-2">
                                                <a href="{{ route('news.show', $art->slug) }}">{{ $art->title }}</a>
                                            </h3>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- B2B Devenir Partenaire CTA -->
                    <div class="bg-gradient-to-tr from-darknavy to-slate-900 border border-slate-800 rounded-3xl p-8 shadow-xl text-white relative overflow-hidden group">
                        <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-primary-600/10 rounded-full filter blur-xl group-hover:bg-primary-600/20 transition-all duration-300"></div>
                        <div class="space-y-4 relative z-10">
                            <span class="inline-block px-3 py-1 rounded bg-primary-600/30 text-[10px] font-bold text-primary-400 uppercase tracking-widest">B2B Partenaire</span>
                            <h3 class="text-lg font-bold font-mono tracking-tight">Devenez Revendeur IT</h3>
                            <p class="text-xs text-slate-400 leading-relaxed">
                                Intégrateurs et revendeurs informatiques, bénéficiez de remises exclusives et d'un support dédié permanent.
                            </p>
                            <a href="{{ route('partner.index') }}" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs px-5 py-2.5 rounded-full transition shadow-md shadow-primary-500/10">
                                <span>Rejoindre le Réseau</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </article>
</x-layout>

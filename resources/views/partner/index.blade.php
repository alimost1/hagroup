<x-layout>
    <x-slot:title>Devenir Partenaire Revendeur B2B | HA GROUP grossiste informatique</x-slot:title>
    <x-slot:description>Rejoignez le réseau de revendeurs informatiques agréés HA GROUP au Maroc. Bénéficiez de remises grossistes exceptionnelles, d'un support dédié et de livraisons rapides.</x-slot:description>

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
                        <span>Devenir Partenaire</span>
                    </li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left Column: Marketing Info -->
                <div class="lg:col-span-6 space-y-8">
                    <div class="space-y-4">
                        <span class="inline-block px-3 py-1 rounded bg-primary-100 text-xs font-bold text-primary-600 uppercase tracking-widest">Espace Distributeur</span>
                        <h1 class="text-3xl sm:text-4.5xl font-black text-darknavy font-mono leading-tight">Associez votre entreprise à HA GROUP</h1>
                        <p class="text-slate-500 text-sm leading-relaxed font-light">
                            HA GROUP accompagne les professionnels de l'IT (intégrateurs, revendeurs informatiques, techniciens et installateurs de réseaux) partout au Maroc. Bénéficiez d'une logistique rodée au départ de notre entrepôt de Marrakech, de prix de gros négociés directement auprès des constructeurs, et de services d'accompagnement prioritaires.
                        </p>
                    </div>

                    <!-- Benefits list -->
                    <div class="space-y-5">
                        <div class="flex gap-4">
                            <div class="w-10 h-10 rounded-xl bg-primary-50 border border-primary-100 text-primary-600 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="tags" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-darknavy font-mono">Tarifs Revendeurs Préférentiels</h3>
                                <p class="text-xs text-slate-400 mt-1">Cotations HT exclusives et remises quantitatives exceptionnelles adaptées à vos volumes d'achats.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-10 h-10 rounded-xl bg-primary-50 border border-primary-100 text-primary-600 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="truck" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-darknavy font-mono">Stock permanent & Logistique</h3>
                                <p class="text-xs text-slate-400 mt-1">Grand choix de références HP, Lenovo, Cisco stockés en permanence. Livraison rapide et sécurisée sous 24/48h partout au Maroc.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-10 h-10 rounded-xl bg-primary-50 border border-primary-100 text-primary-600 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="phone-call" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-darknavy font-mono">Hotline Commerciale Prioritaire</h3>
                                <p class="text-xs text-slate-400 mt-1">Un conseiller commercial dédié basé à Marrakech pour valider instantanément vos demandes de cotation en ligne.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Registration Form -->
                <div class="lg:col-span-6" x-data="partnerPageFormStore">
                    <div class="bg-white border border-slate-100 rounded-3xl p-8 sm:p-10 shadow-sm relative">
                        <!-- Loading Cover -->
                        <div x-show="loading" class="absolute inset-0 bg-white/95 backdrop-blur-sm rounded-3xl flex items-center justify-center z-20" x-cloak>
                            <div class="flex flex-col items-center gap-3">
                                <span class="w-8 h-8 rounded-full border-4 border-slate-200 border-t-primary-500 animate-spin"></span>
                                <span class="text-xs font-mono text-slate-400">Transmission de votre dossier B2B...</span>
                            </div>
                        </div>

                        <!-- Success state -->
                        <template x-if="success">
                            <div class="text-center py-10 space-y-6">
                                <div class="w-16 h-16 bg-emerald-50 text-emerald-600 border border-emerald-100 rounded-full flex items-center justify-center mx-auto shadow-md">
                                    <i data-lucide="check-circle" class="w-8 h-8"></i>
                                </div>
                                <div class="space-y-2">
                                    <h3 class="text-lg font-bold font-mono text-darknavy">Dossier reçu !</h3>
                                    <p class="text-xs text-slate-400 max-w-[320px] mx-auto">Notre service d'agrément partenaires étudie vos informations. Vous recevrez une proposition d'ouverture de compte sous 24 heures.</p>
                                </div>
                                <button @click="success = false" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-6 py-3 rounded-full transition">Soumettre un autre dossier</button>
                            </div>
                        </template>

                        <!-- Form Content -->
                        <form @submit.prevent="submitForm" x-show="!success" class="space-y-5" x-cloak>
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Raison Sociale *</label>
                                    <input type="text" x-model="form.company" required placeholder="SARL, Auto-entrepreneur..." class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-800 font-semibold">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Nom du Représentant *</label>
                                    <input type="text" x-model="form.contact_name" required placeholder="Votre nom complet" class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-800 font-semibold">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Email Professionnel *</label>
                                    <input type="email" x-model="form.email" required placeholder="contact@votreentreprise.ma" class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-800 font-semibold">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Téléphone *</label>
                                    <input type="tel" x-model="form.phone" required placeholder="06XXXXXXXX" class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-800 font-semibold font-mono">
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Secteur Principal *</label>
                                <select x-model="form.sector" required class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-500 font-medium">
                                    <option value="retail">Revendeur de Matériel Informatique</option>
                                    <option value="integrator">Intégrateur & Installateur Réseau</option>
                                    <option value="corporate">Prestataire Services IT & Infogérance</option>
                                    <option value="other">Autre Entreprise IT</option>
                                </select>
                            </div>

                            <div class="space-y-1.5">
                                <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Message, ICE ou références professionnelles</label>
                                <textarea x-model="form.message" rows="3" placeholder="Indiquez votre numéro ICE, votre adresse commerciale ou des détails..." class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-800 font-light"></textarea>
                            </div>

                            <button type="submit" class="w-full bg-gradient-to-r from-primary-600 to-indigo-600 hover:from-primary-500 hover:to-indigo-500 hover:shadow-lg hover:shadow-primary-500/20 text-white font-bold py-3.5 rounded-xl transition flex items-center justify-center gap-2">
                                <span>Déposer ma candidature</span>
                                <i data-lucide="send" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine Partner Form script -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('partnerPageFormStore', () => ({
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
                        this.form = { company: '', contact_name: '', email: '', phone: '', sector: 'retail', message: '' };
                        this.$nextTick(() => lucide.createIcons());
                    })
                    .catch(err => {
                        this.loading = false;
                        console.error(err);
                        alert("Une erreur s'est produite lors de l'envoi.");
                    });
                }
            }));
        });
    </script>
</x-layout>

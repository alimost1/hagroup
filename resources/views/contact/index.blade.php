<x-layout>
    <x-slot:title>Contactez Notre Équipe Commerciale | HA GROUP grossiste IT</x-slot:title>
    <x-slot:description>Contactez HA GROUP, grossiste et distributeur de matériel informatique à Marrakech. GSM 06 35 85 45 45 ou par WhatsApp. Formulaire de message instantané.</x-slot:description>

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
                        <span>Contact</span>
                    </li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start" x-data="contactPageFormStore">
                <!-- Left Column: Contact details -->
                <div class="lg:col-span-5 space-y-8">
                    <div class="space-y-4">
                        <span class="inline-block px-3 py-1 rounded bg-primary-100 text-xs font-bold text-primary-600 uppercase tracking-widest">Support & Devis</span>
                        <h1 class="text-3xl sm:text-4.5xl font-black text-darknavy font-mono leading-tight">Parlons de vos besoins matériels</h1>
                        <p class="text-slate-500 text-sm leading-relaxed font-light">
                            Vous souhaitez passer une commande spécifique, obtenir une cotation sur-mesure pour un appel d'offre ou visiter notre showroom de Marrakech ? Remplissez ce formulaire ou contactez-nous directement via nos canaux privilégiés.
                        </p>
                    </div>

                    <!-- Direct Contact Channels -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-4 bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                            <div class="w-10 h-10 rounded bg-primary-50 text-primary-600 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="phone" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Ligne GSM Commerciale</div>
                                <a href="tel:+212635854545" class="text-base font-bold text-darknavy hover:text-primary-600 transition font-mono">06 35 85 45 45</a>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                            <div class="w-10 h-10 rounded bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="message-square" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">WhatsApp Commercial</div>
                                <a href="{{ route('whatsapp') }}" target="_blank" class="text-base font-bold text-emerald-600 hover:text-emerald-700 transition font-mono">+212 635 854545</a>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                            <div class="w-10 h-10 rounded bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="mail" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Email Direction</div>
                                <a href="mailto:contact@hagroup.ma" class="text-base font-bold text-indigo-600 hover:text-indigo-700 transition font-mono">contact@hagroup.ma</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Interactive Form -->
                <div class="lg:col-span-7">
                    <div class="bg-white border border-slate-100 rounded-3xl p-8 sm:p-10 shadow-sm relative">
                        <!-- Loading Cover -->
                        <div x-show="loading" class="absolute inset-0 bg-white/95 backdrop-blur-sm rounded-3xl flex items-center justify-center z-20" x-cloak>
                            <div class="flex flex-col items-center gap-3">
                                <span class="w-8 h-8 rounded-full border-4 border-slate-200 border-t-primary-500 animate-spin"></span>
                                <span class="text-xs font-mono text-slate-400">Transmission de votre message...</span>
                            </div>
                        </div>

                        <!-- Success state -->
                        <template x-if="success">
                            <div class="text-center py-10 space-y-6">
                                <div class="w-16 h-16 bg-emerald-50 text-emerald-600 border border-emerald-100 rounded-full flex items-center justify-center mx-auto shadow-md">
                                    <i data-lucide="check-circle" class="w-8 h-8"></i>
                                </div>
                                <div class="space-y-2">
                                    <h3 class="text-lg font-bold font-mono text-darknavy">Message envoyé !</h3>
                                    <p class="text-xs text-slate-400 max-w-[320px] mx-auto">Merci pour votre message. Un commercial HA GROUP étudie vos besoins et vous recontactera très rapidement.</p>
                                </div>
                                <button @click="success = false" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-6 py-3 rounded-full transition">Envoyer un autre message</button>
                            </div>
                        </template>

                        <!-- Form Content -->
                        <form @submit.prevent="submitForm" x-show="!success" class="space-y-5" x-cloak>
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Votre nom complet *</label>
                                    <input type="text" x-model="form.name" required placeholder="Ex: Karim Bensalah" class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-800 font-semibold">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Email professionnel *</label>
                                    <input type="email" x-model="form.email" required placeholder="contact@votreentreprise.ma" class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-800 font-semibold">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Nom de votre entreprise</label>
                                    <input type="text" x-model="form.company" placeholder="Raison sociale ou SARL" class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-800 font-semibold">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Numéro de téléphone *</label>
                                    <input type="tel" x-model="form.phone" required placeholder="06XXXXXXXX" class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-800 font-semibold font-mono">
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Sujet de votre demande *</label>
                                <input type="text" x-model="form.subject" required placeholder="Ex: Devis pour 15 imprimantes HP, Projet câblage Marrakech..." class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-800 font-semibold">
                            </div>

                            <div class="space-y-1.5">
                                <label class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Votre Message *</label>
                                <textarea x-model="form.message" rows="5" required placeholder="Détaillez vos besoins informatiques ou logistiques..." class="w-full bg-slate-50 border border-slate-150 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition text-slate-800 font-light"></textarea>
                            </div>

                            <button type="submit" class="w-full bg-gradient-to-r from-primary-600 to-indigo-600 hover:from-primary-500 hover:to-indigo-500 hover:shadow-lg hover:shadow-primary-500/20 text-white font-bold py-3.5 rounded-xl transition flex items-center justify-center gap-2">
                                <span>Envoyer le Message</span>
                                <i data-lucide="send" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine Contact Form script -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('contactPageFormStore', () => ({
                loading: false,
                success: false,
                form: {
                    name: '',
                    email: '',
                    company: '',
                    phone: '',
                    subject: '',
                    message: ''
                },

                init() {
                    // Populate subject parameter if SKU query is passed
                    const urlParams = new URLSearchParams(window.location.search);
                    const productSku = urlParams.get('product');
                    if (productSku) {
                        this.form.subject = "Demande d'information pour la référence " + productSku;
                    }
                },

                submitForm() {
                    this.loading = true;
                    fetch('{{ route("contact.store") }}', {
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
                        this.form = { name: '', email: '', company: '', phone: '', subject: '', message: '' };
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

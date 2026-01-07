@extends('layouts.frontend')

@section('title', 'Accueil')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-blue-50 via-white to-indigo-50 border-b border-gray-200 overflow-hidden">
    <div class="absolute inset-0 bg-grid-pattern opacity-5"></div>
    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-24 lg:py-32 relative">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <div class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-100 to-indigo-100 text-blue-900 text-xs font-semibold rounded-full mb-6 tracking-wide border border-blue-200">
                    <span class="w-2 h-2 bg-blue-600 rounded-full mr-2 animate-pulse"></span>
                    SOLUTIONS DIGITALES PROFESSIONNELLES
                </div>
                <h1 class="text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6 tracking-tight heading-font">
                    Développement d'applications
                    <span class="gradient-text">sur mesure</span>
                </h1>
                <p class="text-lg text-gray-700 leading-relaxed mb-10 max-w-xl">
                    Nous créons des solutions digitales performantes pour transformer votre entreprise. Applications, logiciels, CRM, ERP - tout ce dont vous avez besoin.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('contact') }}" class="group inline-flex items-center justify-center px-8 py-4 accent-gradient text-white font-semibold rounded-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 text-sm">
                        Demander un devis
                        <i class="fas fa-arrow-right ml-2 text-xs group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="{{ route('services') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white border-2 border-blue-200 text-gray-700 font-semibold rounded-lg hover:border-blue-300 hover:bg-blue-50 transition-all duration-300 text-sm">
                        Nos services
                    </a>
                </div>
            </div>
            <div class="relative">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-100 to-indigo-100 rounded-2xl transform rotate-3 opacity-50"></div>
                <div class="relative premium-card rounded-xl p-8">
                    <div class="space-y-5">
                        <div class="flex items-center space-x-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                                <i class="fas fa-code text-white"></i>
                            </div>
                            <div>
                                <div class="font-bold text-gray-900 text-sm">Développement Web</div>
                                <div class="text-xs text-gray-500 mt-0.5">Applications modernes</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                                <i class="fas fa-mobile-alt text-white"></i>
                            </div>
                            <div>
                                <div class="font-bold text-gray-900 text-sm">Applications Mobiles</div>
                                <div class="text-xs text-gray-500 mt-0.5">iOS & Android</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                                <i class="fas fa-chart-line text-white"></i>
                            </div>
                            <div>
                                <div class="font-bold text-gray-900 text-sm">ERP & CRM</div>
                                <div class="text-xs text-gray-500 mt-0.5">Solutions intégrées</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="bg-white py-16 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="text-4xl font-bold gradient-text mb-2">500+</div>
                <div class="text-sm text-gray-600 font-medium">Projets réalisés</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold gradient-text mb-2">200+</div>
                <div class="text-sm text-gray-600 font-medium">Clients satisfaits</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold gradient-text mb-2">50+</div>
                <div class="text-sm text-gray-600 font-medium">Experts techniques</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold gradient-text mb-2">10+</div>
                <div class="text-sm text-gray-600 font-medium">Années d'expérience</div>
            </div>
        </div>
    </div>
</section>

<!-- Services Preview -->
<section class="bg-white py-24 lg:py-32">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        @if($page && $page->content)
            <div class="prose prose-lg max-w-none mb-16">
                {!! nl2br(e($page->content)) !!}
            </div>
        @else
            <div class="mb-16">
                <p class="text-gray-700 leading-relaxed mb-12 max-w-3xl text-lg">
                    Bienvenue sur le site de Smart Digital Groupe. Nous sommes spécialisés dans le développement d'applications, logiciels, CRM, ERP et tout type de développement sur mesure.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-20">
                <div class="premium-card p-8 rounded-xl">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mb-6 shadow-lg">
                        <i class="fas fa-mobile-alt text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Développement d'Applications</h3>
                    <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                        Applications web et mobiles sur mesure, performantes et évolutives.
                    </p>
                    <ul class="space-y-2 text-xs text-gray-600">
                        <li class="flex items-center"><i class="fas fa-check text-blue-600 mr-2 text-xs"></i>Applications web responsive</li>
                        <li class="flex items-center"><i class="fas fa-check text-blue-600 mr-2 text-xs"></i>Applications mobiles</li>
                        <li class="flex items-center"><i class="fas fa-check text-blue-600 mr-2 text-xs"></i>Solutions cross-platform</li>
                    </ul>
                </div>

                <div class="premium-card p-8 rounded-xl">
                    <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center mb-6 shadow-lg">
                        <i class="fas fa-cogs text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Logiciels & CRM</h3>
                    <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                        Logiciels métier et systèmes de gestion de la relation client.
                    </p>
                    <ul class="space-y-2 text-xs text-gray-600">
                        <li class="flex items-center"><i class="fas fa-check text-emerald-600 mr-2 text-xs"></i>Logiciels de gestion</li>
                        <li class="flex items-center"><i class="fas fa-check text-emerald-600 mr-2 text-xs"></i>Systèmes CRM</li>
                        <li class="flex items-center"><i class="fas fa-check text-emerald-600 mr-2 text-xs"></i>Automatisation</li>
                    </ul>
                </div>

                <div class="premium-card p-8 rounded-xl">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center mb-6 shadow-lg">
                        <i class="fas fa-chart-line text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">ERP & Solutions</h3>
                    <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                        Systèmes ERP et solutions intégrées pour optimiser vos processus.
                    </p>
                    <ul class="space-y-2 text-xs text-gray-600">
                        <li class="flex items-center"><i class="fas fa-check text-purple-600 mr-2 text-xs"></i>Gestion complète</li>
                        <li class="flex items-center"><i class="fas fa-check text-purple-600 mr-2 text-xs"></i>Optimisation</li>
                        <li class="flex items-center"><i class="fas fa-check text-purple-600 mr-2 text-xs"></i>Intégration</li>
                    </ul>
                </div>
            </div>
        @endif

        <!-- Technologies Section -->
        <div class="mb-20">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4 heading-font">Technologies & Expertise</h2>
                <p class="text-base text-gray-600">Les technologies que nous maîtrisons pour vos projets</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
                <div class="premium-card p-6 rounded-xl text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <i class="fab fa-laravel text-blue-600 text-2xl"></i>
                    </div>
                    <div class="text-xs font-semibold text-gray-700">Laravel</div>
                </div>
                <div class="premium-card p-6 rounded-xl text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <i class="fab fa-react text-blue-600 text-2xl"></i>
                    </div>
                    <div class="text-xs font-semibold text-gray-700">React</div>
                </div>
                <div class="premium-card p-6 rounded-xl text-center">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <i class="fab fa-node-js text-green-600 text-2xl"></i>
                    </div>
                    <div class="text-xs font-semibold text-gray-700">Node.js</div>
                </div>
                <div class="premium-card p-6 rounded-xl text-center">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <i class="fab fa-vuejs text-purple-600 text-2xl"></i>
                    </div>
                    <div class="text-xs font-semibold text-gray-700">Vue.js</div>
                </div>
                <div class="premium-card p-6 rounded-xl text-center">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <i class="fab fa-python text-orange-600 text-2xl"></i>
                    </div>
                    <div class="text-xs font-semibold text-gray-700">Python</div>
                </div>
                <div class="premium-card p-6 rounded-xl text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <i class="fab fa-aws text-blue-600 text-2xl"></i>
                    </div>
                    <div class="text-xs font-semibold text-gray-700">AWS</div>
                </div>
            </div>
        </div>

        <!-- Process Section -->
        <div class="mb-20">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4 heading-font">Notre Processus de Développement</h2>
                <p class="text-base text-gray-600">Une méthodologie éprouvée pour garantir le succès de vos projets</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <span class="text-white font-bold text-xl">1</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Analyse & Conception</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Analyse approfondie de vos besoins, conception de l'architecture et planification détaillée du projet.</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <span class="text-white font-bold text-xl">2</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Développement</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Développement agile avec itérations régulières, tests continus et validation à chaque étape.</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <span class="text-white font-bold text-xl">3</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Tests & Qualité</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Tests exhaustifs, assurance qualité, optimisation des performances et sécurité renforcée.</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-amber-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <span class="text-white font-bold text-xl">4</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Déploiement & Support</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Déploiement sécurisé, formation des équipes, documentation complète et support continu.</p>
                </div>
            </div>
        </div>

        <!-- Why Choose Us -->
        <div class="premium-card rounded-xl p-12 border-2 border-blue-100">
            <div class="mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4 heading-font">Pourquoi choisir Smart Digital Groupe ?</h2>
                <p class="text-base text-gray-600">Des avantages qui font la différence</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div>
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mb-4 shadow-lg">
                        <i class="fas fa-users text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Expertise Technique</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Une équipe d'experts maîtrisant les dernières technologies et méthodologies de développement agiles.</p>
                </div>
                <div>
                    <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center mb-4 shadow-lg">
                        <i class="fas fa-puzzle-piece text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Solutions Sur Mesure</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Chaque projet est unique et adapté à vos besoins spécifiques, votre secteur d'activité et vos contraintes.</p>
                </div>
                <div>
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center mb-4 shadow-lg">
                        <i class="fas fa-headset text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Support Continu</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Accompagnement complet de la conception à la maintenance, avec support réactif et évolutions régulières.</p>
                </div>
                <div>
                    <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center mb-4 shadow-lg">
                        <i class="fas fa-lightbulb text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Innovation</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Veille technologique constante, adoption des meilleures pratiques et solutions innovantes.</p>
                </div>
            </div>
        </div>

        <!-- Certifications & Standards -->
        <div class="mt-20 premium-card rounded-xl p-10">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-bold text-gray-900 mb-4 heading-font">Certifications & Standards</h2>
                <p class="text-base text-gray-600">Nous respectons les normes les plus strictes de l'industrie</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-shield-alt text-blue-600 text-2xl"></i>
                    </div>
                    <div class="text-sm font-semibold text-gray-900">ISO 27001</div>
                    <div class="text-xs text-gray-600 mt-1">Sécurité de l'information</div>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                    </div>
                    <div class="text-sm font-semibold text-gray-900">ISO 9001</div>
                    <div class="text-xs text-gray-600 mt-1">Qualité de service</div>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-lock text-purple-600 text-2xl"></i>
                    </div>
                    <div class="text-sm font-semibold text-gray-900">RGPD</div>
                    <div class="text-xs text-gray-600 mt-1">Conformité données</div>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-orange-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-certificate text-orange-600 text-2xl"></i>
                    </div>
                    <div class="text-sm font-semibold text-gray-900">Agile/Scrum</div>
                    <div class="text-xs text-gray-600 mt-1">Méthodologie certifiée</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-gradient-to-br from-blue-600 via-indigo-600 to-blue-700 py-24 lg:py-32 relative overflow-hidden">
    <div class="absolute inset-0 bg-grid-pattern opacity-10"></div>
    <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center relative">
        <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-12 border border-white/20 shadow-2xl">
            <h2 class="text-4xl font-bold text-white mb-4 heading-font">Prêt à démarrer votre projet ?</h2>
            <p class="text-lg text-blue-100 mb-8">Contactez-nous dès aujourd'hui pour discuter de vos besoins et obtenir un devis personnalisé</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white text-blue-700 font-semibold rounded-lg hover:bg-blue-50 transition-all duration-300 transform hover:scale-105 shadow-xl text-sm">
                <i class="fas fa-paper-plane mr-2 text-xs"></i>Demander un devis gratuit
            </a>
        </div>
    </div>
</section>
@endsection

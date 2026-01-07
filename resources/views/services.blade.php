@extends('layouts.frontend')

@section('title', 'Services')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-blue-50 via-white to-indigo-50 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-24 lg:py-32">
        <div class="max-w-3xl">
            <h1 class="text-5xl lg:text-6xl font-bold text-gray-900 mb-6 tracking-tight heading-font">
                Nos <span class="gradient-text">Services</span>
            </h1>
            <p class="text-lg text-gray-700 leading-relaxed">
                Des solutions complètes pour transformer votre entreprise et accélérer votre croissance digitale
            </p>
        </div>
    </div>
</section>

<!-- Services Content -->
<section class="bg-white py-24 lg:py-32">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        @if($page && $page->content)
            <div class="prose prose-lg max-w-none mb-16">
                {!! nl2br(e($page->content)) !!}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            <!-- Service 1 -->
            <div class="premium-card p-8 rounded-xl">
                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mb-6 shadow-lg">
                    <i class="fas fa-mobile-alt text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Développement d'Applications</h3>
                <p class="text-gray-600 mb-6 leading-relaxed text-sm">
                    Création d'applications web et mobiles performantes, sécurisées et évolutives pour tous vos besoins.
                </p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-blue-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Applications web responsive et modernes</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-blue-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Applications mobiles iOS et Android</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-blue-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Applications cross-platform (React Native, Flutter)</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-blue-600 mr-2 mt-0.5 text-xs"></i>
                        <span>APIs RESTful et GraphQL</span>
                    </li>
                </ul>
                <div class="pt-4 border-t border-gray-200">
                    <div class="text-xs text-gray-500 mb-2 font-semibold">Technologies :</div>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-2 py-1 bg-blue-50 text-blue-700 rounded text-xs">Laravel</span>
                        <span class="px-2 py-1 bg-blue-50 text-blue-700 rounded text-xs">React</span>
                        <span class="px-2 py-1 bg-blue-50 text-blue-700 rounded text-xs">Vue.js</span>
                        <span class="px-2 py-1 bg-blue-50 text-blue-700 rounded text-xs">Node.js</span>
                    </div>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="premium-card p-8 rounded-xl">
                <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center mb-6 shadow-lg">
                    <i class="fas fa-cogs text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Développement de Logiciels</h3>
                <p class="text-gray-600 mb-6 leading-relaxed text-sm">
                    Logiciels métier sur mesure pour optimiser vos processus internes et améliorer votre productivité.
                </p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-emerald-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Logiciels de gestion personnalisés</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-emerald-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Outils d'automatisation des tâches</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-emerald-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Solutions de reporting et analytics</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-emerald-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Intégrations système et API</span>
                    </li>
                </ul>
                <div class="pt-4 border-t border-gray-200">
                    <div class="text-xs text-gray-500 mb-2 font-semibold">Technologies :</div>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-2 py-1 bg-emerald-50 text-emerald-700 rounded text-xs">Python</span>
                        <span class="px-2 py-1 bg-emerald-50 text-emerald-700 rounded text-xs">Java</span>
                        <span class="px-2 py-1 bg-emerald-50 text-emerald-700 rounded text-xs">.NET</span>
                        <span class="px-2 py-1 bg-emerald-50 text-emerald-700 rounded text-xs">C++</span>
                    </div>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="premium-card p-8 rounded-xl">
                <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center mb-6 shadow-lg">
                    <i class="fas fa-users text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">CRM</h3>
                <p class="text-gray-600 mb-6 leading-relaxed text-sm">
                    Systèmes de gestion de la relation client pour améliorer votre service client et augmenter vos ventes.
                </p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-purple-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Gestion centralisée des contacts</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-purple-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Suivi complet du cycle de vente</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-purple-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Automatisation marketing et emailing</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-purple-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Analytics et reporting avancés</span>
                    </li>
                </ul>
                <div class="pt-4 border-t border-gray-200">
                    <div class="text-xs text-gray-500 mb-2 font-semibold">Fonctionnalités :</div>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-2 py-1 bg-purple-50 text-purple-700 rounded text-xs">Pipeline</span>
                        <span class="px-2 py-1 bg-purple-50 text-purple-700 rounded text-xs">Analytics</span>
                        <span class="px-2 py-1 bg-purple-50 text-purple-700 rounded text-xs">Workflow</span>
                    </div>
                </div>
            </div>

            <!-- Service 4 -->
            <div class="premium-card p-8 rounded-xl">
                <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center mb-6 shadow-lg">
                    <i class="fas fa-chart-line text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">ERP</h3>
                <p class="text-gray-600 mb-6 leading-relaxed text-sm">
                    Solutions ERP complètes pour gérer toutes les ressources de votre entreprise de manière optimale.
                </p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-amber-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Gestion financière et comptable</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-amber-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Gestion des stocks et inventaire</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-amber-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Ressources humaines et paie</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-amber-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Planification et production</span>
                    </li>
                </ul>
                <div class="pt-4 border-t border-gray-200">
                    <div class="text-xs text-gray-500 mb-2 font-semibold">Modules :</div>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-2 py-1 bg-amber-50 text-amber-700 rounded text-xs">Finance</span>
                        <span class="px-2 py-1 bg-amber-50 text-amber-700 rounded text-xs">RH</span>
                        <span class="px-2 py-1 bg-amber-50 text-amber-700 rounded text-xs">Production</span>
                    </div>
                </div>
            </div>

            <!-- Service 5 -->
            <div class="premium-card p-8 rounded-xl">
                <div class="w-14 h-14 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center mb-6 shadow-lg">
                    <i class="fas fa-globe text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Développement Web</h3>
                <p class="text-gray-600 mb-6 leading-relaxed text-sm">
                    Sites web et portails modernes, performants et optimisés SEO pour votre présence en ligne.
                </p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-red-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Sites vitrines et corporate</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-red-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Plateformes e-commerce</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-red-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Portails web et intranets</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-red-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Applications web progressives (PWA)</span>
                    </li>
                </ul>
                <div class="pt-4 border-t border-gray-200">
                    <div class="text-xs text-gray-500 mb-2 font-semibold">Expertise :</div>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-2 py-1 bg-red-50 text-red-700 rounded text-xs">SEO</span>
                        <span class="px-2 py-1 bg-red-50 text-red-700 rounded text-xs">Performance</span>
                        <span class="px-2 py-1 bg-red-50 text-red-700 rounded text-xs">UX/UI</span>
                    </div>
                </div>
            </div>

            <!-- Service 6 -->
            <div class="premium-card p-8 rounded-xl">
                <div class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center mb-6 shadow-lg">
                    <i class="fas fa-shield-alt text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Consulting & Support</h3>
                <p class="text-gray-600 mb-6 leading-relaxed text-sm">
                    Accompagnement technique et support continu pour vos projets et votre transformation digitale.
                </p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-indigo-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Audit technique et conseil</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-indigo-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Conseil stratégique IT</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-indigo-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Formation de vos équipes</span>
                    </li>
                    <li class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-check text-indigo-600 mr-2 mt-0.5 text-xs"></i>
                        <span>Maintenance et support 24/7</span>
                    </li>
                </ul>
                <div class="pt-4 border-t border-gray-200">
                    <div class="text-xs text-gray-500 mb-2 font-semibold">Services :</div>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-2 py-1 bg-indigo-50 text-indigo-700 rounded text-xs">Audit</span>
                        <span class="px-2 py-1 bg-indigo-50 text-indigo-700 rounded text-xs">Formation</span>
                        <span class="px-2 py-1 bg-indigo-50 text-indigo-700 rounded text-xs">Support</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Services Info -->
        <div class="premium-card rounded-xl p-12 mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 heading-font text-center">Notre Approche Professionnelle</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-clipboard-check text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Analyse Approfondie</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Étude détaillée de vos processus métier, identification des besoins réels et définition des objectifs mesurables pour garantir le succès de votre projet.</p>
                </div>
                <div>
                    <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-project-diagram text-emerald-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Architecture Scalable</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Conception d'architectures robustes et évolutives capables de s'adapter à la croissance de votre entreprise et aux évolutions technologiques.</p>
                </div>
                <div>
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-rocket text-purple-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Déploiement Optimisé</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Mise en production sécurisée avec monitoring continu, optimisation des performances et plan de reprise d'activité intégré.</p>
                </div>
            </div>
        </div>

        <!-- Industries Served -->
        <div class="premium-card rounded-xl p-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 heading-font text-center">Secteurs d'Activité</h2>
            <p class="text-center text-gray-600 mb-8 max-w-2xl mx-auto">Nous accompagnons des entreprises dans divers secteurs avec des solutions adaptées à leurs spécificités</p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <i class="fas fa-building text-blue-600 text-2xl mb-2"></i>
                    <div class="text-sm font-semibold text-gray-900">Finance & Banque</div>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <i class="fas fa-hospital text-emerald-600 text-2xl mb-2"></i>
                    <div class="text-sm font-semibold text-gray-900">Santé</div>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <i class="fas fa-shopping-cart text-purple-600 text-2xl mb-2"></i>
                    <div class="text-sm font-semibold text-gray-900">E-commerce</div>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <i class="fas fa-industry text-amber-600 text-2xl mb-2"></i>
                    <div class="text-sm font-semibold text-gray-900">Industrie</div>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <i class="fas fa-graduation-cap text-red-600 text-2xl mb-2"></i>
                    <div class="text-sm font-semibold text-gray-900">Éducation</div>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <i class="fas fa-truck text-indigo-600 text-2xl mb-2"></i>
                    <div class="text-sm font-semibold text-gray-900">Logistique</div>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <i class="fas fa-home text-blue-600 text-2xl mb-2"></i>
                    <div class="text-sm font-semibold text-gray-900">Immobilier</div>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <i class="fas fa-utensils text-orange-600 text-2xl mb-2"></i>
                    <div class="text-sm font-semibold text-gray-900">Restauration</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-gradient-to-br from-blue-600 via-indigo-600 to-blue-700 py-24 lg:py-32 relative overflow-hidden">
    <div class="absolute inset-0 bg-grid-pattern opacity-10"></div>
    <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center relative">
        <h2 class="text-4xl font-bold text-white mb-4 heading-font">Prêt à transformer votre entreprise ?</h2>
        <p class="text-lg text-blue-100 mb-8">Discutons de votre projet et trouvons la solution parfaite pour vous</p>
        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white text-blue-700 font-semibold rounded-lg hover:bg-blue-50 transition-all duration-300 transform hover:scale-105 shadow-xl text-sm">
            <i class="fas fa-paper-plane mr-2 text-xs"></i>Demander un devis gratuit
        </a>
    </div>
</section>
@endsection

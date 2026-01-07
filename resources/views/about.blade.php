@extends('layouts.frontend')

@section('title', 'À propos')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-blue-50 via-white to-indigo-50 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-24 lg:py-32">
        <div class="max-w-3xl">
            <h1 class="text-5xl lg:text-6xl font-bold text-gray-900 mb-6 tracking-tight heading-font">
                À propos de <span class="gradient-text">nous</span>
            </h1>
            <p class="text-lg text-gray-700 leading-relaxed">
                Découvrez qui nous sommes et ce qui nous motive à créer des solutions digitales exceptionnelles
            </p>
        </div>
    </div>
</section>

<!-- About Content -->
<section class="bg-white py-24 lg:py-32">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        @if($page && $page->content)
            <div class="prose prose-lg max-w-none mb-16">
                {!! nl2br(e($page->content)) !!}
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 mb-20">
                <div>
                    <div class="premium-card rounded-xl p-10">
                        <h2 class="text-3xl font-bold mb-6 text-gray-900 heading-font">Notre Mission</h2>
                        <p class="text-base text-gray-700 leading-relaxed mb-4">
                            Chez <strong class="text-blue-700">Smart Digital Groupe</strong>, nous nous engageons à fournir des solutions technologiques innovantes 
                            qui transforment la façon dont les entreprises opèrent. Notre mission est d'accompagner nos clients 
                            dans leur transformation digitale en leur offrant des outils sur mesure qui répondent à leurs besoins spécifiques.
                        </p>
                        <p class="text-base text-gray-700 leading-relaxed">
                            Nous croyons en l'<strong class="text-blue-700">excellence</strong>, l'<strong class="text-blue-700">innovation</strong> et la <strong class="text-blue-700">satisfaction client</strong>. 
                            Chaque projet est une opportunité de créer quelque chose d'exceptionnel qui apporte une valeur réelle à votre entreprise.
                        </p>
                    </div>
                </div>
                <div>
                    <div class="premium-card rounded-xl p-10">
                        <h2 class="text-3xl font-bold mb-6 text-gray-900 heading-font">Notre Vision</h2>
                        <p class="text-base text-gray-700 leading-relaxed mb-4">
                            Être le <strong class="text-blue-700">partenaire de référence</strong> en développement de solutions logicielles, reconnu pour notre expertise 
                            technique, notre approche client et notre capacité à innover.
                        </p>
                        <p class="text-base text-gray-700 leading-relaxed">
                            Nous visons à devenir un <strong class="text-blue-700">leader</strong> dans le domaine du développement d'applications, de logiciels, 
                            de CRM et d'ERP, en restant toujours à la pointe des dernières technologies et tendances du marché.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Company History -->
        <div class="mb-20">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4 heading-font">Notre Histoire</h2>
                <p class="text-base text-gray-600">Une croissance constante depuis notre création</p>
            </div>
            <div class="premium-card rounded-xl p-10">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <div class="text-3xl font-bold gradient-text mb-2">2013</div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Fondation</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">Création de Smart Digital Groupe avec une vision claire : démocratiser l'accès aux solutions digitales professionnelles.</p>
                    </div>
                    <div>
                        <div class="text-3xl font-bold gradient-text mb-2">2018</div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Expansion</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">Ouverture de nouveaux bureaux et développement de notre expertise en ERP et CRM pour les grandes entreprises.</p>
                    </div>
                    <div>
                        <div class="text-3xl font-bold gradient-text mb-2">2024</div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Leader</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">Reconnu comme leader dans le développement d'applications sur mesure avec plus de 500 projets réalisés.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Values Section -->
        <div class="mb-20">
            <div class="mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4 heading-font">Nos Valeurs</h2>
                <p class="text-base text-gray-600">Les principes qui guident notre travail au quotidien</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center premium-card p-8 rounded-xl">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <i class="fas fa-bullseye text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Excellence</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Nous visons l'excellence dans chaque projet que nous réalisons, en nous assurant de dépasser les attentes de nos clients.</p>
                </div>
                <div class="text-center premium-card p-8 rounded-xl">
                    <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <i class="fas fa-lightbulb text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Innovation</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Nous adoptons les dernières technologies et méthodologies pour rester à la pointe de l'innovation et offrir des solutions modernes.</p>
                </div>
                <div class="text-center premium-card p-8 rounded-xl">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <i class="fas fa-handshake text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Partnership</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Nous construisons des relations durables avec nos clients, basées sur la confiance, la transparence et la collaboration.</p>
                </div>
                <div class="text-center premium-card p-8 rounded-xl">
                    <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <i class="fas fa-heart text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Passion</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Nous sommes passionnés par ce que nous faisons et cela se reflète dans la qualité de notre travail et notre engagement.</p>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        <div class="mb-20">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4 heading-font">Notre Équipe</h2>
                <p class="text-base text-gray-600">Des professionnels expérimentés à votre service</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="premium-card p-8 rounded-xl text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <i class="fas fa-user-tie text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Développeurs</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-3">Des experts en développement full-stack, mobile et web maîtrisant les dernières technologies et frameworks.</p>
                    <div class="text-xs text-gray-500">25+ développeurs seniors</div>
                </div>
                <div class="premium-card p-8 rounded-xl text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <i class="fas fa-user-cog text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Architectes</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-3">Des spécialistes en architecture logicielle et systèmes, experts en conception de solutions scalables et performantes.</p>
                    <div class="text-xs text-gray-500">10+ architectes certifiés</div>
                </div>
                <div class="premium-card p-8 rounded-xl text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <i class="fas fa-user-headset text-white text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Support</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-3">Une équipe dédiée à votre satisfaction avec support 24/7, maintenance proactive et accompagnement continu.</p>
                    <div class="text-xs text-gray-500">15+ experts support</div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="bg-gradient-to-br from-gray-900 via-blue-900 to-gray-900 rounded-xl p-12 text-white border border-gray-800 shadow-2xl mb-20">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4 heading-font">Smart Digital en chiffres</h2>
                <p class="text-base text-blue-200">Des résultats qui parlent d'eux-mêmes</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-5xl font-bold mb-2 bg-gradient-to-r from-blue-400 to-blue-300 bg-clip-text text-transparent">500+</div>
                    <div class="text-blue-200 text-xs uppercase tracking-wide">Projets réalisés</div>
                    <div class="text-blue-300 text-xs mt-1">Dans 15+ secteurs</div>
                </div>
                <div class="text-center">
                    <div class="text-5xl font-bold mb-2 bg-gradient-to-r from-blue-400 to-blue-300 bg-clip-text text-transparent">200+</div>
                    <div class="text-blue-200 text-xs uppercase tracking-wide">Clients satisfaits</div>
                    <div class="text-blue-300 text-xs mt-1">98% de satisfaction</div>
                </div>
                <div class="text-center">
                    <div class="text-5xl font-bold mb-2 bg-gradient-to-r from-blue-400 to-blue-300 bg-clip-text text-transparent">50+</div>
                    <div class="text-blue-200 text-xs uppercase tracking-wide">Experts techniques</div>
                    <div class="text-blue-300 text-xs mt-1">Certifications reconnues</div>
                </div>
                <div class="text-center">
                    <div class="text-5xl font-bold mb-2 bg-gradient-to-r from-blue-400 to-blue-300 bg-clip-text text-transparent">10+</div>
                    <div class="text-blue-200 text-xs uppercase tracking-wide">Années d'expérience</div>
                    <div class="text-blue-300 text-xs mt-1">Expertise éprouvée</div>
                </div>
            </div>
        </div>

        <!-- Certifications -->
        <div class="premium-card rounded-xl p-12">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-bold text-gray-900 mb-4 heading-font">Certifications & Partenariats</h2>
                <p class="text-base text-gray-600">Reconnaissance de notre expertise par les leaders de l'industrie</p>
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
@endsection

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $pageTitle = isset($page) && $page && $page->meta_title 
            ? $page->meta_title 
            : 'Smart Digital Groupe';
        $pageDescription = isset($page) && $page && $page->meta_description 
            ? $page->meta_description 
            : 'Smart Digital Groupe - Solutions Digitales Professionnelles pour le développement d\'applications, logiciels, CRM, ERP et tous types de développement.';
        $pageKeywords = isset($page) && $page && $page->meta_keywords 
            ? $page->meta_keywords 
            : 'développement, application, logiciel, CRM, ERP, Smart Digital Groupe';
    @endphp
    
    <title>@if(isset($page) && $page && $page->meta_title){{ $page->meta_title }}@else @yield('title', 'Smart Digital Groupe')@endif - Solutions Digitales Professionnelles</title>
    
    @if(isset($page) && $page)
        <!-- Meta Tags de base -->
        <meta name="description" content="{{ $page->meta_description ?? $pageDescription }}">
        <meta name="keywords" content="{{ $page->meta_keywords ?? $pageKeywords }}">
        
        @if(isset($page->focus_keyword) && $page->focus_keyword)
            <meta name="focus-keyword" content="{{ $page->focus_keyword }}">
        @endif
        
        <!-- Robots Meta -->
        @if(isset($page->noindex) && $page->noindex)
            <meta name="robots" content="noindex{{ isset($page->nofollow) && $page->nofollow ? ', nofollow' : '' }}">
        @elseif(isset($page->nofollow) && $page->nofollow)
            <meta name="robots" content="nofollow">
        @else
            <meta name="robots" content="index, follow">
        @endif
        
        <!-- Canonical URL -->
        @if(isset($page->canonical_url) && $page->canonical_url)
            <link rel="canonical" href="{{ $page->canonical_url }}">
        @else
            <link rel="canonical" href="{{ url()->current() }}">
        @endif
        
        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="{{ $page->og_type ?? 'website' }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:title" content="{{ $page->og_title ?? $page->meta_title ?? $page->title ?? $pageTitle }}">
        <meta property="og:description" content="{{ $page->og_description ?? $page->meta_description ?? $pageDescription }}">
        @if(isset($page->og_image) && $page->og_image)
            <meta property="og:image" content="{{ $page->og_image }}">
            <meta property="og:image:width" content="1200">
            <meta property="og:image:height" content="630">
        @endif
        <meta property="og:site_name" content="Smart Digital Groupe">
        <meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}">
        
        <!-- Twitter Card -->
        <meta name="twitter:card" content="{{ $page->twitter_card ?? 'summary_large_image' }}">
        <meta name="twitter:title" content="{{ $page->twitter_title ?? $page->og_title ?? $page->meta_title ?? $page->title ?? $pageTitle }}">
        <meta name="twitter:description" content="{{ $page->twitter_description ?? $page->og_description ?? $page->meta_description ?? $pageDescription }}">
        @if(isset($page->twitter_image) && $page->twitter_image)
            <meta name="twitter:image" content="{{ $page->twitter_image }}">
        @elseif(isset($page->og_image) && $page->og_image)
            <meta name="twitter:image" content="{{ $page->og_image }}">
        @endif
        
        <!-- Schema.org Structured Data -->
        @if(isset($page->schema_markup) && $page->schema_markup)
            <script type="application/ld+json">
                {!! $page->schema_markup !!}
            </script>
        @else
            <!-- Schema.org par défaut si non défini -->
            <script type="application/ld+json">
            {
                "@context": "https://schema.org",
                "@type": "WebPage",
                "name": "{{ $page->title ?? $pageTitle }}",
                "description": "{{ $page->meta_description ?? $pageDescription }}",
                "url": "{{ url()->current() }}",
                "inLanguage": "{{ str_replace('_', '-', app()->getLocale()) }}",
                "isPartOf": {
                    "@type": "WebSite",
                    "name": "Smart Digital Groupe",
                    "url": "{{ url('/') }}"
                }
            }
            </script>
        @endif
    @else
        <!-- Meta Tags par défaut si aucune page n'est définie -->
        <meta name="description" content="{{ $pageDescription }}">
        <meta name="keywords" content="{{ $pageKeywords }}">
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ url()->current() }}">
        
        <!-- Open Graph par défaut -->
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:title" content="{{ $pageTitle }} - Solutions Digitales Professionnelles">
        <meta property="og:description" content="{{ $pageDescription }}">
        <meta property="og:site_name" content="Smart Digital Groupe">
        
        <!-- Twitter Card par défaut -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $pageTitle }} - Solutions Digitales Professionnelles">
        <meta name="twitter:description" content="{{ $pageDescription }}">
        
        <!-- Schema.org par défaut -->
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "name": "{{ $pageTitle }}",
            "description": "{{ $pageDescription }}",
            "url": "{{ url()->current() }}"
        }
        </script>
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        .heading-font {
            font-family: 'Playfair Display', serif;
        }
        body {
            font-family: 'Inter', sans-serif;
            letter-spacing: -0.011em;
            color: #1a202c;
        }
        .nav-active {
            color: #1e40af;
            font-weight: 600;
            position: relative;
        }
        .nav-active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #1e40af, #3b82f6);
        }
        .gradient-text {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 50%, #60a5fa 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .premium-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid rgba(30, 64, 175, 0.1);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .premium-card:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }
        .accent-gradient {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        }
        .gold-accent {
            color: #d97706;
        }
        .emerald-accent {
            color: #059669;
        }
    </style>
</head>
<body class="font-sans antialiased bg-white">
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-lg border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                        @if(file_exists(public_path('images/logo.png')))
                            <img src="{{ asset('images/logo.png') }}" alt="Smart Digital Group" class="h-12 w-auto group-hover:opacity-80 transition-all duration-300">
                        @elseif(file_exists(public_path('images/logo.svg')))
                            <img src="{{ asset('images/logo.svg') }}" alt="Smart Digital Group" class="h-12 w-auto group-hover:opacity-80 transition-all duration-300">
                        @else
                            <div class="w-10 h-10 accent-gradient rounded-lg flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300">
                                <i class="fas fa-code text-white text-sm"></i>
                            </div>
                            <div>
                                <div class="text-base font-bold text-gray-900 leading-tight">Smart Digital</div>
                                <div class="text-[10px] text-gray-500 leading-tight -mt-0.5 tracking-wider uppercase">Groupe</div>
                            </div>
                        @endif
                    </a>
                    <div class="hidden lg:flex lg:ml-16 lg:space-x-1">
                        <a href="{{ route('home') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-700 transition-colors relative {{ request()->routeIs('home') ? 'nav-active' : '' }}">
                            Accueil
                        </a>
                        <a href="{{ route('services') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-700 transition-colors relative {{ request()->routeIs('services') ? 'nav-active' : '' }}">
                            Services
                        </a>
                        <a href="{{ route('about') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-700 transition-colors relative {{ request()->routeIs('about') ? 'nav-active' : '' }}">
                            À propos
                        </a>
                        <a href="{{ route('contact') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-700 transition-colors relative {{ request()->routeIs('contact') ? 'nav-active' : '' }}">
                            Contact
                        </a>
                    </div>
                </div>
                <div class="hidden lg:flex lg:items-center">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-gray-700 hover:text-blue-700 transition-colors">
                            Administration
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-blue-700 transition-colors">
                            Connexion
                        </a>
                    @endauth
                </div>
                <button type="button" class="lg:hidden p-2 text-gray-700" id="mobile-menu-button">
                    <i class="fas fa-bars text-lg"></i>
                </button>
            </div>
        </div>
        <!-- Mobile menu -->
        <div class="hidden lg:hidden border-t border-gray-200 bg-white" id="mobile-menu">
            <div class="px-6 py-4 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-700 hover:bg-blue-50 rounded-md transition-colors">Accueil</a>
                <a href="{{ route('services') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-700 hover:bg-blue-50 rounded-md transition-colors">Services</a>
                <a href="{{ route('about') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-700 hover:bg-blue-50 rounded-md transition-colors">À propos</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-blue-700 hover:bg-blue-50 rounded-md transition-colors">Contact</a>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-br from-gray-900 via-blue-900 to-gray-900 text-white border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-3 mb-6">
                        @if(file_exists(public_path('images/logo.png')))
                            <img src="{{ asset('images/logo.png') }}" alt="Smart Digital Group" class="h-12 w-auto">
                        @elseif(file_exists(public_path('images/logo.svg')))
                            <img src="{{ asset('images/logo.svg') }}" alt="Smart Digital Group" class="h-12 w-auto">
                        @else
                            <div class="w-10 h-10 accent-gradient rounded-lg flex items-center justify-center shadow-lg">
                                <i class="fas fa-code text-white text-sm"></i>
                            </div>
                            <div>
                                <div class="text-base font-bold leading-tight">Smart Digital Groupe</div>
                                <div class="text-[10px] text-blue-200 leading-tight -mt-0.5 tracking-wider uppercase">Solutions Digitales Professionnelles</div>
                            </div>
                        @endif
                    </div>
                    <p class="text-blue-100 text-sm leading-relaxed max-w-md mb-6">
                        Expert en développement d'applications, logiciels, CRM et ERP. Nous transformons vos défis business en solutions digitales performantes.
                    </p>
                    <div class="flex space-x-3">
                        <a href="#" class="w-9 h-9 bg-white/10 hover:bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center transition-all duration-300 border border-white/20">
                            <i class="fab fa-linkedin-in text-xs"></i>
                        </a>
                        <a href="#" class="w-9 h-9 bg-white/10 hover:bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center transition-all duration-300 border border-white/20">
                            <i class="fab fa-twitter text-xs"></i>
                        </a>
                        <a href="#" class="w-9 h-9 bg-white/10 hover:bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center transition-all duration-300 border border-white/20">
                            <i class="fab fa-github text-xs"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-white uppercase tracking-wider mb-4">Navigation</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="text-blue-200 hover:text-white text-sm transition-colors">Accueil</a></li>
                        <li><a href="{{ route('services') }}" class="text-blue-200 hover:text-white text-sm transition-colors">Services</a></li>
                        <li><a href="{{ route('about') }}" class="text-blue-200 hover:text-white text-sm transition-colors">À propos</a></li>
                        <li><a href="{{ route('contact') }}" class="text-blue-200 hover:text-white text-sm transition-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-white uppercase tracking-wider mb-4">Contact</h3>
                    <ul class="space-y-3 text-sm text-blue-200">
                        <li class="flex items-start">
                            <i class="fas fa-envelope mr-3 mt-0.5 text-blue-400 text-xs"></i>
                            <span>contact@smartdigital.com</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-phone mr-3 mt-0.5 text-blue-400 text-xs"></i>
                            <span>+212 5 32 36 34 87 </br> +212 6 35 60 28 66</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mr-3 mt-0.5 text-blue-400 text-xs"></i>
                            <span>1C LOT RIAD AZZAITOUN R.A.C RTG 2 BUREAU 8<br>30000 FES, MAROC</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center">
                <p class="text-blue-200 text-xs">&copy; {{ date('Y') }} Smart Digital Groupe. Tous droits réservés.</p>
                <div class="mt-4 md:mt-0 flex space-x-6 text-xs text-blue-200">
                    <a href="#" class="hover:text-white transition-colors">Mentions légales</a>
                    <a href="#" class="hover:text-white transition-colors">Confidentialité</a>
                    <a href="#" class="hover:text-white transition-colors">CGU</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>

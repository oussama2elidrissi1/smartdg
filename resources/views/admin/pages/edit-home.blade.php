<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <a href="{{ route('admin.pages.index') }}" class="mr-4 text-gray-600 hover:text-gray-900">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    <i class="fas fa-home mr-2 text-blue-500"></i>{{ __('SEO - Page d\'accueil') }}
                </h2>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="text-sm text-blue-600 hover:text-blue-800 flex items-center">
                <i class="fas fa-external-link-alt mr-2"></i>Voir la page
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-lg mb-6 shadow-md">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <form action="{{ route('admin.pages.update-home') }}" method="POST" id="home-seo-form">
                @csrf
                @method('PUT')
                
                <!-- Info Banner -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-l-4 border-blue-500 rounded-lg p-6 mb-6">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-blue-600 text-xl mr-4 mt-1"></i>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Gestion SEO de la page d'accueil</h3>
                            <p class="text-sm text-gray-700">
                                La page d'accueil est la page la plus importante de votre site. Optimisez-la pour améliorer votre référencement et votre visibilité sur les moteurs de recherche.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tabs Navigation -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                    <div class="border-b border-gray-200">
                        <nav class="flex -mb-px overflow-x-auto" id="tabs" role="tablist">
                            <button type="button" class="tab-button active px-6 py-4 text-sm font-semibold text-blue-700 border-b-2 border-blue-700 whitespace-nowrap" data-tab="content">
                                <i class="fas fa-file-alt mr-2"></i>Contenu
                            </button>
                            <button type="button" class="tab-button px-6 py-4 text-sm font-semibold text-gray-500 hover:text-gray-700 border-b-2 border-transparent hover:border-gray-300 whitespace-nowrap" data-tab="seo">
                                <i class="fas fa-search mr-2"></i>SEO Avancé
                            </button>
                            <button type="button" class="tab-button px-6 py-4 text-sm font-semibold text-gray-500 hover:text-gray-700 border-b-2 border-transparent hover:border-gray-300 whitespace-nowrap" data-tab="advanced">
                                <i class="fas fa-cog mr-2"></i>Avancé
                            </button>
                        </nav>
                    </div>
                </div>

                <!-- Tab Content: Contenu -->
                <div id="tab-content" class="tab-content active">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 mb-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">
                            <i class="fas fa-home mr-2 text-blue-500"></i>Contenu de la page d'accueil
                        </h3>
                        <div class="space-y-6">
                            <div>
                                <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-heading mr-2 text-blue-500"></i>Titre principal de la page d'accueil *
                                </label>
                                <input type="text" name="title" id="title" value="{{ old('title', $page->title) }}" required
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('title') border-red-500 @enderror"
                                    placeholder="Ex: Smart Digital Groupe - Solutions Digitales Professionnelles">
                                <p class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-lightbulb mr-1"></i>Ce titre apparaît dans l'onglet du navigateur et est utilisé par défaut pour le SEO
                                </p>
                                @error('title')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="content" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-align-left mr-2 text-blue-500"></i>Contenu additionnel (optionnel)
                                </label>
                                <textarea name="content" id="content" rows="8"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 resize-none @error('content') border-red-500 @enderror"
                                    placeholder="Contenu additionnel qui peut être affiché sur la page d'accueil...">{{ old('content', $page->content) }}</textarea>
                                <p class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>Ce contenu peut être utilisé pour enrichir la page d'accueil
                                </p>
                                @error('content')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $page->is_active ?? true) ? 'checked' : '' }}
                                        class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 focus:ring-2">
                                    <span class="ml-3 text-sm font-semibold text-gray-700">
                                        <i class="fas fa-toggle-on mr-2 text-green-500"></i>Page d'accueil active
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab Content: SEO -->
                <div id="tab-seo" class="tab-content hidden">
                    <!-- SEO Score Card -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 mb-6 border border-blue-200">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900">
                                <i class="fas fa-chart-line mr-2 text-blue-600"></i>Score SEO Page d'Accueil
                            </h3>
                            <div class="text-3xl font-bold gradient-text" id="seo-score-display">0</div>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3 mb-2">
                            <div id="seo-score-bar" class="bg-gradient-to-r from-red-500 via-yellow-500 to-green-500 h-3 rounded-full transition-all duration-300" style="width: 0%"></div>
                        </div>
                        <p class="text-xs text-gray-600" id="seo-feedback">Remplissez les champs SEO pour améliorer votre score</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 mb-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">
                            <i class="fas fa-search mr-2 text-blue-500"></i>Optimisation SEO pour la page d'accueil
                        </h3>
                        <div class="space-y-6">
                            <!-- Meta Title -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="meta_title" class="block text-sm font-semibold text-gray-700">
                                        <i class="fas fa-heading mr-2 text-blue-500"></i>Meta Title (Titre SEO)
                                    </label>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs text-gray-500">Recommandé: 50-60 caractères</span>
                                        <span id="meta_title_count" class="text-xs font-semibold px-2 py-1 rounded">0/70</span>
                                    </div>
                                </div>
                                <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title', $page->meta_title ?? '') }}" maxlength="70"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('meta_title') border-red-500 @enderror"
                                    placeholder="Ex: Smart Digital Groupe - Développement Applications & Logiciels">
                                <div class="mt-2 p-3 bg-blue-50 rounded-lg border border-blue-200">
                                    <p class="text-xs text-gray-700 font-semibold mb-1">💡 Conseils pour la page d'accueil :</p>
                                    <ul class="text-xs text-gray-600 space-y-1">
                                        <li>• Incluez votre nom d'entreprise</li>
                                        <li>• Mentionnez vos services principaux</li>
                                        <li>• Utilisez des mots-clés locaux si pertinent</li>
                                        <li>• Restez entre 50-60 caractères pour un affichage optimal</li>
                                    </ul>
                                </div>
                                @error('meta_title')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Meta Description -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="meta_description" class="block text-sm font-semibold text-gray-700">
                                        <i class="fas fa-align-left mr-2 text-blue-500"></i>Meta Description
                                    </label>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs text-gray-500">Recommandé: 150-160 caractères</span>
                                        <span id="meta_description_count" class="text-xs font-semibold px-2 py-1 rounded">0/160</span>
                                    </div>
                                </div>
                                <textarea name="meta_description" id="meta_description" rows="3" maxlength="160"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 resize-none @error('meta_description') border-red-500 @enderror"
                                    placeholder="Description optimisée pour les résultats de recherche Google...">{{ old('meta_description', $page->meta_description ?? '') }}</textarea>
                                <div class="mt-2 p-3 bg-green-50 rounded-lg border border-green-200">
                                    <p class="text-xs text-gray-700 font-semibold mb-1">✅ Structure recommandée pour la page d'accueil :</p>
                                    <ul class="text-xs text-gray-600 space-y-1">
                                        <li>• Présentez votre entreprise en 1-2 phrases</li>
                                        <li>• Listez vos services principaux</li>
                                        <li>• Ajoutez un appel à l'action (CTA)</li>
                                        <li>• Incluez votre localisation si pertinent</li>
                                    </ul>
                                </div>
                                @error('meta_description')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Focus Keyword -->
                            <div>
                                <label for="focus_keyword" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-bullseye mr-2 text-blue-500"></i>Mot-clé principal (Focus Keyword) *
                                </label>
                                <input type="text" name="focus_keyword" id="focus_keyword" value="{{ old('focus_keyword', $page->focus_keyword ?? '') }}"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('focus_keyword') border-red-500 @enderror"
                                    placeholder="Ex: développement d'applications, solutions digitales">
                                <div class="mt-2 p-3 bg-purple-50 rounded-lg border border-purple-200">
                                    <p class="text-xs text-gray-700 mb-2 font-semibold">🎯 Pour la page d'accueil, choisissez :</p>
                                    <ul class="text-xs text-gray-600 space-y-1">
                                        <li>• Un mot-clé générique représentant votre activité principale</li>
                                        <li>• Exemples : "développement d'applications", "solutions digitales", "création de logiciels"</li>
                                        <li>• Évitez les mots-clés trop spécifiques sur la page d'accueil</li>
                                    </ul>
                                </div>
                                @error('focus_keyword')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Meta Keywords -->
                            <div>
                                <label for="meta_keywords" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-tags mr-2 text-blue-500"></i>Meta Keywords
                                </label>
                                <input type="text" name="meta_keywords" id="meta_keywords" value="{{ old('meta_keywords', $page->meta_keywords ?? '') }}"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('meta_keywords') border-red-500 @enderror"
                                    placeholder="développement, application, logiciel, CRM, ERP, solutions digitales">
                                <p class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>Séparez les mots-clés par des virgules (5-10 mots-clés recommandés pour la page d'accueil)
                                </p>
                                @error('meta_keywords')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Canonical URL -->
                            <div>
                                <label for="canonical_url" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-link mr-2 text-blue-500"></i>URL Canonique
                                </label>
                                <input type="url" name="canonical_url" id="canonical_url" value="{{ old('canonical_url', $page->canonical_url ?? '') }}"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('canonical_url') border-red-500 @enderror"
                                    placeholder="https://votredomaine.com">
                                <p class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>Pour la page d'accueil, laissez vide pour utiliser l'URL par défaut ({{ url('/') }})
                                </p>
                                @error('canonical_url')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Robots Meta -->
                            <div class="grid grid-cols-2 gap-4">
                                <div class="flex items-start p-4 bg-gray-50 rounded-lg border-2 border-gray-200">
                                    <label class="flex items-start cursor-pointer">
                                        <input type="checkbox" name="noindex" value="1" {{ old('noindex', $page->noindex ?? false) ? 'checked' : '' }}
                                            class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 focus:ring-2 mt-0.5">
                                        <div class="ml-3">
                                            <span class="text-sm font-semibold text-gray-700 flex items-center">
                                                <i class="fas fa-ban mr-2 text-red-500"></i>Noindex
                                            </span>
                                            <p class="text-xs text-gray-500 mt-1">⚠️ Ne pas utiliser pour la page d'accueil !</p>
                                        </div>
                                    </label>
                                </div>
                                <div class="flex items-start p-4 bg-gray-50 rounded-lg border-2 border-gray-200">
                                    <label class="flex items-start cursor-pointer">
                                        <input type="checkbox" name="nofollow" value="1" {{ old('nofollow', $page->nofollow ?? false) ? 'checked' : '' }}
                                            class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 focus:ring-2 mt-0.5">
                                        <div class="ml-3">
                                            <span class="text-sm font-semibold text-gray-700 flex items-center">
                                                <i class="fas fa-unlink mr-2 text-red-500"></i>Nofollow
                                            </span>
                                            <p class="text-xs text-gray-500 mt-1">Généralement non recommandé pour l'accueil</p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SEO Checklist spécifique page d'accueil -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">
                            <i class="fas fa-clipboard-check mr-2 text-blue-500"></i>Checklist SEO Page d'Accueil
                        </h3>
                        <div class="space-y-3">
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg" id="checklist-meta-title">
                                <i class="fas fa-circle text-gray-300 mr-3"></i>
                                <span class="text-sm text-gray-600">Meta title optimisé (50-60 caractères) avec nom d'entreprise</span>
                            </div>
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg" id="checklist-meta-desc">
                                <i class="fas fa-circle text-gray-300 mr-3"></i>
                                <span class="text-sm text-gray-600">Meta description complète (150-160 caractères) avec CTA</span>
                            </div>
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg" id="checklist-focus-keyword">
                                <i class="fas fa-circle text-gray-300 mr-3"></i>
                                <span class="text-sm text-gray-600">Focus keyword défini (mot-clé principal de l'entreprise)</span>
                            </div>
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg" id="checklist-keywords">
                                <i class="fas fa-circle text-gray-300 mr-3"></i>
                                <span class="text-sm text-gray-600">Meta keywords définis (5-10 mots-clés pertinents)</span>
                            </div>
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg" id="checklist-noindex">
                                <i class="fas fa-circle text-gray-300 mr-3"></i>
                                <span class="text-sm text-gray-600">Page d'accueil indexable (noindex désactivé)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab Content: Advanced -->
                <div id="tab-advanced" class="tab-content hidden">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 mb-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">
                            <i class="fas fa-cog mr-2 text-blue-500"></i>Options avancées - Page d'accueil
                        </h3>
                        <div class="space-y-6">
                            <div>
                                <label for="schema_markup" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-code mr-2 text-blue-500"></i>Schema.org Markup (JSON-LD)
                                </label>
                                <textarea name="schema_markup" id="schema_markup" rows="12"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 resize-none font-mono text-sm @error('schema_markup') border-red-500 @enderror"
                                    placeholder='{"@context": "https://schema.org", "@type": "Organization", ...}'>{{ old('schema_markup', $page->schema_markup ?? '') }}</textarea>
                                <div class="mt-2 p-4 bg-purple-50 rounded-lg border border-purple-200">
                                    <p class="text-xs text-gray-700 mb-2 font-semibold">📋 Schémas recommandés pour la page d'accueil :</p>
                                    <ul class="text-xs text-gray-600 space-y-2 mb-3">
                                        <li><i class="fas fa-check text-purple-600 mr-2"></i><strong>Organization</strong> : Informations sur votre entreprise</li>
                                        <li><i class="fas fa-check text-purple-600 mr-2"></i><strong>WebSite</strong> : Informations sur votre site web</li>
                                        <li><i class="fas fa-check text-purple-600 mr-2"></i><strong>LocalBusiness</strong> : Si vous avez une adresse physique</li>
                                    </ul>
                                    <div class="bg-white p-3 rounded border border-purple-200">
                                        <p class="text-xs text-gray-700 font-semibold mb-2">Exemple pour Organization :</p>
                                        <pre class="text-xs text-gray-600 overflow-x-auto">{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Smart Digital Groupe",
  "url": "{{ url('/') }}",
  "logo": "{{ url('/') }}/logo.png",
  "description": "Votre description",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Fes",
    "addressCountry": "MA"
  }
}</pre>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-3">
                                        <i class="fas fa-external-link-alt mr-1"></i>
                                        Validez votre JSON-LD avec <a href="https://validator.schema.org/" target="_blank" class="text-blue-600 hover:underline">Schema.org Validator</a>
                                    </p>
                                </div>
                                @error('schema_markup')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="seo_score" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-star mr-2 text-blue-500"></i>Score SEO (0-100)
                                </label>
                                <div class="flex items-center space-x-4">
                                    <input type="range" name="seo_score" id="seo_score_range" value="{{ old('seo_score', $page->seo_score ?? 0) }}" min="0" max="100" step="1"
                                        class="flex-1 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                                    <input type="number" name="seo_score" id="seo_score" value="{{ old('seo_score', $page->seo_score ?? 0) }}" min="0" max="100"
                                        class="w-20 px-3 py-2 border-2 border-gray-200 rounded-lg text-center font-semibold">
                                </div>
                                <p class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>Score de qualité SEO pour suivi interne (sera calculé automatiquement si laissé vide)
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <a href="{{ route('admin.pages.index') }}" class="px-6 py-3 border-2 border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition duration-200">
                            <i class="fas fa-arrow-left mr-2"></i>Retour à la liste
                        </a>
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('home') }}" target="_blank" class="px-6 py-3 border-2 border-blue-300 rounded-lg text-blue-700 font-semibold hover:bg-blue-50 transition duration-200">
                                <i class="fas fa-eye mr-2"></i>Prévisualiser
                            </a>
                            <button type="submit" class="px-6 py-3 accent-gradient text-white rounded-lg font-semibold hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                                <i class="fas fa-save mr-2"></i>Enregistrer les modifications
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Tab switching
        document.querySelectorAll('.tab-button').forEach(button => {
            button.addEventListener('click', function() {
                const tabName = this.dataset.tab;
                
                document.querySelectorAll('.tab-button').forEach(btn => {
                    btn.classList.remove('active', 'text-blue-700', 'border-blue-700');
                    btn.classList.add('text-gray-500', 'border-transparent');
                });
                this.classList.add('active', 'text-blue-700', 'border-blue-700');
                this.classList.remove('text-gray-500', 'border-transparent');
                
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.classList.add('hidden');
                    content.classList.remove('active');
                });
                document.getElementById('tab-' + tabName).classList.remove('hidden');
                document.getElementById('tab-' + tabName).classList.add('active');
            });
        });

        // Character counters with visual feedback
        function setupCounter(inputId, counterId, maxLength, optimalMin, optimalMax) {
            const input = document.getElementById(inputId);
            const counter = document.getElementById(counterId);
            if (input && counter) {
                input.addEventListener('input', function() {
                    const length = this.value.length;
                    counter.textContent = length + '/' + maxLength;
                    
                    if (length >= optimalMin && length <= optimalMax) {
                        counter.className = 'text-xs font-semibold px-2 py-1 rounded bg-green-100 text-green-700';
                    } else if (length > maxLength * 0.9) {
                        counter.className = 'text-xs font-semibold px-2 py-1 rounded bg-red-100 text-red-700';
                    } else if (length > 0) {
                        counter.className = 'text-xs font-semibold px-2 py-1 rounded bg-yellow-100 text-yellow-700';
                    } else {
                        counter.className = 'text-xs font-semibold px-2 py-1 rounded bg-gray-100 text-gray-600';
                    }
                    
                    updateSEOScore();
                    updateChecklist();
                });
                counter.textContent = input.value.length + '/' + maxLength;
            }
        }

        setupCounter('meta_title', 'meta_title_count', 70, 50, 60);
        setupCounter('meta_description', 'meta_description_count', 160, 150, 160);

        // SEO Score calculation
        function updateSEOScore() {
            let score = 0;
            
            // Meta title (25 points pour page d'accueil)
            const metaTitle = document.getElementById('meta_title')?.value || '';
            if (metaTitle.length >= 50 && metaTitle.length <= 60) score += 25;
            else if (metaTitle.length > 0) score += 12;
            
            // Meta description (25 points)
            const metaDesc = document.getElementById('meta_description')?.value || '';
            if (metaDesc.length >= 150 && metaDesc.length <= 160) score += 25;
            else if (metaDesc.length > 0) score += 12;
            
            // Focus keyword (20 points)
            const focusKeyword = document.getElementById('focus_keyword')?.value || '';
            if (focusKeyword.length > 0) score += 20;
            
            // Keywords (15 points)
            const keywords = document.getElementById('meta_keywords')?.value || '';
            if (keywords.length > 0) score += 15;
            
            // Content (15 points)
            const content = document.getElementById('content')?.value || '';
            if (content.length >= 200) score += 15;
            else if (content.length >= 100) score += 8;
            else if (content.length > 0) score += 3;
            
            // Update display
            const scoreDisplay = document.getElementById('seo-score-display');
            const scoreBar = document.getElementById('seo-score-bar');
            const feedback = document.getElementById('seo-feedback');
            
            if (scoreDisplay) scoreDisplay.textContent = score;
            if (scoreBar) {
                scoreBar.style.width = score + '%';
                if (score >= 70) {
                    scoreBar.className = 'bg-green-500 h-3 rounded-full transition-all duration-300';
                    if (feedback) feedback.textContent = 'Excellent ! Votre page d\'accueil est bien optimisée pour le SEO.';
                } else if (score >= 50) {
                    scoreBar.className = 'bg-yellow-500 h-3 rounded-full transition-all duration-300';
                    if (feedback) feedback.textContent = 'Bien, mais il y a encore des améliorations possibles pour la page d\'accueil.';
                } else {
                    scoreBar.className = 'bg-red-500 h-3 rounded-full transition-all duration-300';
                    if (feedback) feedback.textContent = 'À améliorer : remplissez les champs SEO essentiels pour la page d\'accueil.';
                }
            }
            
            // Update score input
            const scoreInput = document.getElementById('seo_score');
            if (scoreInput && !scoreInput.value) {
                scoreInput.value = score;
                const scoreRange = document.getElementById('seo_score_range');
                if (scoreRange) scoreRange.value = score;
            }
        }

        // Checklist updates
        function updateChecklist() {
            const metaTitle = document.getElementById('meta_title')?.value || '';
            const metaDesc = document.getElementById('meta_description')?.value || '';
            const focusKeyword = document.getElementById('focus_keyword')?.value || '';
            const keywords = document.getElementById('meta_keywords')?.value || '';
            const noindex = document.querySelector('input[name="noindex"]')?.checked || false;
            
            // Meta title
            const checklistMetaTitle = document.getElementById('checklist-meta-title');
            if (checklistMetaTitle) {
                if (metaTitle.length >= 50 && metaTitle.length <= 60) {
                    checklistMetaTitle.innerHTML = '<i class="fas fa-check-circle text-green-500 mr-3"></i><span class="text-sm text-gray-600">Meta title optimisé (50-60 caractères) avec nom d\'entreprise ✓</span>';
                } else if (metaTitle.length > 0) {
                    checklistMetaTitle.innerHTML = '<i class="fas fa-exclamation-circle text-yellow-500 mr-3"></i><span class="text-sm text-gray-600">Meta title défini mais longueur non optimale</span>';
                } else {
                    checklistMetaTitle.innerHTML = '<i class="fas fa-circle text-gray-300 mr-3"></i><span class="text-sm text-gray-600">Meta title optimisé (50-60 caractères) avec nom d\'entreprise</span>';
                }
            }
            
            // Meta description
            const checklistMetaDesc = document.getElementById('checklist-meta-desc');
            if (checklistMetaDesc) {
                if (metaDesc.length >= 150 && metaDesc.length <= 160) {
                    checklistMetaDesc.innerHTML = '<i class="fas fa-check-circle text-green-500 mr-3"></i><span class="text-sm text-gray-600">Meta description complète (150-160 caractères) avec CTA ✓</span>';
                } else if (metaDesc.length > 0) {
                    checklistMetaDesc.innerHTML = '<i class="fas fa-exclamation-circle text-yellow-500 mr-3"></i><span class="text-sm text-gray-600">Meta description définie mais longueur non optimale</span>';
                } else {
                    checklistMetaDesc.innerHTML = '<i class="fas fa-circle text-gray-300 mr-3"></i><span class="text-sm text-gray-600">Meta description complète (150-160 caractères) avec CTA</span>';
                }
            }
            
            // Focus keyword
            const checklistFocus = document.getElementById('checklist-focus-keyword');
            if (checklistFocus) {
                if (focusKeyword.length > 0) {
                    checklistFocus.innerHTML = '<i class="fas fa-check-circle text-green-500 mr-3"></i><span class="text-sm text-gray-600">Focus keyword défini (mot-clé principal de l\'entreprise) ✓</span>';
                } else {
                    checklistFocus.innerHTML = '<i class="fas fa-circle text-gray-300 mr-3"></i><span class="text-sm text-gray-600">Focus keyword défini (mot-clé principal de l\'entreprise)</span>';
                }
            }
            
            // Keywords
            const checklistKeywords = document.getElementById('checklist-keywords');
            if (checklistKeywords) {
                if (keywords.length > 0) {
                    checklistKeywords.innerHTML = '<i class="fas fa-check-circle text-green-500 mr-3"></i><span class="text-sm text-gray-600">Meta keywords définis (5-10 mots-clés pertinents) ✓</span>';
                } else {
                    checklistKeywords.innerHTML = '<i class="fas fa-circle text-gray-300 mr-3"></i><span class="text-sm text-gray-600">Meta keywords définis (5-10 mots-clés pertinents)</span>';
                }
            }
            
            // Noindex
            const checklistNoindex = document.getElementById('checklist-noindex');
            if (checklistNoindex) {
                if (!noindex) {
                    checklistNoindex.innerHTML = '<i class="fas fa-check-circle text-green-500 mr-3"></i><span class="text-sm text-gray-600">Page d\'accueil indexable (noindex désactivé) ✓</span>';
                } else {
                    checklistNoindex.innerHTML = '<i class="fas fa-exclamation-triangle text-red-500 mr-3"></i><span class="text-sm text-gray-600">⚠️ ATTENTION : Page d\'accueil non indexable (noindex activé)</span>';
                }
            }
        }

        // Sync range and number inputs for SEO score
        const seoScoreRange = document.getElementById('seo_score_range');
        const seoScoreInput = document.getElementById('seo_score');
        if (seoScoreRange && seoScoreInput) {
            seoScoreRange.addEventListener('input', function() {
                seoScoreInput.value = this.value;
            });
            seoScoreInput.addEventListener('input', function() {
                seoScoreRange.value = this.value;
            });
        }

        // Update on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateSEOScore();
            updateChecklist();
            
            // Add listeners to all relevant fields
            ['title', 'content', 'meta_title', 'meta_description', 'focus_keyword', 'meta_keywords'].forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    element.addEventListener('input', function() {
                        updateSEOScore();
                        updateChecklist();
                    });
                }
            });
            
            // Listen to noindex checkbox
            const noindexCheckbox = document.querySelector('input[name="noindex"]');
            if (noindexCheckbox) {
                noindexCheckbox.addEventListener('change', updateChecklist);
            }
        });
    </script>
</x-app-layout>



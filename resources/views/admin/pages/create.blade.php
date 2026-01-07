<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('admin.pages.index') }}" class="mr-4 text-gray-600 hover:text-gray-900">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-plus-circle mr-2 text-green-500"></i>{{ __('Créer une nouvelle page') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('admin.pages.store') }}" method="POST" id="page-form">
                @csrf
                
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
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Informations de base</h3>
                        <div class="space-y-6">
                            <div>
                                <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-heading mr-2 text-blue-500"></i>Titre de la page *
                                </label>
                                <input type="text" name="title" id="title" value="{{ old('title') }}" required
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('title') border-red-500 @enderror"
                                    placeholder="Entrez le titre de la page">
                                @error('title')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="slug" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-link mr-2 text-blue-500"></i>Slug (URL)
                                </label>
                                <input type="text" name="slug" id="slug" value="{{ old('slug') }}"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 font-mono @error('slug') border-red-500 @enderror"
                                    placeholder="url-de-la-page">
                                @error('slug')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                                <p class="mt-2 text-sm text-gray-500 flex items-center">
                                    <i class="fas fa-info-circle mr-2"></i>Le slug sera généré automatiquement à partir du titre si laissé vide.
                                </p>
                            </div>

                            <div>
                                <label for="content" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-align-left mr-2 text-blue-500"></i>Contenu
                                </label>
                                <textarea name="content" id="content" rows="12"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 resize-none @error('content') border-red-500 @enderror"
                                    placeholder="Entrez le contenu de la page...">{{ old('content') }}</textarea>
                                @error('content')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                                        class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 focus:ring-2">
                                    <span class="ml-3 text-sm font-semibold text-gray-700">
                                        <i class="fas fa-toggle-on mr-2 text-green-500"></i>Page active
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
                                <i class="fas fa-chart-line mr-2 text-blue-600"></i>Score SEO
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
                            <i class="fas fa-search mr-2 text-blue-500"></i>Optimisation pour les moteurs de recherche
                        </h3>
                        <div class="space-y-6">
                            <!-- Meta Title -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="meta_title" class="block text-sm font-semibold text-gray-700">
                                        <i class="fas fa-heading mr-2 text-blue-500"></i>Meta Title
                                    </label>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs text-gray-500">Recommandé: 50-60 caractères</span>
                                        <span id="meta_title_count" class="text-xs font-semibold px-2 py-1 rounded">0/70</span>
                                    </div>
                                </div>
                                <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title') }}" maxlength="70"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('meta_title') border-red-500 @enderror"
                                    placeholder="Titre optimisé pour le SEO">
                                <div class="mt-2 space-y-1" id="meta_title_tips"></div>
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
                                    placeholder="Description optimisée pour les résultats de recherche">{{ old('meta_description') }}</textarea>
                                <div class="mt-2 space-y-1" id="meta_description_tips"></div>
                                <p class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>Apparaît dans les résultats de recherche Google sous le titre
                                </p>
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
                                <input type="text" name="focus_keyword" id="focus_keyword" value="{{ old('focus_keyword') }}"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('focus_keyword') border-red-500 @enderror"
                                    placeholder="Le mot-clé principal pour cette page">
                                <div class="mt-2 p-3 bg-blue-50 rounded-lg border border-blue-200">
                                    <p class="text-xs text-gray-700 mb-2 font-semibold">Conseils d'optimisation :</p>
                                    <ul class="text-xs text-gray-600 space-y-1" id="focus_keyword_tips">
                                        <li><i class="fas fa-check-circle text-blue-600 mr-2"></i>Utilisez ce mot-clé dans le titre et la description</li>
                                        <li><i class="fas fa-check-circle text-blue-600 mr-2"></i>Incluez-le naturellement dans le contenu</li>
                                        <li><i class="fas fa-check-circle text-blue-600 mr-2"></i>Placez-le dans les premières phrases</li>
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
                                <input type="text" name="meta_keywords" id="meta_keywords" value="{{ old('meta_keywords') }}"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('meta_keywords') border-red-500 @enderror"
                                    placeholder="mot-clé1, mot-clé2, mot-clé3">
                                <p class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>Séparez les mots-clés par des virgules (5-10 mots-clés maximum recommandés)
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
                                <input type="url" name="canonical_url" id="canonical_url" value="{{ old('canonical_url') }}"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('canonical_url') border-red-500 @enderror"
                                    placeholder="https://example.com/page">
                                <div class="mt-2 p-3 bg-yellow-50 rounded-lg border border-yellow-200">
                                    <p class="text-xs text-gray-700">
                                        <i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>
                                        <strong>Quand utiliser :</strong> Si cette page est accessible via plusieurs URLs, définissez l'URL canonique pour éviter le contenu dupliqué.
                                    </p>
                                </div>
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
                                        <input type="checkbox" name="noindex" value="1" {{ old('noindex') ? 'checked' : '' }}
                                            class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 focus:ring-2 mt-0.5">
                                        <div class="ml-3">
                                            <span class="text-sm font-semibold text-gray-700 flex items-center">
                                                <i class="fas fa-ban mr-2 text-red-500"></i>Noindex
                                            </span>
                                            <p class="text-xs text-gray-500 mt-1">Empêche l'indexation par Google</p>
                                        </div>
                                    </label>
                                </div>
                                <div class="flex items-start p-4 bg-gray-50 rounded-lg border-2 border-gray-200">
                                    <label class="flex items-start cursor-pointer">
                                        <input type="checkbox" name="nofollow" value="1" {{ old('nofollow') ? 'checked' : '' }}
                                            class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 focus:ring-2 mt-0.5">
                                        <div class="ml-3">
                                            <span class="text-sm font-semibold text-gray-700 flex items-center">
                                                <i class="fas fa-unlink mr-2 text-red-500"></i>Nofollow
                                            </span>
                                            <p class="text-xs text-gray-500 mt-1">Empêche le suivi des liens</p>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- SEO Score Input -->
                            <div>
                                <label for="seo_score" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-star mr-2 text-blue-500"></i>Score SEO (0-100)
                                </label>
                                <div class="flex items-center space-x-4">
                                    <input type="range" name="seo_score" id="seo_score" value="{{ old('seo_score', 0) }}" min="0" max="100" step="1"
                                        class="flex-1 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                                    <input type="number" id="seo_score_input" value="{{ old('seo_score', 0) }}" min="0" max="100"
                                        class="w-20 px-3 py-2 border-2 border-gray-200 rounded-lg text-center font-semibold">
                                </div>
                                <p class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>Score de qualité SEO pour suivi interne (sera calculé automatiquement si laissé vide)
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- SEO Checklist -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">
                            <i class="fas fa-clipboard-check mr-2 text-blue-500"></i>Checklist SEO
                        </h3>
                        <div class="space-y-3">
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg" id="checklist-meta-title">
                                <i class="fas fa-circle text-gray-300 mr-3"></i>
                                <span class="text-sm text-gray-600">Meta title défini (50-60 caractères)</span>
                            </div>
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg" id="checklist-meta-desc">
                                <i class="fas fa-circle text-gray-300 mr-3"></i>
                                <span class="text-sm text-gray-600">Meta description définie (150-160 caractères)</span>
                            </div>
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg" id="checklist-focus-keyword">
                                <i class="fas fa-circle text-gray-300 mr-3"></i>
                                <span class="text-sm text-gray-600">Focus keyword défini</span>
                            </div>
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg" id="checklist-slug">
                                <i class="fas fa-circle text-gray-300 mr-3"></i>
                                <span class="text-sm text-gray-600">Slug optimisé (contient le focus keyword)</span>
                            </div>
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg" id="checklist-content">
                                <i class="fas fa-circle text-gray-300 mr-3"></i>
                                <span class="text-sm text-gray-600">Contenu de qualité (minimum 300 mots)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab Content: Advanced -->
                <div id="tab-advanced" class="tab-content hidden">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 mb-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">
                            <i class="fas fa-cog mr-2 text-blue-500"></i>Options avancées
                        </h3>
                        <div class="space-y-6">
                            <div>
                                <label for="schema_markup" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-code mr-2 text-blue-500"></i>Schema.org Markup (JSON-LD)
                                </label>
                                <textarea name="schema_markup" id="schema_markup" rows="10"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 resize-none font-mono text-sm @error('schema_markup') border-red-500 @enderror"
                                    placeholder='{"@context": "https://schema.org", "@type": "WebPage", "name": "Titre", "description": "Description"}'>{{ old('schema_markup') }}</textarea>
                                <div class="mt-2 p-3 bg-purple-50 rounded-lg border border-purple-200">
                                    <p class="text-xs text-gray-700 mb-2 font-semibold">Types de schémas recommandés :</p>
                                    <ul class="text-xs text-gray-600 space-y-1">
                                        <li><i class="fas fa-check text-purple-600 mr-2"></i><strong>WebPage</strong> : Pour les pages web classiques</li>
                                        <li><i class="fas fa-check text-purple-600 mr-2"></i><strong>Article</strong> : Pour les articles de blog</li>
                                        <li><i class="fas fa-check text-purple-600 mr-2"></i><strong>Organization</strong> : Pour les pages d'entreprise</li>
                                        <li><i class="fas fa-check text-purple-600 mr-2"></i><strong>Service</strong> : Pour les pages de services</li>
                                    </ul>
                                    <p class="text-xs text-gray-500 mt-2">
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

                            <!-- Additional SEO Fields -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="seo_score" class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-star mr-2 text-blue-500"></i>Score SEO (0-100)
                                    </label>
                                    <div class="flex items-center space-x-4">
                                        <input type="range" name="seo_score" id="seo_score_range" value="{{ old('seo_score', 0) }}" min="0" max="100" step="1"
                                            class="flex-1 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                                        <input type="number" name="seo_score" id="seo_score" value="{{ old('seo_score', 0) }}" min="0" max="100"
                                            class="w-20 px-3 py-2 border-2 border-gray-200 rounded-lg text-center font-semibold">
                                    </div>
                                    <p class="mt-2 text-xs text-gray-500">
                                        Score de qualité SEO pour suivi interne
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('admin.pages.index') }}" class="px-6 py-3 border-2 border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition duration-200">
                            <i class="fas fa-times mr-2"></i>Annuler
                        </a>
                        <button type="submit" class="px-6 py-3 accent-gradient text-white rounded-lg font-semibold hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-save mr-2"></i>Créer la page
                        </button>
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
            const maxScore = 100;
            
            // Meta title (20 points)
            const metaTitle = document.getElementById('meta_title')?.value || '';
            if (metaTitle.length >= 50 && metaTitle.length <= 60) score += 20;
            else if (metaTitle.length > 0) score += 10;
            
            // Meta description (20 points)
            const metaDesc = document.getElementById('meta_description')?.value || '';
            if (metaDesc.length >= 150 && metaDesc.length <= 160) score += 20;
            else if (metaDesc.length > 0) score += 10;
            
            // Focus keyword (15 points)
            const focusKeyword = document.getElementById('focus_keyword')?.value || '';
            if (focusKeyword.length > 0) score += 15;
            
            // Slug (10 points)
            const slug = document.getElementById('slug')?.value || '';
            if (slug.length > 0 && focusKeyword && slug.includes(focusKeyword.toLowerCase().replace(/\s+/g, '-'))) score += 10;
            else if (slug.length > 0) score += 5;
            
            // Content (15 points)
            const content = document.getElementById('content')?.value || '';
            if (content.length >= 300) score += 15;
            else if (content.length >= 150) score += 8;
            else if (content.length > 0) score += 3;
            
            // Keywords (5 points)
            const keywords = document.getElementById('meta_keywords')?.value || '';
            if (keywords.length > 0) score += 5;
            
            // Update display
            const scoreDisplay = document.getElementById('seo-score-display');
            const scoreBar = document.getElementById('seo-score-bar');
            const feedback = document.getElementById('seo-feedback');
            
            if (scoreDisplay) scoreDisplay.textContent = score;
            if (scoreBar) {
                scoreBar.style.width = score + '%';
                if (score >= 70) {
                    scoreBar.className = 'bg-green-500 h-3 rounded-full transition-all duration-300';
                    if (feedback) feedback.textContent = 'Excellent ! Votre page est bien optimisée pour le SEO.';
                } else if (score >= 50) {
                    scoreBar.className = 'bg-yellow-500 h-3 rounded-full transition-all duration-300';
                    if (feedback) feedback.textContent = 'Bien, mais il y a encore des améliorations possibles.';
                } else {
                    scoreBar.className = 'bg-red-500 h-3 rounded-full transition-all duration-300';
                    if (feedback) feedback.textContent = 'À améliorer : remplissez les champs SEO essentiels.';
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
            const slug = document.getElementById('slug')?.value || '';
            const content = document.getElementById('content')?.value || '';
            
            // Meta title
            const checklistMetaTitle = document.getElementById('checklist-meta-title');
            if (checklistMetaTitle) {
                if (metaTitle.length >= 50 && metaTitle.length <= 60) {
                    checklistMetaTitle.innerHTML = '<i class="fas fa-check-circle text-green-500 mr-3"></i><span class="text-sm text-gray-600">Meta title défini (50-60 caractères) ✓</span>';
                } else if (metaTitle.length > 0) {
                    checklistMetaTitle.innerHTML = '<i class="fas fa-exclamation-circle text-yellow-500 mr-3"></i><span class="text-sm text-gray-600">Meta title défini mais longueur non optimale</span>';
                } else {
                    checklistMetaTitle.innerHTML = '<i class="fas fa-circle text-gray-300 mr-3"></i><span class="text-sm text-gray-600">Meta title défini (50-60 caractères)</span>';
                }
            }
            
            // Meta description
            const checklistMetaDesc = document.getElementById('checklist-meta-desc');
            if (checklistMetaDesc) {
                if (metaDesc.length >= 150 && metaDesc.length <= 160) {
                    checklistMetaDesc.innerHTML = '<i class="fas fa-check-circle text-green-500 mr-3"></i><span class="text-sm text-gray-600">Meta description définie (150-160 caractères) ✓</span>';
                } else if (metaDesc.length > 0) {
                    checklistMetaDesc.innerHTML = '<i class="fas fa-exclamation-circle text-yellow-500 mr-3"></i><span class="text-sm text-gray-600">Meta description définie mais longueur non optimale</span>';
                } else {
                    checklistMetaDesc.innerHTML = '<i class="fas fa-circle text-gray-300 mr-3"></i><span class="text-sm text-gray-600">Meta description définie (150-160 caractères)</span>';
                }
            }
            
            // Focus keyword
            const checklistFocus = document.getElementById('checklist-focus-keyword');
            if (checklistFocus) {
                if (focusKeyword.length > 0) {
                    checklistFocus.innerHTML = '<i class="fas fa-check-circle text-green-500 mr-3"></i><span class="text-sm text-gray-600">Focus keyword défini ✓</span>';
                } else {
                    checklistFocus.innerHTML = '<i class="fas fa-circle text-gray-300 mr-3"></i><span class="text-sm text-gray-600">Focus keyword défini</span>';
                }
            }
            
            // Slug
            const checklistSlug = document.getElementById('checklist-slug');
            if (checklistSlug) {
                if (slug && focusKeyword && slug.includes(focusKeyword.toLowerCase().replace(/\s+/g, '-'))) {
                    checklistSlug.innerHTML = '<i class="fas fa-check-circle text-green-500 mr-3"></i><span class="text-sm text-gray-600">Slug optimisé (contient le focus keyword) ✓</span>';
                } else if (slug.length > 0) {
                    checklistSlug.innerHTML = '<i class="fas fa-exclamation-circle text-yellow-500 mr-3"></i><span class="text-sm text-gray-600">Slug défini mais ne contient pas le focus keyword</span>';
                } else {
                    checklistSlug.innerHTML = '<i class="fas fa-circle text-gray-300 mr-3"></i><span class="text-sm text-gray-600">Slug optimisé (contient le focus keyword)</span>';
                }
            }
            
            // Content
            const checklistContent = document.getElementById('checklist-content');
            if (checklistContent) {
                if (content.length >= 300) {
                    checklistContent.innerHTML = '<i class="fas fa-check-circle text-green-500 mr-3"></i><span class="text-sm text-gray-600">Contenu de qualité (minimum 300 mots) ✓</span>';
                } else if (content.length >= 150) {
                    checklistContent.innerHTML = '<i class="fas fa-exclamation-circle text-yellow-500 mr-3"></i><span class="text-sm text-gray-600">Contenu court (recommandé: 300+ mots)</span>';
                } else {
                    checklistContent.innerHTML = '<i class="fas fa-circle text-gray-300 mr-3"></i><span class="text-sm text-gray-600">Contenu de qualité (minimum 300 mots)</span>';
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
            ['title', 'slug', 'content', 'meta_title', 'meta_description', 'focus_keyword', 'meta_keywords'].forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    element.addEventListener('input', function() {
                        updateSEOScore();
                        updateChecklist();
                    });
                }
            });
        });
    </script>
</x-app-layout>

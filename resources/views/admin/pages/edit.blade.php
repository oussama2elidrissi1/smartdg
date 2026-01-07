<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('admin.pages.index') }}" class="mr-4 text-gray-600 hover:text-gray-900">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-edit mr-2 text-blue-500"></i>{{ __('Modifier la page') }}: <span class="text-blue-600">{{ $page->title }}</span>
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('admin.pages.update', $page) }}" method="POST" id="page-form">
                @csrf
                @method('PUT')
                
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
                                <input type="text" name="title" id="title" value="{{ old('title', $page->title) }}" required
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
                                <input type="text" name="slug" id="slug" value="{{ old('slug', $page->slug) }}"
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
                                    placeholder="Entrez le contenu de la page...">{{ old('content', $page->content) }}</textarea>
                                @error('content')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $page->is_active ?? false) ? 'checked' : '' }}
                                        class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 focus:ring-2">
                                    <span class="ml-3 text-sm font-semibold text-gray-700">
                                        <i class="fas fa-toggle-on mr-2 {{ $page->is_active ? 'text-green-500' : 'text-gray-400' }}"></i>Page active
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab Content: SEO -->
                <div id="tab-seo" class="tab-content hidden">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 mb-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">
                            <i class="fas fa-search mr-2 text-blue-500"></i>Optimisation pour les moteurs de recherche
                        </h3>
                        <div class="space-y-6">
                            <div>
                                <label for="meta_title" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Meta Title
                                    <span class="text-xs text-gray-500 font-normal">(recommandé: 50-60 caractères)</span>
                                </label>
                                <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title', $page->meta_title ?? '') }}" maxlength="70"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('meta_title') border-red-500 @enderror"
                                    placeholder="Titre optimisé pour le SEO">
                                <div class="mt-1 flex justify-between items-center">
                                    <p class="text-xs text-gray-500">Utilisé si différent du titre de la page</p>
                                    <span id="meta_title_count" class="text-xs text-gray-400">0/70</span>
                                </div>
                                @error('meta_title')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="meta_description" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Meta Description
                                    <span class="text-xs text-gray-500 font-normal">(recommandé: 150-160 caractères)</span>
                                </label>
                                <textarea name="meta_description" id="meta_description" rows="3" maxlength="160"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 resize-none @error('meta_description') border-red-500 @enderror"
                                    placeholder="Description optimisée pour les résultats de recherche">{{ old('meta_description', $page->meta_description ?? '') }}</textarea>
                                <div class="mt-1 flex justify-between items-center">
                                    <p class="text-xs text-gray-500">Apparaît dans les résultats de recherche Google</p>
                                    <span id="meta_description_count" class="text-xs text-gray-400">0/160</span>
                                </div>
                                @error('meta_description')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="meta_keywords" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-tags mr-2 text-blue-500"></i>Meta Keywords
                                </label>
                                <input type="text" name="meta_keywords" id="meta_keywords" value="{{ old('meta_keywords', $page->meta_keywords ?? '') }}"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('meta_keywords') border-red-500 @enderror"
                                    placeholder="mot-clé1, mot-clé2, mot-clé3">
                                <p class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>Séparez les mots-clés par des virgules
                                </p>
                                @error('meta_keywords')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="focus_keyword" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-bullseye mr-2 text-blue-500"></i>Mot-clé principal (Focus Keyword)
                                </label>
                                <input type="text" name="focus_keyword" id="focus_keyword" value="{{ old('focus_keyword', $page->focus_keyword ?? '') }}"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('focus_keyword') border-red-500 @enderror"
                                    placeholder="Le mot-clé principal pour cette page">
                                @error('focus_keyword')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="canonical_url" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-link mr-2 text-blue-500"></i>URL Canonique
                                </label>
                                <input type="url" name="canonical_url" id="canonical_url" value="{{ old('canonical_url', $page->canonical_url ?? '') }}"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('canonical_url') border-red-500 @enderror"
                                    placeholder="https://example.com/page">
                                <p class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>URL canonique pour éviter le contenu dupliqué
                                </p>
                                @error('canonical_url')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="checkbox" name="noindex" value="1" {{ old('noindex', $page->noindex ?? false) ? 'checked' : '' }}
                                            class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 focus:ring-2">
                                        <span class="ml-3 text-sm font-semibold text-gray-700">
                                            <i class="fas fa-ban mr-2 text-red-500"></i>Noindex
                                        </span>
                                    </label>
                                </div>
                                <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="checkbox" name="nofollow" value="1" {{ old('nofollow', $page->nofollow ?? false) ? 'checked' : '' }}
                                            class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 focus:ring-2">
                                        <span class="ml-3 text-sm font-semibold text-gray-700">
                                            <i class="fas fa-unlink mr-2 text-red-500"></i>Nofollow
                                        </span>
                                    </label>
                                </div>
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
                                <textarea name="schema_markup" id="schema_markup" rows="8"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 resize-none font-mono text-sm @error('schema_markup') border-red-500 @enderror"
                                    placeholder='{"@context": "https://schema.org", "@type": "WebPage", ...}'>{{ old('schema_markup', $page->schema_markup ?? '') }}</textarea>
                                <p class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>JSON-LD pour le balisage structuré (optionnel)
                                </p>
                                @error('schema_markup')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="seo_score" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-chart-line mr-2 text-blue-500"></i>Score SEO (0-100)
                                </label>
                                <input type="number" name="seo_score" id="seo_score" value="{{ old('seo_score', $page->seo_score ?? '') }}" min="0" max="100"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('seo_score') border-red-500 @enderror"
                                    placeholder="Score SEO de la page">
                                <p class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>Score de qualité SEO (optionnel, pour suivi interne)
                                </p>
                                @error('seo_score')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                                    </p>
                                @enderror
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
                            <i class="fas fa-save mr-2"></i>Mettre à jour la page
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
                
                // Update buttons
                document.querySelectorAll('.tab-button').forEach(btn => {
                    btn.classList.remove('active', 'text-blue-700', 'border-blue-700');
                    btn.classList.add('text-gray-500', 'border-transparent');
                });
                this.classList.add('active', 'text-blue-700', 'border-blue-700');
                this.classList.remove('text-gray-500', 'border-transparent');
                
                // Update content
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.classList.add('hidden');
                    content.classList.remove('active');
                });
                document.getElementById('tab-' + tabName).classList.remove('hidden');
                document.getElementById('tab-' + tabName).classList.add('active');
            });
        });

        // Character counters
        function setupCounter(inputId, counterId, maxLength) {
            const input = document.getElementById(inputId);
            const counter = document.getElementById(counterId);
            if (input && counter) {
                input.addEventListener('input', function() {
                    const length = this.value.length;
                    counter.textContent = length + '/' + maxLength;
                    if (length > maxLength * 0.9) {
                        counter.classList.add('text-orange-500');
                        counter.classList.remove('text-gray-400');
                    } else {
                        counter.classList.remove('text-orange-500');
                        counter.classList.add('text-gray-400');
                    }
                });
                // Initial count
                counter.textContent = input.value.length + '/' + maxLength;
            }
        }

        setupCounter('meta_title', 'meta_title_count', 70);
        setupCounter('meta_description', 'meta_description_count', 160);
    </script>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-file-alt mr-2"></i>{{ __('Gestion des Pages') }}
            </h2>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.pages.edit-home') }}" class="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white px-6 py-2 rounded-lg shadow-lg transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-home mr-2"></i>SEO Page d'accueil
                </a>
                <a href="{{ route('admin.pages.create') }}" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-2 rounded-lg shadow-lg transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-plus mr-2"></i>Créer une page
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-lg mb-6 shadow-md">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100">
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                        <i class="fas fa-heading mr-2"></i>Titre
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                        <i class="fas fa-link mr-2"></i>Slug
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                        <i class="fas fa-search mr-2"></i>SEO
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                        <i class="fas fa-toggle-on mr-2"></i>Statut
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                        <i class="fas fa-calendar mr-2"></i>Créée le
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                        <i class="fas fa-cog mr-2"></i>Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($pages as $page)
                                    <tr class="hover:bg-gray-50 transition duration-150">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-semibold text-gray-900">{{ $page->title }}</div>
                                            @if($page->meta_title)
                                                <div class="text-xs text-gray-500 mt-1">
                                                    <i class="fas fa-tag mr-1"></i>{{ Str::limit($page->meta_title, 40) }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-600 font-mono bg-gray-100 px-2 py-1 rounded">{{ $page->slug }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex flex-col space-y-1">
                                                @if($page->focus_keyword)
                                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded">
                                                        <i class="fas fa-bullseye mr-1"></i>{{ $page->focus_keyword }}
                                                    </span>
                                                @endif
                                                @if($page->seo_score !== null)
                                                    <div class="flex items-center">
                                                        <span class="text-xs text-gray-600 mr-2">Score:</span>
                                                        <div class="flex-1 bg-gray-200 rounded-full h-2 max-w-16">
                                                            <div class="bg-{{ $page->seo_score >= 70 ? 'green' : ($page->seo_score >= 50 ? 'yellow' : 'red') }}-500 h-2 rounded-full" style="width: {{ $page->seo_score }}%"></div>
                                                        </div>
                                                        <span class="text-xs font-semibold ml-2">{{ $page->seo_score }}</span>
                                                    </div>
                                                @endif
                                                @if($page->noindex || $page->nofollow)
                                                    <div class="flex space-x-1">
                                                        @if($page->noindex)
                                                            <span class="px-2 py-0.5 bg-red-100 text-red-800 text-xs rounded">
                                                                <i class="fas fa-ban"></i> Noindex
                                                            </span>
                                                        @endif
                                                        @if($page->nofollow)
                                                            <span class="px-2 py-0.5 bg-red-100 text-red-800 text-xs rounded">
                                                                <i class="fas fa-unlink"></i> Nofollow
                                                            </span>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($page->is_active)
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    <i class="fas fa-check-circle mr-1"></i>Active
                                                </span>
                                            @else
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                    <i class="fas fa-times-circle mr-1"></i>Inactive
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            <i class="far fa-calendar mr-2"></i>{{ $page->created_at->format('d/m/Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center space-x-3">
                                                <a href="{{ route('admin.pages.edit', $page) }}" class="text-blue-600 hover:text-blue-800 transition duration-200" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800 transition duration-200" 
                                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette page ?')" title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center">
                                            <div class="text-gray-400 mb-4">
                                                <i class="fas fa-file-alt text-6xl"></i>
                                            </div>
                                            <p class="text-gray-500 text-lg mb-2">Aucune page trouvée.</p>
                                            <a href="{{ route('admin.pages.create') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                                <i class="fas fa-plus mr-2"></i>Créer votre première page
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($pages->hasPages())
                        <div class="mt-6 px-6">
                            {{ $pages->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

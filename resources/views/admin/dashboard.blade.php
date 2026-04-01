<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tableau de bord
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 mb-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Bienvenue, {{ Auth::user()->name }} !</h3>
                <p class="text-gray-600">Gerez le contenu du site et les futurs modules internes depuis cette interface.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                                <i class="fas fa-file-alt text-blue-700"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Pages totales</p>
                                <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Page::count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                                <i class="fas fa-check-circle text-green-700"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Pages actives</p>
                                <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Page::where('is_active', true)->count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-purple-100 rounded-lg p-3">
                                <i class="fas fa-users text-purple-700"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Utilisateurs</p>
                                <p class="text-2xl font-bold text-gray-900">{{ \App\Models\User::count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200">
                <div class="p-8">
                    <h3 class="text-xl font-bold mb-6 text-gray-900">Actions rapides</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
                        <a href="{{ route('admin.internal-management.dashboard') }}" class="bg-gradient-to-br from-slate-800 to-slate-900 hover:from-slate-900 hover:to-black text-white p-6 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                            <div class="flex items-center mb-3">
                                <i class="fas fa-briefcase text-2xl mr-3"></i>
                                <h4 class="text-lg font-semibold">Gestion Interne</h4>
                            </div>
                            <p class="text-slate-200 text-sm">Piloter charges, revenus et reporting financier</p>
                        </a>
                        <a href="{{ route('admin.pages.edit-home') }}" class="bg-gradient-to-br from-orange-600 to-red-600 hover:from-orange-700 hover:to-red-700 text-white p-6 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                            <div class="flex items-center mb-3">
                                <i class="fas fa-home text-2xl mr-3"></i>
                                <h4 class="text-lg font-semibold">SEO Page d'accueil</h4>
                            </div>
                            <p class="text-orange-100 text-sm">Optimiser le SEO de la page d'accueil</p>
                        </a>
                        <a href="{{ route('admin.pages.index') }}" class="bg-blue-700 hover:bg-blue-800 text-white p-6 rounded-xl transition-colors">
                            <div class="flex items-center mb-3">
                                <i class="fas fa-file-alt text-2xl mr-3"></i>
                                <h4 class="text-lg font-semibold">Gerer les pages</h4>
                            </div>
                            <p class="text-blue-100 text-sm">Creer, modifier ou supprimer des pages</p>
                        </a>
                        <a href="{{ route('admin.pages.create') }}" class="bg-green-700 hover:bg-green-800 text-white p-6 rounded-xl transition-colors">
                            <div class="flex items-center mb-3">
                                <i class="fas fa-plus-circle text-2xl mr-3"></i>
                                <h4 class="text-lg font-semibold">Creer une page</h4>
                            </div>
                            <p class="text-green-100 text-sm">Ajouter une nouvelle page au site</p>
                        </a>
                        <div class="bg-gray-100 p-6 rounded-xl border border-gray-200">
                            <div class="flex items-center mb-3">
                                <i class="fas fa-chart-bar text-2xl mr-3 text-gray-600"></i>
                                <h4 class="text-lg font-semibold text-gray-900">Statistiques</h4>
                            </div>
                            <p class="text-gray-600 text-sm">Le dashboard financier detaille arrive en Phase 3.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

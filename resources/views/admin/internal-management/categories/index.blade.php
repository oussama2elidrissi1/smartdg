<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Categories financieres</h2>
                <p class="text-sm text-gray-500 mt-1">Gestion des categories de charges et de revenus.</p>
            </div>
            <a href="{{ route('admin.internal-management.categories.create') }}" class="inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-sm">Ajouter une categorie</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">{{ session('error') }}</div>@endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Nom ou slug" class="border border-gray-300 rounded-lg px-4 py-2 text-sm">
                    <select name="type" class="border border-gray-300 rounded-lg px-4 py-2 text-sm">
                        <option value="">Tous les types</option>
                        @foreach($types as $type)
                            <option value="{{ $type }}" @selected(($filters['type'] ?? '') === $type)>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                    <select name="active" class="border border-gray-300 rounded-lg px-4 py-2 text-sm">
                        <option value="">Tous les statuts</option>
                        <option value="1" @selected(($filters['active'] ?? '') === '1')>Actives</option>
                        <option value="0" @selected(($filters['active'] ?? '') === '0')>Inactives</option>
                    </select>
                    <div class="flex gap-3">
                        <button class="px-4 py-2 bg-gray-900 text-white rounded-lg text-sm font-semibold">Filtrer</button>
                        <a href="{{ route('admin.internal-management.categories.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700">Reinitialiser</a>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nom</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Utilisations</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Statut</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($categories as $category)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-gray-900">{{ $category->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $category->slug }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $category->type === 'expense' ? 'bg-red-50 text-red-700' : 'bg-emerald-50 text-emerald-700' }}">{{ ucfirst($category->type) }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $category->expenses_count + $category->revenues_count }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $category->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $category->is_active ? 'Active' : 'Inactive' }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="inline-flex items-center justify-end gap-4 whitespace-nowrap">
                                            <a href="{{ route('admin.internal-management.categories.edit', $category) }}" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">Modifier</a>
                                            <form method="POST" action="{{ route('admin.internal-management.categories.destroy', $category) }}" onsubmit="return confirm('Supprimer cette categorie ?');" class="inline-flex">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600 hover:text-red-800 text-sm font-semibold">Supprimer</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">Aucune categorie trouvee.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4">{{ $categories->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>


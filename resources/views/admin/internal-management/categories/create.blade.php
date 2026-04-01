<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nouvelle categorie financiere</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.internal-management.categories.store') }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 space-y-6">
                @csrf
                @include('admin.internal-management.categories._form')
                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.internal-management.categories.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700">Annuler</a>
                    <button class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

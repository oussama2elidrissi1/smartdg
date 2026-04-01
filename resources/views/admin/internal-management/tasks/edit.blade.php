<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Modifier la tache</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $task->title }}</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.internal-management.tasks.update', $task) }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 space-y-6">
                @csrf
                @method('PUT')
                @include('admin.internal-management.tasks._form')
                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.internal-management.tasks.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700">Annuler</a>
                    <button class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold">Mettre a jour</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

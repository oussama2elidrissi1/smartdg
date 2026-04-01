<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $task->title }}</h2>
                <p class="text-sm text-gray-500 mt-1">Detail de la tache interne</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.internal-management.tasks.edit', $task) }}" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold">Modifier</a>
                <a href="{{ route('admin.internal-management.tasks.index') }}" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700">Retour</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <p class="text-sm text-gray-500">Statut</p>
                    <span class="mt-3 inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $statusClasses[$task->status] ?? 'bg-slate-100 text-slate-700' }}">{{ $statuses[$task->status] ?? ucfirst($task->status) }}</span>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <p class="text-sm text-gray-500">Priorite</p>
                    <span class="mt-3 inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $priorityClasses[$task->priority] ?? 'bg-slate-100 text-slate-700' }}">{{ $priorities[$task->priority] ?? ucfirst($task->priority) }}</span>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <p class="text-sm text-gray-500">Avancement</p>
                    <p class="mt-3 text-2xl font-semibold text-slate-900">{{ $task->progress ?? 0 }}%</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500">Responsable</p>
                        <p class="font-semibold text-slate-900">{{ $task->assigned_to ?: 'Non renseigne' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Charge estimee</p>
                        <p class="font-semibold text-slate-900">{{ $task->estimated_days !== null ? number_format((float) $task->estimated_days, 1, ',', ' ') . ' j' : 'Non renseignee' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Date debut</p>
                        <p class="font-semibold text-slate-900">{{ optional($task->start_date)->format('d/m/Y') ?: 'Non renseignee' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Date fin</p>
                        <p class="font-semibold text-slate-900">{{ optional($task->due_date)->format('d/m/Y') ?: 'Non renseignee' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">ID source</p>
                        <p class="font-semibold text-slate-900">{{ $task->external_id ?: 'Non renseigne' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Creee par</p>
                        <p class="font-semibold text-slate-900">{{ $task->creator?->name ?: 'Import Excel / systeme' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <p class="text-sm text-gray-500">Description</p>
                <div class="mt-2 whitespace-pre-line text-slate-800">{{ $task->description ?: 'Aucune description.' }}</div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <p class="text-sm text-gray-500">Notes</p>
                <div class="mt-2 whitespace-pre-line text-slate-800">{{ $task->notes ?: 'Aucune note.' }}</div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <p class="text-sm text-gray-500">Source</p>
                <div class="mt-2 text-slate-800">
                    <p><span class="font-semibold">Fichier :</span> {{ $task->source_file ?: 'Non renseigne' }}</p>
                    <p class="mt-1"><span class="font-semibold">Feuille :</span> {{ $task->source_sheet ?: 'Non renseignee' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

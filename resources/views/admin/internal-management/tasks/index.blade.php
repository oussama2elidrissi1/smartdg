<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Taches</h2>
                <p class="text-sm text-gray-500 mt-1">Gestion des taches internes de l'entreprise.</p>
            </div>
            <a href="{{ route('admin.internal-management.tasks.create') }}" class="inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-sm">Ajouter une tache</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-6 gap-4">
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Titre, note ou responsable" class="border border-gray-300 rounded-lg px-4 py-2 text-sm">

                    <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 text-sm">
                        <option value="">Tous les statuts</option>
                        @foreach($statuses as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <select name="priority" class="border border-gray-300 rounded-lg px-4 py-2 text-sm">
                        <option value="">Toutes les priorites</option>
                        @foreach($priorities as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['priority'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="border border-gray-300 rounded-lg px-4 py-2 text-sm">
                    <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="border border-gray-300 rounded-lg px-4 py-2 text-sm">

                    <select name="assigned_to" class="border border-gray-300 rounded-lg px-4 py-2 text-sm">
                        <option value="">Tous les responsables</option>
                        @foreach($responsibles as $responsible)
                            <option value="{{ $responsible }}" @selected(($filters['assigned_to'] ?? '') === $responsible)>{{ $responsible }}</option>
                        @endforeach
                    </select>

                    <div class="md:col-span-3 xl:col-span-6 flex flex-wrap gap-3">
                        <button class="px-4 py-2 bg-gray-900 text-white rounded-lg text-sm font-semibold">Filtrer</button>
                        <a href="{{ route('admin.internal-management.tasks.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700">Reinitialiser</a>
                    </div>
                </form>

                <div class="mt-4 text-sm font-semibold text-gray-700">{{ $taskCount }} tache(s) dans la liste</div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tache</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Responsable</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Periode</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Statut</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Priorite</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Avancement</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($tasks as $task)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-gray-900">{{ $task->title }}</div>
                                        <div class="text-sm text-gray-500">{{ $task->source_sheet ?: 'Saisie manuelle' }} @if($task->estimated_days !== null) · {{ number_format((float) $task->estimated_days, 1, ',', ' ') }} j @endif</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ $task->assigned_to ?: 'Non renseigne' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        <div>Debut : {{ optional($task->start_date)->format('d/m/Y') ?: 'N/A' }}</div>
                                        <div>Fin : {{ optional($task->due_date)->format('d/m/Y') ?: 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusClasses[$task->status] ?? 'bg-slate-100 text-slate-700' }}">{{ $statuses[$task->status] ?? ucfirst($task->status) }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $priorityClasses[$task->priority] ?? 'bg-slate-100 text-slate-700' }}">{{ $priorities[$task->priority] ?? ucfirst($task->priority) }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="w-28">
                                            <div class="mb-1 text-sm font-semibold text-slate-900">{{ $task->progress ?? 0 }}%</div>
                                            <div class="h-2 rounded-full bg-slate-100">
                                                <div class="h-2 rounded-full bg-blue-600" style="width: {{ min(100, max(0, (int) ($task->progress ?? 0))) }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="inline-flex items-center justify-end gap-4 whitespace-nowrap">
                                            <a href="{{ route('admin.internal-management.tasks.show', $task) }}" class="text-slate-700 hover:text-slate-900 text-sm font-semibold">Voir</a>
                                            <a href="{{ route('admin.internal-management.tasks.edit', $task) }}" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">Modifier</a>
                                            <form method="POST" action="{{ route('admin.internal-management.tasks.destroy', $task) }}" onsubmit="return confirm('Supprimer cette tache ?');" class="inline-flex">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600 hover:text-red-800 text-sm font-semibold">Supprimer</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">Aucune tache trouvee.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4">{{ $tasks->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>

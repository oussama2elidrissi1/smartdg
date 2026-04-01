@php
    $statusOptions = $statuses ?? [];
    $priorityOptions = $priorities ?? [];
@endphp

<div class="grid grid-cols-1 gap-6 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-semibold text-gray-700">Titre</label>
        <input type="text" name="title" value="{{ old('title', $task->title) }}" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm" required>
        @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-semibold text-gray-700">Description</label>
        <textarea name="description" rows="4" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">{{ old('description', $task->description) }}</textarea>
        @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-gray-700">Statut</label>
        <select name="status" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm" required>
            @foreach($statusOptions as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $task->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-gray-700">Priorite</label>
        <select name="priority" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm" required>
            @foreach($priorityOptions as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', $task->priority) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('priority')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-gray-700">Date debut</label>
        <input type="date" name="start_date" value="{{ old('start_date', optional($task->start_date)->format('Y-m-d')) }}" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
        @error('start_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-gray-700">Date fin / echeance</label>
        <input type="date" name="due_date" value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
        @error('due_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-gray-700">Responsable</label>
        <input type="text" name="assigned_to" value="{{ old('assigned_to', $task->assigned_to) }}" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
        @error('assigned_to')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-gray-700">Charge estimee (jours)</label>
        <input type="number" name="estimated_days" value="{{ old('estimated_days', $task->estimated_days) }}" step="0.1" min="0" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
        @error('estimated_days')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-semibold text-gray-700">Avancement (%)</label>
        <input type="number" name="progress" value="{{ old('progress', $task->progress) }}" min="0" max="100" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">
        @error('progress')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-semibold text-gray-700">Notes</label>
        <textarea name="notes" rows="5" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm">{{ old('notes', $task->notes) }}</textarea>
        @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    @if($task->exists && ($task->source_sheet || $task->source_file))
        <div class="md:col-span-2 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
            <p><span class="font-semibold text-slate-900">Source Excel :</span> {{ $task->source_file ?: 'Non renseignee' }}</p>
            <p class="mt-1"><span class="font-semibold text-slate-900">Feuille :</span> {{ $task->source_sheet ?: 'Non renseignee' }}</p>
        </div>
    @endif
</div>

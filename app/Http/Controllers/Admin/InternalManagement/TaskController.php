<?php

namespace App\Http\Controllers\Admin\InternalManagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\InternalManagement\UpsertTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'status', 'priority', 'date_from', 'date_to', 'assigned_to']);

        $tasksQuery = Task::query()
            ->with('creator')
            ->when(! empty($filters['search']), function ($query) use ($filters) {
                $term = '%' . trim((string) $filters['search']) . '%';

                $query->where(function ($subQuery) use ($term) {
                    $subQuery
                        ->where('title', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere('notes', 'like', $term)
                        ->orWhere('external_id', 'like', $term)
                        ->orWhere('assigned_to', 'like', $term);
                });
            })
            ->when(! empty($filters['status']), fn ($query) => $query->where('status', $filters['status']))
            ->when(! empty($filters['priority']), fn ($query) => $query->where('priority', $filters['priority']))
            ->when(! empty($filters['assigned_to']), fn ($query) => $query->where('assigned_to', $filters['assigned_to']))
            ->when(! empty($filters['date_from']), fn ($query) => $query->whereDate('start_date', '>=', $filters['date_from']))
            ->when(! empty($filters['date_to']), fn ($query) => $query->whereDate('due_date', '<=', $filters['date_to']))
            ->orderByRaw("case when due_date is null then 1 else 0 end")
            ->orderBy('due_date')
            ->latest('id');

        return view('admin.internal-management.tasks.index', [
            'tasks' => $tasksQuery->paginate(12)->withQueryString(),
            'filters' => $filters,
            'statuses' => Task::statusLabels(),
            'priorities' => Task::priorityLabels(),
            'statusClasses' => Task::statusBadgeClasses(),
            'priorityClasses' => Task::priorityBadgeClasses(),
            'responsibles' => Task::query()
                ->whereNotNull('assigned_to')
                ->where('assigned_to', '!=', '')
                ->orderBy('assigned_to')
                ->distinct()
                ->pluck('assigned_to'),
            'taskCount' => (clone $tasksQuery)->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.internal-management.tasks.create', [
            'task' => new Task([
                'status' => Task::STATUS_TODO,
                'priority' => Task::PRIORITY_MEDIUM,
                'progress' => 0,
                'start_date' => now()->toDateString(),
            ]),
            'statuses' => Task::statusLabels(),
            'priorities' => Task::priorityLabels(),
        ]);
    }

    public function store(UpsertTaskRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['created_by'] = $request->user()->id;
        $validated['progress'] = $validated['progress'] ?? $this->defaultProgressFor($validated['status']);

        Task::create($validated);

        return redirect()
            ->route('admin.internal-management.tasks.index')
            ->with('success', 'Tache creee avec succes.');
    }

    public function show(Task $task): View
    {
        return view('admin.internal-management.tasks.show', [
            'task' => $task->load('creator'),
            'statuses' => Task::statusLabels(),
            'priorities' => Task::priorityLabels(),
            'statusClasses' => Task::statusBadgeClasses(),
            'priorityClasses' => Task::priorityBadgeClasses(),
        ]);
    }

    public function edit(Task $task): View
    {
        return view('admin.internal-management.tasks.edit', [
            'task' => $task,
            'statuses' => Task::statusLabels(),
            'priorities' => Task::priorityLabels(),
        ]);
    }

    public function update(UpsertTaskRequest $request, Task $task): RedirectResponse
    {
        $validated = $request->validated();
        $validated['progress'] = $validated['progress'] ?? $this->defaultProgressFor($validated['status']);
        $task->update($validated);

        return redirect()
            ->route('admin.internal-management.tasks.index')
            ->with('success', 'Tache mise a jour avec succes.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()
            ->route('admin.internal-management.tasks.index')
            ->with('success', 'Tache supprimee avec succes.');
    }

    protected function defaultProgressFor(string $status): int
    {
        return match ($status) {
            Task::STATUS_DONE => 100,
            Task::STATUS_IN_PROGRESS => 50,
            default => 0,
        };
    }
}

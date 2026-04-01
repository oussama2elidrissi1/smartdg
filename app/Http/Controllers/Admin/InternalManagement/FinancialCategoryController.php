<?php

namespace App\Http\Controllers\Admin\InternalManagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\InternalManagement\UpsertFinancialCategoryRequest;
use App\Models\FinancialCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FinancialCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = FinancialCategory::query()
            ->with('creator')
            ->withCount(['expenses', 'revenues'])
            ->when($request->filled('search'), function ($builder) use ($request) {
                $builder->where(function ($subQuery) use ($request) {
                    $subQuery
                        ->where('name', 'like', '%' . $request->string('search')->trim() . '%')
                        ->orWhere('slug', 'like', '%' . $request->string('search')->trim() . '%');
                });
            })
            ->when($request->filled('type'), fn ($builder) => $builder->where('type', $request->string('type')))
            ->when($request->filled('active'), function ($builder) use ($request) {
                $builder->where('is_active', $request->string('active') === '1');
            })
            ->orderBy('type')
            ->orderBy('name');

        $categories = $query->paginate(12)->withQueryString();

        return view('admin.internal-management.categories.index', [
            'categories' => $categories,
            'types' => FinancialCategory::types(),
            'filters' => $request->only(['search', 'type', 'active']),
        ]);
    }

    public function create(): View
    {
        return view('admin.internal-management.categories.create', [
            'category' => new FinancialCategory(['is_active' => true]),
            'types' => FinancialCategory::types(),
        ]);
    }

    public function store(UpsertFinancialCategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['slug'] = Str::slug($validated['slug'] ?: $validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['created_by'] = $request->user()->id;

        FinancialCategory::create($validated);

        return redirect()
            ->route('admin.internal-management.categories.index')
            ->with('success', 'Categorie creee avec succes.');
    }

    public function edit(FinancialCategory $category): View
    {
        return view('admin.internal-management.categories.edit', [
            'category' => $category,
            'types' => FinancialCategory::types(),
        ]);
    }

    public function update(UpsertFinancialCategoryRequest $request, FinancialCategory $category): RedirectResponse
    {
        $validated = $request->validated();
        $validated['slug'] = Str::slug($validated['slug'] ?: $validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        $category->update($validated);

        return redirect()
            ->route('admin.internal-management.categories.index')
            ->with('success', 'Categorie mise a jour avec succes.');
    }

    public function destroy(FinancialCategory $category): RedirectResponse
    {
        if ($category->expenses()->exists() || $category->revenues()->exists()) {
            return back()->with('error', 'Impossible de supprimer une categorie deja utilisee.');
        }

        $category->delete();

        return redirect()
            ->route('admin.internal-management.categories.index')
            ->with('success', 'Categorie supprimee avec succes.');
    }
}

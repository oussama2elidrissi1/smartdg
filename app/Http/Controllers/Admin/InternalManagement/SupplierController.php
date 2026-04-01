<?php

namespace App\Http\Controllers\Admin\InternalManagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\InternalManagement\UpsertSupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(Request $request): View
    {
        $query = Supplier::query()
            ->withSum('expenses as expenses_total', 'amount')
            ->when($request->filled('search'), function ($builder) use ($request) {
                $term = '%' . $request->string('search')->trim() . '%';
                $builder->where(function ($subQuery) use ($term) {
                    $subQuery
                        ->where('name', 'like', $term)
                        ->orWhere('company', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('phone', 'like', $term);
                });
            })
            ->when($request->filled('active'), function ($builder) use ($request) {
                $builder->where('is_active', $request->string('active') === '1');
            })
            ->orderBy('name');

        return view('admin.internal-management.suppliers.index', [
            'suppliers' => $query->paginate(12)->withQueryString(),
            'filters' => $request->only(['search', 'active']),
        ]);
    }

    public function create(): View
    {
        return view('admin.internal-management.suppliers.create', [
            'supplier' => new Supplier(['is_active' => true]),
        ]);
    }

    public function store(UpsertSupplierRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['created_by'] = $request->user()->id;

        Supplier::create($validated);

        return redirect()
            ->route('admin.internal-management.suppliers.index')
            ->with('success', 'Fournisseur cree avec succes.');
    }

    public function show(Supplier $supplier): View
    {
        $expenses = $supplier->expenses()->with(['category', 'paymentMethod'])->latest('expense_date')->paginate(10);

        return view('admin.internal-management.suppliers.show', compact('supplier', 'expenses'));
    }

    public function edit(Supplier $supplier): View
    {
        return view('admin.internal-management.suppliers.edit', compact('supplier'));
    }

    public function update(UpsertSupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active');

        $supplier->update($validated);

        return redirect()
            ->route('admin.internal-management.suppliers.index')
            ->with('success', 'Fournisseur mis a jour avec succes.');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        if ($supplier->expenses()->exists()) {
            return back()->with('error', 'Impossible de supprimer un fournisseur lie a des charges.');
        }

        $supplier->delete();

        return redirect()
            ->route('admin.internal-management.suppliers.index')
            ->with('success', 'Fournisseur supprime avec succes.');
    }
}

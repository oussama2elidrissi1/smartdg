<?php

namespace App\Http\Controllers\Admin\InternalManagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\InternalManagement\UpsertPaymentMethodRequest;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    public function index(Request $request): View
    {
        $query = PaymentMethod::query()
            ->withCount(['expenses', 'revenues'])
            ->when($request->filled('search'), function ($builder) use ($request) {
                $builder->where(function ($subQuery) use ($request) {
                    $subQuery
                        ->where('name', 'like', '%' . $request->string('search')->trim() . '%')
                        ->orWhere('slug', 'like', '%' . $request->string('search')->trim() . '%');
                });
            })
            ->when($request->filled('active'), function ($builder) use ($request) {
                $builder->where('is_active', $request->string('active') === '1');
            })
            ->orderBy('name');

        return view('admin.internal-management.payment-methods.index', [
            'paymentMethods' => $query->paginate(12)->withQueryString(),
            'filters' => $request->only(['search', 'active']),
        ]);
    }

    public function create(): View
    {
        return view('admin.internal-management.payment-methods.create', [
            'paymentMethod' => new PaymentMethod(['is_active' => true]),
        ]);
    }

    public function store(UpsertPaymentMethodRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['slug'] = Str::slug($validated['slug'] ?: $validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);

        PaymentMethod::create($validated);

        return redirect()
            ->route('admin.internal-management.payment-methods.index')
            ->with('success', 'Mode de paiement cree avec succes.');
    }

    public function edit(PaymentMethod $paymentMethod): View
    {
        return view('admin.internal-management.payment-methods.edit', compact('paymentMethod'));
    }

    public function update(UpsertPaymentMethodRequest $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        $validated = $request->validated();
        $validated['slug'] = Str::slug($validated['slug'] ?: $validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        $paymentMethod->update($validated);

        return redirect()
            ->route('admin.internal-management.payment-methods.index')
            ->with('success', 'Mode de paiement mis a jour avec succes.');
    }

    public function destroy(PaymentMethod $paymentMethod): RedirectResponse
    {
        if ($paymentMethod->expenses()->exists() || $paymentMethod->revenues()->exists()) {
            return back()->with('error', 'Impossible de supprimer un mode de paiement deja utilise.');
        }

        $paymentMethod->delete();

        return redirect()
            ->route('admin.internal-management.payment-methods.index')
            ->with('success', 'Mode de paiement supprime avec succes.');
    }
}

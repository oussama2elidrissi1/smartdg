<?php

namespace App\Http\Controllers\Admin\InternalManagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\InternalManagement\UpsertClientRequest;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $query = Client::query()
            ->withSum('revenues as revenues_total', 'amount')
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

        return view('admin.internal-management.clients.index', [
            'clients' => $query->paginate(12)->withQueryString(),
            'filters' => $request->only(['search', 'active']),
        ]);
    }

    public function create(): View
    {
        return view('admin.internal-management.clients.create', [
            'client' => new Client(['is_active' => true]),
        ]);
    }

    public function store(UpsertClientRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['created_by'] = $request->user()->id;

        Client::create($validated);

        return redirect()
            ->route('admin.internal-management.clients.index')
            ->with('success', 'Client cree avec succes.');
    }

    public function show(Client $client): View
    {
        $revenues = $client->revenues()->with(['category', 'paymentMethod'])->latest('revenue_date')->paginate(10);

        return view('admin.internal-management.clients.show', compact('client', 'revenues'));
    }

    public function edit(Client $client): View
    {
        return view('admin.internal-management.clients.edit', compact('client'));
    }

    public function update(UpsertClientRequest $request, Client $client): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active');

        $client->update($validated);

        return redirect()
            ->route('admin.internal-management.clients.index')
            ->with('success', 'Client mis a jour avec succes.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        if ($client->revenues()->exists()) {
            return back()->with('error', 'Impossible de supprimer un client lie a des revenus.');
        }

        $client->delete();

        return redirect()
            ->route('admin.internal-management.clients.index')
            ->with('success', 'Client supprime avec succes.');
    }
}

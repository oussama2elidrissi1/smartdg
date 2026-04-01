<?php

namespace App\Http\Controllers\Admin\InternalManagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\InternalManagement\UpsertRevenueRequest;
use App\Models\Client;
use App\Models\FinancialCategory;
use App\Models\PaymentMethod;
use App\Models\Revenue;
use App\Services\InternalManagement\FinancialRecordQueryService;
use App\Services\InternalManagement\ReferenceGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RevenueController extends Controller
{
    public function __construct(
        protected ReferenceGeneratorService $referenceGeneratorService,
        protected FinancialRecordQueryService $financialRecordQueryService
    ) {
    }

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'status', 'financial_category_id', 'client_id', 'payment_method_id', 'date_from', 'date_to']);
        $query = $this->financialRecordQueryService->revenueQuery($filters);

        return view('admin.internal-management.revenues.index', [
            'revenues' => $query->paginate(12)->withQueryString(),
            'filters' => $filters,
            'filteredTotal' => (clone $query)->sum('amount'),
            'categories' => FinancialCategory::where('type', FinancialCategory::TYPE_REVENUE)->where('is_active', true)->orderBy('name')->get(),
            'clients' => Client::where('is_active', true)->orderBy('name')->get(),
            'paymentMethods' => PaymentMethod::where('is_active', true)->orderBy('name')->get(),
            'statuses' => Revenue::statuses(),
        ]);
    }

    public function exportExcel(Request $request): Response
    {
        $filters = $request->only(['search', 'status', 'financial_category_id', 'client_id', 'payment_method_id', 'date_from', 'date_to']);
        $revenues = $this->financialRecordQueryService->revenueQuery($filters)->get();

        return response()
            ->view('admin.internal-management.revenues.exports.excel', [
                'revenues' => $revenues,
                'filters' => $filters,
            ])
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="revenus-' . now()->format('Ymd-His') . '.xls"');
    }

    public function print(Request $request): View
    {
        $filters = $request->only(['search', 'status', 'financial_category_id', 'client_id', 'payment_method_id', 'date_from', 'date_to']);

        return view('admin.internal-management.revenues.exports.print', [
            'revenues' => $this->financialRecordQueryService->revenueQuery($filters)->get(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.internal-management.revenues.create', [
            'revenue' => new Revenue([
                'status' => Revenue::STATUS_DRAFT,
                'revenue_date' => now()->toDateString(),
            ]),
            'categories' => FinancialCategory::where('type', FinancialCategory::TYPE_REVENUE)->where('is_active', true)->orderBy('name')->get(),
            'clients' => Client::where('is_active', true)->orderBy('name')->get(),
            'paymentMethods' => PaymentMethod::where('is_active', true)->orderBy('name')->get(),
            'statuses' => Revenue::statuses(),
            'generatedReference' => $this->referenceGeneratorService->generateFor(Revenue::class),
        ]);
    }

    public function store(UpsertRevenueRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['reference'] = $this->referenceGeneratorService->generateFor(Revenue::class);
        $validated['created_by'] = $request->user()->id;
        $validated['attachment_path'] = $request->file('attachment')?->store('internal-management/revenues', 'public');

        Revenue::create($validated);

        return redirect()
            ->route('admin.internal-management.revenues.index')
            ->with('success', 'Revenu cree avec succes.');
    }

    public function edit(Revenue $revenue): View
    {
        return view('admin.internal-management.revenues.edit', [
            'revenue' => $revenue,
            'categories' => FinancialCategory::where('type', FinancialCategory::TYPE_REVENUE)->where('is_active', true)->orderBy('name')->get(),
            'clients' => Client::where('is_active', true)->orderBy('name')->get(),
            'paymentMethods' => PaymentMethod::where('is_active', true)->orderBy('name')->get(),
            'statuses' => Revenue::statuses(),
            'generatedReference' => $revenue->reference,
        ]);
    }

    public function update(UpsertRevenueRequest $request, Revenue $revenue): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->boolean('remove_attachment') && $revenue->attachment_path) {
            Storage::disk('public')->delete($revenue->attachment_path);
            $validated['attachment_path'] = null;
        }

        if ($request->hasFile('attachment')) {
            if ($revenue->attachment_path) {
                Storage::disk('public')->delete($revenue->attachment_path);
            }

            $validated['attachment_path'] = $request->file('attachment')->store('internal-management/revenues', 'public');
        }

        $revenue->update($validated);

        return redirect()
            ->route('admin.internal-management.revenues.index')
            ->with('success', 'Revenu mis a jour avec succes.');
    }

    public function destroy(Revenue $revenue): RedirectResponse
    {
        if ($revenue->attachment_path) {
            Storage::disk('public')->delete($revenue->attachment_path);
        }

        $revenue->delete();

        return redirect()
            ->route('admin.internal-management.revenues.index')
            ->with('success', 'Revenu supprime avec succes.');
    }
}

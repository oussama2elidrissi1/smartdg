<?php

namespace App\Http\Controllers\Admin\InternalManagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\InternalManagement\UpsertExpenseRequest;
use App\Models\Expense;
use App\Models\FinancialCategory;
use App\Models\PaymentMethod;
use App\Models\Supplier;
use App\Services\InternalManagement\FinancialRecordQueryService;
use App\Services\InternalManagement\ReferenceGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function __construct(
        protected ReferenceGeneratorService $referenceGeneratorService,
        protected FinancialRecordQueryService $financialRecordQueryService
    ) {
    }

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'status', 'financial_category_id', 'supplier_id', 'payment_method_id', 'date_from', 'date_to']);
        $query = $this->financialRecordQueryService->expenseQuery($filters);

        return view('admin.internal-management.expenses.index', [
            'expenses' => $query->paginate(12)->withQueryString(),
            'filters' => $filters,
            'filteredTotal' => (clone $query)->sum('amount'),
            'categories' => FinancialCategory::where('type', FinancialCategory::TYPE_EXPENSE)->where('is_active', true)->orderBy('name')->get(),
            'suppliers' => Supplier::where('is_active', true)->orderBy('name')->get(),
            'paymentMethods' => PaymentMethod::where('is_active', true)->orderBy('name')->get(),
            'statuses' => Expense::statuses(),
        ]);
    }

    public function exportExcel(Request $request): Response
    {
        $filters = $request->only(['search', 'status', 'financial_category_id', 'supplier_id', 'payment_method_id', 'date_from', 'date_to']);
        $expenses = $this->financialRecordQueryService->expenseQuery($filters)->get();

        return response()
            ->view('admin.internal-management.expenses.exports.excel', [
                'expenses' => $expenses,
                'filters' => $filters,
            ])
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="charges-' . now()->format('Ymd-His') . '.xls"');
    }

    public function print(Request $request): View
    {
        $filters = $request->only(['search', 'status', 'financial_category_id', 'supplier_id', 'payment_method_id', 'date_from', 'date_to']);

        return view('admin.internal-management.expenses.exports.print', [
            'expenses' => $this->financialRecordQueryService->expenseQuery($filters)->get(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.internal-management.expenses.create', [
            'expense' => new Expense([
                'status' => Expense::STATUS_DRAFT,
                'expense_date' => now()->toDateString(),
            ]),
            'categories' => FinancialCategory::where('type', FinancialCategory::TYPE_EXPENSE)->where('is_active', true)->orderBy('name')->get(),
            'suppliers' => Supplier::where('is_active', true)->orderBy('name')->get(),
            'paymentMethods' => PaymentMethod::where('is_active', true)->orderBy('name')->get(),
            'statuses' => Expense::statuses(),
            'generatedReference' => $this->referenceGeneratorService->generateFor(Expense::class),
        ]);
    }

    public function store(UpsertExpenseRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['reference'] = $this->referenceGeneratorService->generateFor(Expense::class);
        $validated['created_by'] = $request->user()->id;
        $validated['attachment_path'] = $request->file('attachment')?->store('internal-management/expenses', 'public');

        Expense::create($validated);

        return redirect()
            ->route('admin.internal-management.expenses.index')
            ->with('success', 'Charge creee avec succes.');
    }

    public function edit(Expense $expense): View
    {
        return view('admin.internal-management.expenses.edit', [
            'expense' => $expense,
            'categories' => FinancialCategory::where('type', FinancialCategory::TYPE_EXPENSE)->where('is_active', true)->orderBy('name')->get(),
            'suppliers' => Supplier::where('is_active', true)->orderBy('name')->get(),
            'paymentMethods' => PaymentMethod::where('is_active', true)->orderBy('name')->get(),
            'statuses' => Expense::statuses(),
            'generatedReference' => $expense->reference,
        ]);
    }

    public function update(UpsertExpenseRequest $request, Expense $expense): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->boolean('remove_attachment') && $expense->attachment_path) {
            Storage::disk('public')->delete($expense->attachment_path);
            $validated['attachment_path'] = null;
        }

        if ($request->hasFile('attachment')) {
            if ($expense->attachment_path) {
                Storage::disk('public')->delete($expense->attachment_path);
            }

            $validated['attachment_path'] = $request->file('attachment')->store('internal-management/expenses', 'public');
        }

        $expense->update($validated);

        return redirect()
            ->route('admin.internal-management.expenses.index')
            ->with('success', 'Charge mise a jour avec succes.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        if ($expense->attachment_path) {
            Storage::disk('public')->delete($expense->attachment_path);
        }

        $expense->delete();

        return redirect()
            ->route('admin.internal-management.expenses.index')
            ->with('success', 'Charge supprimee avec succes.');
    }
}

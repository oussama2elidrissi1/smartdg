<?php

namespace App\Services\InternalManagement;

use App\Models\Expense;
use App\Models\Revenue;
use Illuminate\Database\Eloquent\Builder;

class FinancialRecordQueryService
{
    public function expenseQuery(array $filters = []): Builder
    {
        return Expense::query()
            ->with(['category', 'paymentMethod', 'supplier', 'creator'])
            ->when(! empty($filters['search']), function (Builder $builder) use ($filters) {
                $term = '%' . trim((string) $filters['search']) . '%';
                $builder->where(function (Builder $subQuery) use ($term) {
                    $subQuery
                        ->where('reference', 'like', $term)
                        ->orWhere('title', 'like', $term);
                });
            })
            ->when(! empty($filters['status']), fn (Builder $builder) => $builder->where('status', $filters['status']))
            ->when(! empty($filters['financial_category_id']), fn (Builder $builder) => $builder->where('financial_category_id', (int) $filters['financial_category_id']))
            ->when(! empty($filters['supplier_id']), fn (Builder $builder) => $builder->where('supplier_id', (int) $filters['supplier_id']))
            ->when(! empty($filters['payment_method_id']), fn (Builder $builder) => $builder->where('payment_method_id', (int) $filters['payment_method_id']))
            ->when(! empty($filters['date_from']), fn (Builder $builder) => $builder->whereDate('expense_date', '>=', $filters['date_from']))
            ->when(! empty($filters['date_to']), fn (Builder $builder) => $builder->whereDate('expense_date', '<=', $filters['date_to']))
            ->latest('expense_date');
    }

    public function revenueQuery(array $filters = []): Builder
    {
        return Revenue::query()
            ->with(['category', 'paymentMethod', 'client', 'creator'])
            ->when(! empty($filters['search']), function (Builder $builder) use ($filters) {
                $term = '%' . trim((string) $filters['search']) . '%';
                $builder->where(function (Builder $subQuery) use ($term) {
                    $subQuery
                        ->where('reference', 'like', $term)
                        ->orWhere('title', 'like', $term);
                });
            })
            ->when(! empty($filters['status']), fn (Builder $builder) => $builder->where('status', $filters['status']))
            ->when(! empty($filters['financial_category_id']), fn (Builder $builder) => $builder->where('financial_category_id', (int) $filters['financial_category_id']))
            ->when(! empty($filters['client_id']), fn (Builder $builder) => $builder->where('client_id', (int) $filters['client_id']))
            ->when(! empty($filters['payment_method_id']), fn (Builder $builder) => $builder->where('payment_method_id', (int) $filters['payment_method_id']))
            ->when(! empty($filters['date_from']), fn (Builder $builder) => $builder->whereDate('revenue_date', '>=', $filters['date_from']))
            ->when(! empty($filters['date_to']), fn (Builder $builder) => $builder->whereDate('revenue_date', '<=', $filters['date_to']))
            ->latest('revenue_date');
    }
}

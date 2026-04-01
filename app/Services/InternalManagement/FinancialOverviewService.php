<?php

namespace App\Services\InternalManagement;

use App\Models\Client;
use App\Models\Expense;
use App\Models\FinancialCategory;
use App\Models\PaymentMethod;
use App\Models\Revenue;
use App\Models\Supplier;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class FinancialOverviewService
{
    public function getDashboardSummary(
        string $period = 'month',
        ?string $dateFrom = null,
        ?string $dateTo = null
    ): array {
        [$startDate, $endDate, $label, $groupBy] = $this->resolvePeriod($period, $dateFrom, $dateTo);

        $monthlyStart = Carbon::now()->startOfMonth();
        $monthlyEnd = Carbon::now()->endOfMonth();
        $yearlyStart = Carbon::now()->startOfYear();
        $yearlyEnd = Carbon::now()->endOfYear();

        $periodExpenses = $this->sumExpenses($startDate, $endDate);
        $periodRevenues = $this->sumRevenues($startDate, $endDate);
        $periodOperations = $this->countOperations($startDate, $endDate);

        $monthlyExpenses = $this->sumExpenses($monthlyStart, $monthlyEnd);
        $monthlyRevenues = $this->sumRevenues($monthlyStart, $monthlyEnd);
        $yearlyExpenses = $this->sumExpenses($yearlyStart, $yearlyEnd);
        $yearlyRevenues = $this->sumRevenues($yearlyStart, $yearlyEnd);

        return [
            'period' => [
                'key' => $period,
                'label' => $label,
                'start' => $startDate,
                'end' => $endDate,
                'group_by' => $groupBy,
                'is_custom' => $dateFrom !== null || $dateTo !== null,
            ],
            'totals' => [
                'period_expenses' => $periodExpenses,
                'period_revenues' => $periodRevenues,
                'period_net' => $periodRevenues - $periodExpenses,
                'period_operations' => $periodOperations,
                'monthly_expenses' => $monthlyExpenses,
                'monthly_revenues' => $monthlyRevenues,
                'monthly_net' => $monthlyRevenues - $monthlyExpenses,
                'yearly_expenses' => $yearlyExpenses,
                'yearly_revenues' => $yearlyRevenues,
                'yearly_net' => $yearlyRevenues - $yearlyExpenses,
            ],
            'counts' => [
                'expenses' => Expense::count(),
                'revenues' => Revenue::count(),
                'active_categories' => FinancialCategory::query()->where('is_active', true)->count(),
                'expense_categories' => FinancialCategory::query()
                    ->where('is_active', true)
                    ->where('type', FinancialCategory::TYPE_EXPENSE)
                    ->count(),
                'revenue_categories' => FinancialCategory::query()
                    ->where('is_active', true)
                    ->where('type', FinancialCategory::TYPE_REVENUE)
                    ->count(),
                'active_payment_methods' => PaymentMethod::query()->where('is_active', true)->count(),
                'used_payment_methods' => $this->usedPaymentMethodsCount(),
                'clients' => Client::count(),
                'active_clients' => Client::query()->where('is_active', true)->count(),
                'suppliers' => Supplier::count(),
                'active_suppliers' => Supplier::query()->where('is_active', true)->count(),
                'draft_operations' => $this->countByStatuses($startDate, $endDate, ['draft']),
                'cancelled_operations' => $this->countByStatuses($startDate, $endDate, ['cancelled']),
            ],
            'recent_expenses' => Expense::query()
                ->with(['category', 'paymentMethod', 'supplier', 'creator'])
                ->latest('expense_date')
                ->limit(6)
                ->get(),
            'recent_revenues' => Revenue::query()
                ->with(['category', 'paymentMethod', 'client', 'creator'])
                ->latest('revenue_date')
                ->limit(6)
                ->get(),
            'period_expenses_list' => Expense::query()
                ->with(['category', 'paymentMethod', 'supplier', 'creator'])
                ->whereBetween('expense_date', [$startDate->toDateString(), $endDate->toDateString()])
                ->latest('expense_date')
                ->limit(10)
                ->get(),
            'period_revenues_list' => Revenue::query()
                ->with(['category', 'paymentMethod', 'client', 'creator'])
                ->whereBetween('revenue_date', [$startDate->toDateString(), $endDate->toDateString()])
                ->latest('revenue_date')
                ->limit(10)
                ->get(),
            'status_breakdown' => [
                'expenses' => $this->statusBreakdown(Expense::query(), 'expense_date', $startDate, $endDate),
                'revenues' => $this->statusBreakdown(Revenue::query(), 'revenue_date', $startDate, $endDate),
                'combined' => $this->combinedStatusBreakdown($startDate, $endDate),
            ],
            'category_breakdown' => $this->buildCategoryBreakdown($startDate, $endDate),
            'charts' => [
                'trend' => $this->buildTrendSeries($startDate, $endDate, $groupBy),
                'categories' => $this->buildCategoryDistribution($startDate, $endDate),
                'statuses' => $this->buildStatusDistribution($startDate, $endDate),
            ],
            'insights' => $this->buildInsights($startDate, $endDate),
        ];
    }

    protected function sumExpenses(Carbon $startDate, Carbon $endDate): float
    {
        return (float) Expense::query()
            ->whereBetween('expense_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->where('status', Expense::STATUS_PAID)
            ->sum('amount');
    }

    protected function sumRevenues(Carbon $startDate, Carbon $endDate): float
    {
        return (float) Revenue::query()
            ->whereBetween('revenue_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->where('status', Revenue::STATUS_RECEIVED)
            ->sum('amount');
    }

    protected function countOperations(Carbon $startDate, Carbon $endDate): int
    {
        $expenses = Expense::query()
            ->whereBetween('expense_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->count();

        $revenues = Revenue::query()
            ->whereBetween('revenue_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->count();

        return $expenses + $revenues;
    }

    protected function countByStatuses(Carbon $startDate, Carbon $endDate, array $statuses): int
    {
        $expenses = Expense::query()
            ->whereBetween('expense_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->whereIn('status', $statuses)
            ->count();

        $revenues = Revenue::query()
            ->whereBetween('revenue_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->whereIn('status', $statuses)
            ->count();

        return $expenses + $revenues;
    }

    protected function statusBreakdown(Builder $query, string $dateColumn, Carbon $startDate, Carbon $endDate): Collection
    {
        return $query
            ->selectRaw('status, count(*) as total')
            ->whereBetween($dateColumn, [$startDate->toDateString(), $endDate->toDateString()])
            ->groupBy('status')
            ->pluck('total', 'status');
    }

    protected function combinedStatusBreakdown(Carbon $startDate, Carbon $endDate): array
    {
        $statuses = ['draft', 'paid', 'received', 'cancelled'];
        $result = [];

        foreach ($statuses as $status) {
            $expenseCount = Expense::query()
                ->whereBetween('expense_date', [$startDate->toDateString(), $endDate->toDateString()])
                ->where('status', $status)
                ->count();

            $revenueCount = Revenue::query()
                ->whereBetween('revenue_date', [$startDate->toDateString(), $endDate->toDateString()])
                ->where('status', $status)
                ->count();

            $total = $expenseCount + $revenueCount;

            if ($total > 0) {
                $result[$status] = $total;
            }
        }

        return $result;
    }

    protected function buildTrendSeries(Carbon $startDate, Carbon $endDate, string $groupBy): array
    {
        $labels = [];
        $expenses = [];
        $revenues = [];

        if ($groupBy === 'month') {
            $period = CarbonPeriod::create($startDate->copy()->startOfMonth(), '1 month', $endDate->copy()->startOfMonth());

            foreach ($period as $point) {
                $label = $point->translatedFormat('M Y');
                $bucketStart = $point->copy()->startOfMonth();
                $bucketEnd = $point->copy()->endOfMonth();
                $labels[] = $label;
                $expenses[] = $this->sumExpenses($bucketStart, $bucketEnd);
                $revenues[] = $this->sumRevenues($bucketStart, $bucketEnd);
            }
        } else {
            $period = CarbonPeriod::create($startDate, '1 day', $endDate);

            foreach ($period as $point) {
                $label = $point->format('d M');
                $labels[] = $label;
                $expenses[] = $this->sumExpenses($point->copy()->startOfDay(), $point->copy()->endOfDay());
                $revenues[] = $this->sumRevenues($point->copy()->startOfDay(), $point->copy()->endOfDay());
            }
        }

        return [
            'labels' => $labels,
            'expenses' => $expenses,
            'revenues' => $revenues,
        ];
    }

    protected function buildCategoryDistribution(Carbon $startDate, Carbon $endDate): array
    {
        $expenseCategories = FinancialCategory::query()
            ->where('type', FinancialCategory::TYPE_EXPENSE)
            ->withSum(['expenses as period_total' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('expense_date', [$startDate->toDateString(), $endDate->toDateString()])
                    ->where('status', Expense::STATUS_PAID);
            }], 'amount')
            ->get()
            ->map(function (FinancialCategory $category) {
                return [
                    'label' => 'Charge - ' . $category->name,
                    'total' => (float) ($category->period_total ?? 0),
                ];
            });

        $revenueCategories = FinancialCategory::query()
            ->where('type', FinancialCategory::TYPE_REVENUE)
            ->withSum(['revenues as period_total' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('revenue_date', [$startDate->toDateString(), $endDate->toDateString()])
                    ->where('status', Revenue::STATUS_RECEIVED);
            }], 'amount')
            ->get()
            ->map(function (FinancialCategory $category) {
                return [
                    'label' => 'Revenu - ' . $category->name,
                    'total' => (float) ($category->period_total ?? 0),
                ];
            });

        $combined = $expenseCategories
            ->merge($revenueCategories)
            ->filter(fn (array $item) => $item['total'] > 0)
            ->sortByDesc('total')
            ->take(6)
            ->values();

        return [
            'labels' => $combined->pluck('label')->all(),
            'values' => $combined->pluck('total')->all(),
        ];
    }

    protected function buildStatusDistribution(Carbon $startDate, Carbon $endDate): array
    {
        $statuses = $this->combinedStatusBreakdown($startDate, $endDate);

        return [
            'labels' => array_map('ucfirst', array_keys($statuses)),
            'values' => array_values($statuses),
        ];
    }

    protected function buildCategoryBreakdown(Carbon $startDate, Carbon $endDate): array
    {
        $expenseRows = FinancialCategory::query()
            ->where('type', FinancialCategory::TYPE_EXPENSE)
            ->withSum(['expenses as period_total' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('expense_date', [$startDate->toDateString(), $endDate->toDateString()])
                    ->where('status', Expense::STATUS_PAID);
            }], 'amount')
            ->get()
            ->map(function (FinancialCategory $category) {
                return [
                    'label' => $category->name,
                    'type' => 'Charge',
                    'total' => (float) ($category->period_total ?? 0),
                ];
            });

        $revenueRows = FinancialCategory::query()
            ->where('type', FinancialCategory::TYPE_REVENUE)
            ->withSum(['revenues as period_total' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('revenue_date', [$startDate->toDateString(), $endDate->toDateString()])
                    ->where('status', Revenue::STATUS_RECEIVED);
            }], 'amount')
            ->get()
            ->map(function (FinancialCategory $category) {
                return [
                    'label' => $category->name,
                    'type' => 'Revenu',
                    'total' => (float) ($category->period_total ?? 0),
                ];
            });

        return $expenseRows
            ->merge($revenueRows)
            ->filter(fn (array $row) => $row['total'] > 0)
            ->sortByDesc('total')
            ->values()
            ->all();
    }

    protected function buildInsights(Carbon $startDate, Carbon $endDate): array
    {
        $topExpenseCategory = FinancialCategory::query()
            ->where('type', FinancialCategory::TYPE_EXPENSE)
            ->withSum(['expenses as period_total' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('expense_date', [$startDate->toDateString(), $endDate->toDateString()])
                    ->where('status', Expense::STATUS_PAID);
            }], 'amount')
            ->orderByDesc('period_total')
            ->first();

        $bestClient = Client::query()
            ->withSum(['revenues as period_total' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('revenue_date', [$startDate->toDateString(), $endDate->toDateString()])
                    ->where('status', Revenue::STATUS_RECEIVED);
            }], 'amount')
            ->orderByDesc('period_total')
            ->first();

        $topSupplier = Supplier::query()
            ->withCount(['expenses as period_count' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('expense_date', [$startDate->toDateString(), $endDate->toDateString()]);
            }])
            ->orderByDesc('period_count')
            ->first();

        return [
            'top_expense_category' => [
                'label' => $topExpenseCategory?->name ?? 'Aucune categorie',
                'value' => (float) ($topExpenseCategory?->period_total ?? 0),
            ],
            'best_client' => [
                'label' => $bestClient?->name ?? 'Aucun client',
                'value' => (float) ($bestClient?->period_total ?? 0),
            ],
            'top_supplier' => [
                'label' => $topSupplier?->name ?? 'Aucun fournisseur',
                'value' => (int) ($topSupplier?->period_count ?? 0),
            ],
            'draft_operations' => $this->countByStatuses($startDate, $endDate, ['draft']),
            'cancelled_operations' => $this->countByStatuses($startDate, $endDate, ['cancelled']),
        ];
    }

    protected function usedPaymentMethodsCount(): int
    {
        return Expense::query()
            ->whereNotNull('payment_method_id')
            ->pluck('payment_method_id')
            ->merge(Revenue::query()->whereNotNull('payment_method_id')->pluck('payment_method_id'))
            ->filter()
            ->unique()
            ->count();
    }

    protected function resolvePeriod(string $period, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        if ($dateFrom || $dateTo) {
            $startDate = $dateFrom ? Carbon::parse($dateFrom)->startOfDay() : Carbon::parse($dateTo)->startOfMonth()->startOfDay();
            $endDate = $dateTo ? Carbon::parse($dateTo)->endOfDay() : Carbon::parse($dateFrom)->endOfMonth()->endOfDay();
            $diffInDays = $startDate->diffInDays($endDate);
            $label = 'Du ' . $startDate->format('d/m/Y') . ' au ' . $endDate->format('d/m/Y');

            return [$startDate, $endDate, $label, $diffInDays > 45 ? 'month' : 'day'];
        }

        $now = Carbon::now();

        return match ($period) {
            'year' => [$now->copy()->startOfYear(), $now->copy()->endOfYear(), 'Cette annee', 'month'],
            'quarter' => [$now->copy()->startOfQuarter(), $now->copy()->endOfQuarter(), 'Ce trimestre', 'month'],
            default => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth(), 'Ce mois', 'day'],
        };
    }
}


<?php

namespace App\Http\Controllers\Admin\InternalManagement;

use App\Http\Controllers\Controller;
use App\Services\InternalManagement\FinancialOverviewService;
use Illuminate\Http\Request;
use Illuminate\Http\StreamedResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected FinancialOverviewService $financialOverviewService
    ) {
    }

    public function index(Request $request): View
    {
        $period = $request->query('period', 'month');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');
        $summary = $this->financialOverviewService->getDashboardSummary($period, $dateFrom, $dateTo);

        return view('admin.internal-management.dashboard', [
            'period' => $period,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'summary' => $summary,
            'quickAccessModules' => $this->quickAccessModules($summary),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $period = $request->query('period', 'month');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');
        $summary = $this->financialOverviewService->getDashboardSummary($period, $dateFrom, $dateTo);

        $filename = 'dashboard-gestion-interne-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($summary) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Indicateur', 'Valeur'], ';');
            fputcsv($handle, ['Periode', $summary['period']['label']], ';');
            fputcsv($handle, ['Total charges', number_format((float) $summary['totals']['period_expenses'], 2, '.', '')], ';');
            fputcsv($handle, ['Total revenus', number_format((float) $summary['totals']['period_revenues'], 2, '.', '')], ';');
            fputcsv($handle, ['Resultat net', number_format((float) $summary['totals']['period_net'], 2, '.', '')], ';');
            fputcsv($handle, ['Operations', $summary['totals']['period_operations']], ';');
            fputcsv($handle, ['Brouillons', $summary['insights']['draft_operations']], ';');
            fputcsv($handle, ['Annules', $summary['insights']['cancelled_operations']], ';');

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    protected function quickAccessModules(array $summary): array
    {
        $counts = $summary['counts'];
        $totals = $summary['totals'];
        $operations = $totals['period_operations'];

        return [
            [
                'title' => 'Charges',
                'icon' => 'fas fa-wallet',
                'accent' => 'red',
                'stat_primary' => $counts['expenses'] . ' charges',
                'stat_secondary' => $this->formatAmount($totals['period_expenses']) . ' sur la periode',
                'description' => 'Depenses, filtres, justificatifs et suivi fournisseur.',
                'status' => 'Disponible',
                'view_route' => route('admin.internal-management.expenses.index'),
                'create_route' => route('admin.internal-management.expenses.create'),
            ],
            [
                'title' => 'Revenus',
                'icon' => 'fas fa-sack-dollar',
                'accent' => 'emerald',
                'stat_primary' => $counts['revenues'] . ' revenus',
                'stat_secondary' => $this->formatAmount($totals['period_revenues']) . ' sur la periode',
                'description' => 'Encaissements, clients et suivi des paiements.',
                'status' => 'Disponible',
                'view_route' => route('admin.internal-management.revenues.index'),
                'create_route' => route('admin.internal-management.revenues.create'),
            ],
            [
                'title' => 'Categories',
                'icon' => 'fas fa-tags',
                'accent' => 'blue',
                'stat_primary' => $counts['active_categories'] . ' categories actives',
                'stat_secondary' => $counts['expense_categories'] . ' charges / ' . $counts['revenue_categories'] . ' revenus',
                'description' => 'Classification partagee entre charges et revenus.',
                'status' => 'Disponible',
                'view_route' => route('admin.internal-management.categories.index'),
                'create_route' => route('admin.internal-management.categories.create'),
            ],
            [
                'title' => 'Modes de paiement',
                'icon' => 'fas fa-credit-card',
                'accent' => 'amber',
                'stat_primary' => $counts['active_payment_methods'] . ' methodes actives',
                'stat_secondary' => $counts['used_payment_methods'] . ' utilisees sur ' . $operations . ' operations',
                'description' => 'Reglements centralises pour charges et revenus.',
                'status' => 'Disponible',
                'view_route' => route('admin.internal-management.payment-methods.index'),
                'create_route' => route('admin.internal-management.payment-methods.create'),
            ],
            [
                'title' => 'Clients',
                'icon' => 'fas fa-user-group',
                'accent' => 'indigo',
                'stat_primary' => $counts['clients'] . ' clients',
                'stat_secondary' => $counts['active_clients'] . ' actifs',
                'description' => 'Base clients reliee aux revenus et au pilotage commercial.',
                'status' => 'Disponible',
                'view_route' => route('admin.internal-management.clients.index'),
                'create_route' => route('admin.internal-management.clients.create'),
            ],
            [
                'title' => 'Fournisseurs',
                'icon' => 'fas fa-truck-field',
                'accent' => 'purple',
                'stat_primary' => $counts['suppliers'] . ' fournisseurs',
                'stat_secondary' => $counts['active_suppliers'] . ' actifs',
                'description' => 'Base fournisseurs reliee aux charges et justificatifs.',
                'status' => 'Disponible',
                'view_route' => route('admin.internal-management.suppliers.index'),
                'create_route' => route('admin.internal-management.suppliers.create'),
            ],
            [
                'title' => 'Rapports',
                'icon' => 'fas fa-chart-line',
                'accent' => 'slate',
                'stat_primary' => $operations . ' operations',
                'stat_secondary' => 'Net ' . $this->formatAmount($totals['period_net']),
                'description' => 'Vue consolidee et export CSV de synthese.',
                'status' => 'Disponible',
                'view_route' => route('admin.internal-management.reports.index'),
                'create_route' => null,
            ],
        ];
    }

    protected function formatAmount(float $amount): string
    {
        return number_format($amount, 2, ',', ' ') . ' MAD';
    }
}

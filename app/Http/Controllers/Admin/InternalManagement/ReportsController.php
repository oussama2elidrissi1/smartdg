<?php

namespace App\Http\Controllers\Admin\InternalManagement;

use App\Http\Controllers\Controller;
use App\Services\InternalManagement\FinancialOverviewService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\StreamedResponse;
use Illuminate\View\View;

class ReportsController extends Controller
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

        return view('admin.internal-management.reports.index', [
            'period' => $period,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'summary' => $summary,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $period = $request->query('period', 'month');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');
        $summary = $this->financialOverviewService->getDashboardSummary($period, $dateFrom, $dateTo);
        $filename = 'rapport-gestion-interne-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($summary) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Indicateur', 'Valeur'], ';');
            fputcsv($handle, ['Periode', $summary['period']['label']], ';');
            fputcsv($handle, ['Date debut', $summary['period']['start']->format('Y-m-d')], ';');
            fputcsv($handle, ['Date fin', $summary['period']['end']->format('Y-m-d')], ';');
            fputcsv($handle, ['Total charges', number_format((float) $summary['totals']['period_expenses'], 2, '.', '')], ';');
            fputcsv($handle, ['Total revenus', number_format((float) $summary['totals']['period_revenues'], 2, '.', '')], ';');
            fputcsv($handle, ['Resultat net', number_format((float) $summary['totals']['period_net'], 2, '.', '')], ';');
            fputcsv($handle, ['Operations', $summary['totals']['period_operations']], ';');
            fputcsv($handle, ['Brouillons', $summary['insights']['draft_operations']], ';');
            fputcsv($handle, ['Annules', $summary['insights']['cancelled_operations']], ';');
            fputcsv($handle, [], ';');

            fputcsv($handle, ['Categorie', 'Type', 'Total'], ';');
            foreach ($summary['category_breakdown'] as $row) {
                fputcsv($handle, [
                    $row['label'],
                    $row['type'],
                    number_format((float) $row['total'], 2, '.', ''),
                ], ';');
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportExcel(Request $request): Response
    {
        $period = $request->query('period', 'month');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');
        $summary = $this->financialOverviewService->getDashboardSummary($period, $dateFrom, $dateTo);

        return response()
            ->view('admin.internal-management.reports.exports.excel', [
                'summary' => $summary,
                'period' => $period,
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo,
            ])
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="rapport-gestion-interne-' . now()->format('Ymd-His') . '.xls"');
    }

    public function print(Request $request): View
    {
        $period = $request->query('period', 'month');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        return view('admin.internal-management.reports.exports.print', [
            'summary' => $this->financialOverviewService->getDashboardSummary($period, $dateFrom, $dateTo),
            'period' => $period,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }
}

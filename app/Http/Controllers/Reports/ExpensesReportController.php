<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Services\ReportExportService;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExpensesReportController extends Controller
{
    public function __construct(
        private ReportService $reportService,
        private ReportExportService $exportService,
    ) {}

    public function index(Request $request): InertiaResponse|HttpResponse|StreamedResponse
    {
        $this->authorize('viewReports', $request->user());

        $data = $this->reportService->expenses($request);

        if ($request->query('export') === 'csv') {
            $rows = collect($data['rows']->items())->map(fn ($row) => [
                $row['expense_date'],
                $row['title'],
                $row['category'],
                $row['payment_method'],
                $row['amount'],
                $row['created_by'],
            ])->all();

            return $this->exportService->toCsv(
                ['التاريخ', 'العنوان', 'التصنيف', 'طريقة الدفع', 'المبلغ', 'أضافه'],
                $rows,
                'expenses-report.csv',
            );
        }

        if ($request->query('export') === 'pdf') {
            return $this->exportService->toPdf('pdf.report-expenses', [
                'rows' => $data['rows']->items(),
                'summary' => $data['summary'],
            ], 'expenses-report.pdf');
        }

        return Inertia::render('Reports/Expenses/Index', [
            'rows' => $data['rows'],
            'summary' => $data['summary'],
            'categories' => $data['categories'],
            'filters' => $request->only(['date_from', 'date_to', 'category', 'search', 'sort', 'direction']),
        ]);
    }
}

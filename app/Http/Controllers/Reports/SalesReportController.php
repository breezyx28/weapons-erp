<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Services\ReportExportService;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SalesReportController extends Controller
{
    public function __construct(
        private ReportService $reportService,
        private ReportExportService $exportService,
    ) {}

    public function index(Request $request): InertiaResponse|HttpResponse|StreamedResponse
    {
        $this->authorize('viewReports', $request->user());

        $data = $this->reportService->sales($request);

        if ($request->query('export') === 'csv') {
            $rows = collect($data['rows']->items())->map(fn ($row) => [
                $row['invoice_number'],
                $row['invoice_date'],
                $row['recipient_name'],
                $row['lines_count'],
                $row['total'],
                $row['status'],
            ])->all();

            return $this->exportService->toCsv(
                ['رقم الفاتورة', 'التاريخ', 'العميل', 'عدد الأسلحة', 'الإجمالي', 'الحالة'],
                $rows,
                'sales-report.csv',
            );
        }

        if ($request->query('export') === 'pdf') {
            return $this->exportService->toPdf('pdf.report-sales', [
                'rows' => $data['rows']->items(),
                'summary' => $data['summary'],
            ], 'sales-report.pdf');
        }

        return Inertia::render('Reports/Sales/Index', [
            'rows' => $data['rows'],
            'summary' => $data['summary'],
            'customers' => Customer::query()->orderBy('name')->get(['id', 'name']),
            'filters' => $request->only(['date_from', 'date_to', 'customer_id', 'status', 'search', 'sort', 'direction']),
        ]);
    }
}

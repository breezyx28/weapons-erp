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

class DailyMovementsReportController extends Controller
{
    public function __construct(
        private ReportService $reportService,
        private ReportExportService $exportService,
    ) {}

    public function index(Request $request): InertiaResponse|HttpResponse|StreamedResponse
    {
        $this->authorize('viewReports', $request->user());

        $data = $this->reportService->dailyMovements($request);

        if ($request->query('export') === 'csv') {
            $rows = collect($data['rows']->items())->map(fn ($row) => array_values($row))->all();

            return $this->exportService->toCsv(
                ['الوقت', 'رقم السلاح', 'نوع الحركة', 'من حالة', 'إلى حالة', 'المستخدم', 'ملاحظات'],
                $rows,
                'daily-movements-report.csv',
            );
        }

        if ($request->query('export') === 'pdf') {
            return $this->exportService->toPdf('pdf.report-daily-movements', [
                'rows' => $data['rows']->items(),
                'date' => $data['date'],
            ], 'daily-movements-report.pdf');
        }

        return Inertia::render('Reports/DailyMovements/Index', [
            'rows' => $data['rows'],
            'filters' => $request->only(['date', 'search', 'sort', 'direction']),
        ]);
    }
}

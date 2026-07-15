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

class CertificatesReportController extends Controller
{
    public function __construct(
        private ReportService $reportService,
        private ReportExportService $exportService,
    ) {}

    public function index(Request $request): InertiaResponse|HttpResponse|StreamedResponse
    {
        $this->authorize('viewReports', $request->user());

        $data = $this->reportService->certificates($request);

        if ($request->query('export') === 'csv') {
            $rows = collect($data['rows']->items())->map(fn ($row) => array_values($row))->all();

            return $this->exportService->toCsv(
                ['رقم التصديق', 'رقم السلاح', 'تاريخ البداية', 'تاريخ الانتهاء', 'الحالة'],
                $rows,
                'certificates-report.csv',
            );
        }

        if ($request->query('export') === 'pdf') {
            return $this->exportService->toPdf('pdf.report-certificates', [
                'rows' => $data['rows']->items(),
            ], 'certificates-report.pdf');
        }

        return Inertia::render('Reports/Certificates/Index', [
            'rows' => $data['rows'],
            'statuses' => $data['statuses'],
            'filters' => $request->only(['status', 'date_from', 'date_to', 'search', 'sort', 'direction']),
        ]);
    }
}

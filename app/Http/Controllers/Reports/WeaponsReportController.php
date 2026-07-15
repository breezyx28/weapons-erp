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

class WeaponsReportController extends Controller
{
    public function __construct(
        private ReportService $reportService,
        private ReportExportService $exportService,
    ) {}

    public function index(Request $request): InertiaResponse|HttpResponse|StreamedResponse
    {
        $this->authorize('viewReports', $request->user());

        $data = $this->reportService->weapons($request);

        if ($request->query('export') === 'csv') {
            $rows = collect($data['rows']->items())->map(fn ($row) => array_values($row))->all();

            return $this->exportService->toCsv(
                ['رقم السلاح', 'النوع', 'الصانع', 'الموديل', 'الحالة', 'تاريخ التسجيل'],
                $rows,
                'weapons-report.csv',
            );
        }

        if ($request->query('export') === 'pdf') {
            return $this->exportService->toPdf('pdf.report-weapons', [
                'weapons' => $data['rows']->items(),
            ], 'weapons-report.pdf');
        }

        return Inertia::render('Reports/Weapons/Index', [
            'rows' => $data['rows'],
            'weaponTypes' => $data['weaponTypes'],
            'statuses' => $data['statuses'],
            'filters' => $request->only(['status', 'weapon_type_id', 'date_from', 'date_to', 'search', 'sort', 'direction']),
        ]);
    }
}

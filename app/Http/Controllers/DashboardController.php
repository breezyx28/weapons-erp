<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(ReportService $reportService): Response
    {
        return Inertia::render('Dashboard', [
            'stats' => $reportService->dashboardStats(),
            'chartData' => Inertia::defer(fn () => $reportService->dashboardCharts(), 'charts'),
        ]);
    }
}

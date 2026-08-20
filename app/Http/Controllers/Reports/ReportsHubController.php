<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReportsHubController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $this->authorize('viewReports', $request->user());

        return Inertia::render('Reports/Index', [
            'reports' => [
                ['title' => 'تقرير الأسلحة', 'description' => 'المخزون حسب الحالة والنوع', 'route' => 'reports.weapons.index'],
                ['title' => 'تقرير المبيعات', 'description' => 'فواتير البيع والإيرادات', 'route' => 'reports.sales.index'],
                ['title' => 'تقرير المنصرفات', 'description' => 'المنصرفات حسب التاريخ والتصنيف', 'route' => 'reports.expenses.index'],
                ['title' => 'تقرير التصاديق', 'description' => 'حالة التصاديق وتواريخ الانتهاء', 'route' => 'reports.certificates.index'],
                ['title' => 'الحركة اليومية', 'description' => 'حركات الأسلحة اليوم', 'route' => 'reports.daily-movements.index'],
            ],
        ]);
    }
}

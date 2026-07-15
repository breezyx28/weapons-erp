<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\User;
use App\Models\Weapon;
use App\Models\WeaponCertificate;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AuditController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = $request->integer('user_id') ?: null;
        $action = $request->string('action')->toString();
        $subjectType = $request->string('subject_type')->toString();
        $dateFrom = $request->string('date_from')->toString();
        $dateTo = $request->string('date_to')->toString();
        $search = $request->string('search')->toString();
        [$sort, $direction] = $this->resolveSort(
            $request,
            ['created_at', 'action', 'subject_type', 'subject_id', 'ip_address'],
            'created_at',
        );

        $subjectTypeMap = [
            'weapon' => Weapon::class,
            'certificate' => WeaponCertificate::class,
            'invoice' => Invoice::class,
            'user' => User::class,
        ];

        $logs = ActivityLog::query()
            ->with('user:id,name,username')
            ->search($search ?: null)
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->when($action && $action !== 'all', fn ($q) => $q->where('action', $action))
            ->when($subjectType && $subjectType !== 'all', function ($q) use ($subjectType, $subjectTypeMap) {
                if (isset($subjectTypeMap[$subjectType])) {
                    $q->where('subject_type', $subjectTypeMap[$subjectType]);
                }
            })
            ->when($dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->orderBy($sort, $direction)
            ->paginate(20)
            ->withQueryString()
            ->through(fn (ActivityLog $log) => [
                'id' => $log->id,
                'action' => $log->action,
                'action_label' => $log->actionLabel(),
                'subject_type' => $log->subject_type,
                'subject_type_label' => $log->subjectLabel(),
                'subject_id' => $log->subject_id,
                'old_values' => $log->old_values,
                'new_values' => $log->new_values,
                'ip_address' => $log->ip_address,
                'created_at' => $log->created_at?->toIso8601String(),
                'user' => $log->user ? [
                    'id' => $log->user->id,
                    'name' => $log->user->name,
                    'username' => $log->user->username,
                ] : null,
            ]);

        return Inertia::render('Audit/Index', [
            'logs' => $logs,
            'filters' => [
                'user_id' => $userId,
                'action' => $action ?: 'all',
                'subject_type' => $subjectType ?: 'all',
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'search' => $search,
                'sort' => $sort,
                'direction' => $direction,
            ],
            'users' => User::query()->orderBy('name')->get(['id', 'name', 'username']),
            'actions' => [
                ['value' => 'all', 'label' => 'الكل'],
                ['value' => 'created', 'label' => 'إنشاء'],
                ['value' => 'updated', 'label' => 'تحديث'],
                ['value' => 'deleted', 'label' => 'حذف'],
            ],
            'subjectTypes' => [
                ['value' => 'all', 'label' => 'الكل'],
                ['value' => 'weapon', 'label' => 'سلاح'],
                ['value' => 'certificate', 'label' => 'تصديق'],
                ['value' => 'invoice', 'label' => 'فاتورة'],
                ['value' => 'user', 'label' => 'مستخدم'],
            ],
        ]);
    }
}

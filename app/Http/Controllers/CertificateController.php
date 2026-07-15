<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWeaponCertificateRequest;
use App\Http\Requests\UpdateWeaponCertificateRequest;
use App\Models\Weapon;
use App\Models\WeaponCertificate;
use App\Services\CertificateStatusService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class CertificateController extends Controller
{
    public function __construct(private CertificateStatusService $statusService) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', WeaponCertificate::class);

        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();
        [$sort, $direction] = $this->resolveSort(
            $request,
            ['certificate_number', 'issued_at', 'expires_at', 'status', 'created_at'],
            'created_at',
        );

        $certificates = WeaponCertificate::query()
            ->with('weapon')
            ->search($search ?: null)
            ->statusFilter($status ?: null)
            ->orderBy($sort, $direction)
            ->paginate(15)
            ->withQueryString()
            ->through(fn (WeaponCertificate $cert) => $this->formatCertificate($cert));

        return Inertia::render('Certificates/Index', [
            'certificates' => $certificates,
            'filters' => [
                'search' => $search,
                'status' => $status,
                'sort' => $sort,
                'direction' => $direction,
            ],
            'statuses' => WeaponCertificate::STATUSES,
        ]);
    }

    public function expiring(Request $request): Response
    {
        $this->authorize('viewAny', WeaponCertificate::class);

        $days = $request->integer('days', 30);
        $search = $request->string('search')->toString();
        [$sort, $direction] = $this->resolveSort(
            $request,
            ['certificate_number', 'expires_at', 'status', 'created_at'],
            'expires_at',
            'asc',
        );

        $certificates = WeaponCertificate::query()
            ->with('weapon')
            ->search($search ?: null)
            ->expiringSoon($days)
            ->orderBy($sort, $direction)
            ->paginate(15)
            ->withQueryString()
            ->through(fn (WeaponCertificate $cert) => [
                ...$this->formatCertificate($cert),
                'days_remaining' => $this->statusService->daysUntilExpiry($cert),
            ]);

        return Inertia::render('Certificates/Expiring', [
            'certificates' => $certificates,
            'days' => $days,
            'filters' => ['search' => $search, 'sort' => $sort, 'direction' => $direction],
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', WeaponCertificate::class);

        return Inertia::render('Certificates/Create', [
            'statuses' => WeaponCertificate::STATUSES,
        ]);
    }

    public function store(StoreWeaponCertificateRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['document']);
        $data['created_by'] = $request->user()->id;

        if ($request->hasFile('document')) {
            $data['document_path'] = $request->file('document')->store('certificates', 'public');
        }

        $certificate = WeaponCertificate::create($data);
        $certificate->syncStatus();

        return redirect()->route('certificates.show', $certificate)->with('success', 'تم إنشاء التصديق بنجاح');
    }

    public function show(WeaponCertificate $certificate): Response
    {
        $this->authorize('view', $certificate);

        $certificate->load(['weapon.weaponType', 'creator']);

        return Inertia::render('Certificates/Show', [
            'certificate' => [
                ...$this->formatCertificate($certificate),
                'issuing_authority' => $certificate->issuing_authority,
                'document_path' => $certificate->document_path,
                'document_url' => $certificate->document_path
                    ? Storage::disk('public')->url($certificate->document_path)
                    : null,
                'notes' => $certificate->notes,
                'issued_at' => $certificate->issued_at->format('Y-m-d'),
                'expires_at' => $certificate->expires_at->format('Y-m-d'),
                'days_remaining' => $this->statusService->daysUntilExpiry($certificate),
                'creator' => $certificate->creator?->name,
            ],
            'weapon' => $certificate->weapon ? [
                'id' => $certificate->weapon->id,
                'serial_number' => $certificate->weapon->serial_number,
                'weapon_type' => $certificate->weapon->weaponType?->name,
            ] : null,
        ]);
    }

    public function edit(WeaponCertificate $certificate): Response
    {
        $this->authorize('update', $certificate);

        $certificate->load('weapon');

        return Inertia::render('Certificates/Edit', [
            'certificate' => [
                'id' => $certificate->id,
                'weapon_id' => $certificate->weapon_id,
                'weapon_serial' => $certificate->weapon?->serial_number,
                'certificate_number' => $certificate->certificate_number,
                'issued_at' => $certificate->issued_at->format('Y-m-d'),
                'expires_at' => $certificate->expires_at->format('Y-m-d'),
                'status' => $certificate->status,
                'issuing_authority' => $certificate->issuing_authority,
                'notes' => $certificate->notes,
            ],
            'statuses' => WeaponCertificate::STATUSES,
        ]);
    }

    public function update(UpdateWeaponCertificateRequest $request, WeaponCertificate $certificate): RedirectResponse
    {
        $data = $request->safe()->except(['document']);

        if ($request->hasFile('document')) {
            if ($certificate->document_path) {
                Storage::disk('public')->delete($certificate->document_path);
            }
            $data['document_path'] = $request->file('document')->store('certificates', 'public');
        }

        $certificate->update($data);

        if (! in_array($certificate->status, ['revoked', 'pending'], true)) {
            $certificate->syncStatus();
        }

        return redirect()->route('certificates.show', $certificate)->with('success', 'تم تحديث التصديق بنجاح');
    }

    public function destroy(WeaponCertificate $certificate): RedirectResponse
    {
        $this->authorize('delete', $certificate);

        if ($certificate->document_path) {
            Storage::disk('public')->delete($certificate->document_path);
        }

        $certificate->delete();

        return redirect()->route('certificates.index')->with('success', 'تم حذف التصديق بنجاح');
    }

    public function searchWeapons(Request $request): JsonResponse
    {
        $this->authorize('viewAny', WeaponCertificate::class);

        $search = $request->string('q')->toString();

        $weapons = Weapon::query()
            ->search($search ?: null)
            ->limit(10)
            ->get(['id', 'serial_number', 'make', 'model']);

        return response()->json(
            $weapons->map(fn (Weapon $w) => [
                'id' => $w->id,
                'label' => trim("{$w->serial_number} — {$w->make} {$w->model}"),
            ]),
        );
    }

    private function formatCertificate(WeaponCertificate $cert): array
    {
        return [
            'id' => $cert->id,
            'certificate_number' => $cert->certificate_number,
            'weapon_id' => $cert->weapon_id,
            'weapon_serial' => $cert->weapon?->serial_number,
            'status' => $cert->status,
            'status_label' => $cert->statusLabel(),
            'issued_at' => $cert->issued_at->format('Y-m-d'),
            'expires_at' => $cert->expires_at->format('Y-m-d'),
        ];
    }
}

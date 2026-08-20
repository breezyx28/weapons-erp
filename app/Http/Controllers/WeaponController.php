<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWeaponRequest;
use App\Http\Requests\UpdateWeaponRequest;
use App\Models\Weapon;
use App\Models\WeaponType;
use App\Services\WeaponMovementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class WeaponController extends Controller
{
    public function __construct(private WeaponMovementService $movementService) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Weapon::class);

        $search = $request->string('search')->toString();
        [$sort, $direction] = $this->resolveSort(
            $request,
            ['serial_number', 'make', 'model', 'status', 'purchase_date', 'created_at'],
            'created_at',
        );

        $weapons = Weapon::query()
            ->with('weaponType')
            ->search($search ?: null)
            ->orderBy($sort, $direction)
            ->paginate(15)
            ->withQueryString()
            ->through(fn (Weapon $weapon) => [
                'id' => $weapon->id,
                'serial_number' => $weapon->serial_number,
                'weapon_type' => $weapon->weaponType?->name,
                'make' => $weapon->make,
                'model' => $weapon->model,
                'caliber' => $weapon->caliber,
                'status' => $weapon->status,
                'status_label' => $weapon->statusLabel(),
                'purchase_date' => $weapon->purchase_date?->format('Y-m-d'),
            ]);

        return Inertia::render('Weapons/Index', [
            'weapons' => $weapons,
            'filters' => ['search' => $search, 'sort' => $sort, 'direction' => $direction],
            'statuses' => Weapon::STATUSES,
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Weapon::class);

        return Inertia::render('Weapons/Create', [
            'weaponTypes' => WeaponType::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'statuses' => Weapon::STATUSES,
        ]);
    }

    public function searchMakes(Request $request): JsonResponse
    {
        $this->authorize('create', Weapon::class);

        $query = $request->string('q')->toString();

        $makes = Weapon::query()
            ->whereNotNull('make')
            ->where('make', '!=', '')
            ->when($query !== '', fn ($q) => $q->where('make', 'like', "%{$query}%"))
            ->select('make')
            ->distinct()
            ->orderBy('make')
            ->limit(15)
            ->pluck('make');

        return response()->json(
            $makes->map(fn (string $make) => [
                'id' => $make,
                'label' => $make,
            ])->values(),
        );
    }

    public function store(StoreWeaponRequest $request): RedirectResponse
    {
        $weapon = Weapon::create([
            ...$request->validated(),
            'created_by' => $request->user()->id,
        ]);

        $this->movementService->log($weapon, 'registered', [
            'to_status' => $weapon->status,
            'notes' => 'تسجيل سلاح جديد',
        ], $request->user());

        return redirect()->route('weapons.show', $weapon)->with('success', 'تم تسجيل السلاح بنجاح');
    }

    public function show(Weapon $weapon): Response
    {
        $this->authorize('view', $weapon);

        $weapon->load(['weaponType', 'movements.performer']);

        return Inertia::render('Weapons/Show', [
            'weapon' => [
                'id' => $weapon->id,
                'serial_number' => $weapon->serial_number,
                'weapon_type' => $weapon->weaponType?->name,
                'make' => $weapon->make,
                'model' => $weapon->model,
                'caliber' => $weapon->caliber,
                'status' => $weapon->status,
                'status_label' => $weapon->statusLabel(),
                'purchase_date' => $weapon->purchase_date?->format('Y-m-d'),
                'notes' => $weapon->notes,
            ],
            'movements' => $weapon->movements->map(fn ($movement) => [
                'id' => $movement->id,
                'movement_type' => $movement->movement_type,
                'from_status' => $movement->from_status,
                'to_status' => $movement->to_status,
                'notes' => $movement->notes,
                'performer' => $movement->performer?->name,
                'created_at' => $movement->created_at?->format('Y-m-d H:i'),
            ]),
            'statuses' => Weapon::STATUSES,
        ]);
    }

    public function edit(Weapon $weapon): Response
    {
        $this->authorize('update', $weapon);

        return Inertia::render('Weapons/Edit', [
            'weapon' => [
                'id' => $weapon->id,
                'serial_number' => $weapon->serial_number,
                'weapon_type_id' => $weapon->weapon_type_id,
                'make' => $weapon->make,
                'model' => $weapon->model,
                'caliber' => $weapon->caliber,
                'status' => $weapon->status,
                'purchase_date' => $weapon->purchase_date?->format('Y-m-d'),
                'notes' => $weapon->notes,
            ],
            'weaponTypes' => WeaponType::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'statuses' => Weapon::STATUSES,
        ]);
    }

    public function update(UpdateWeaponRequest $request, Weapon $weapon): RedirectResponse
    {
        $previousStatus = $weapon->status;
        $weapon->update($request->validated());

        if ($previousStatus !== $weapon->status) {
            $this->movementService->log($weapon, 'status_change', [
                'from_status' => $previousStatus,
                'to_status' => $weapon->status,
            ], $request->user());
        }

        return redirect()->route('weapons.show', $weapon)->with('success', 'تم تحديث السلاح بنجاح');
    }

    public function destroy(Weapon $weapon): RedirectResponse
    {
        $this->authorize('delete', $weapon);

        $weapon->delete();

        return redirect()->route('weapons.index')->with('success', 'تم حذف السلاح بنجاح');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Weapon;
use App\Services\WeaponCatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WeaponCatalogController extends Controller
{
    public function search(Request $request, WeaponCatalogService $catalog): JsonResponse
    {
        $this->authorize('create', Weapon::class);

        $query = $request->string('q')->toString();

        return response()->json($catalog->search($query));
    }
}

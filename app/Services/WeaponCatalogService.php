<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class WeaponCatalogService
{
    private const CATEGORY_LABELS = [
        'PISTOL' => 'مسدس',
        'RIFLE' => 'بندقية',
        'SHOTGUN' => 'شوزن',
        'AIR_PISTOL' => 'مسدس هوائي',
        'AIR_RIFLE' => 'بندقية هوائية',
        'SUBMACHINE_GUN' => 'رشاش خفيف',
        'ASSAULT_RIFLE' => 'بندقية هجومية',
    ];

    public function search(string $query, int $limit = 15): array
    {
        $query = trim($query);

        if (mb_strlen($query) < 2) {
            return [];
        }

        $cacheKey = 'weapon_catalog:'.md5(mb_strtolower($query).":{$limit}");

        return Cache::remember($cacheKey, config('weapon_catalog.cache_ttl'), function () use ($query, $limit) {
            $apiKey = config('weapon_catalog.weapondata.api_key');

            if ($apiKey) {
                try {
                    $results = $this->searchWeaponData($query, $limit, $apiKey);

                    if ($results !== []) {
                        return $results;
                    }
                } catch (\Throwable $exception) {
                    report($exception);
                }
            }

            return $this->searchFallback($query, $limit);
        });
    }

    private function searchWeaponData(string $query, int $limit, string $apiKey): array
    {
        $response = Http::timeout(config('weapon_catalog.weapondata.timeout'))
            ->withHeaders([
                'X-API-Key' => $apiKey,
                'Accept' => 'application/json',
            ])
            ->get(rtrim(config('weapon_catalog.weapondata.base_url'), '/').'/variants', [
                'q' => $query,
                'locale' => config('weapon_catalog.weapondata.locale', 'ar'),
                'limit' => $limit,
            ]);

        if (! $response->successful()) {
            return [];
        }

        $items = $response->json();

        if (! is_array($items)) {
            return [];
        }

        return collect($items)
            ->map(fn (array $variant) => $this->mapWeaponDataVariant($variant))
            ->filter()
            ->values()
            ->all();
    }

    private function mapWeaponDataVariant(array $variant): ?array
    {
        $weaponModel = $variant['weaponModel'] ?? [];
        $manufacturer = $weaponModel['manufacturer']['name'] ?? '';
        $modelName = $weaponModel['modelName'] ?? ($variant['name'] ?? '');
        $caliber = $this->extractCaliber($variant);
        $category = $weaponModel['category'] ?? null;
        $weaponTypeName = $this->categoryLabel($category);

        if ($manufacturer === '' && $modelName === '') {
            return null;
        }

        $variantName = $variant['name'] ?? null;

        return [
            'id' => $variant['id'] ?? Str::uuid()->toString(),
            'label' => $this->buildLabel($manufacturer, $modelName, $caliber, $variantName),
            'make' => $manufacturer,
            'model' => $modelName,
            'caliber' => $caliber,
            'variant' => $variantName,
            'weapon_type_name' => $weaponTypeName,
            'source' => 'weapondata',
        ];
    }

    private function extractCaliber(array $variant): string
    {
        $calibers = $variant['calibers'] ?? [];

        if (! is_array($calibers) || $calibers === []) {
            return '';
        }

        $first = $calibers[0];

        if (! is_array($first)) {
            return (string) $first;
        }

        return $first['commonName'] ?? $first['name'] ?? '';
    }

    private function searchFallback(string $query, int $limit): array
    {
        $path = database_path('data/weapon-catalog-fallback-ar.json');

        if (! is_file($path)) {
            return [];
        }

        $catalog = json_decode((string) file_get_contents($path), true);

        if (! is_array($catalog)) {
            return [];
        }

        $needle = mb_strtolower($query);

        return collect($catalog)
            ->filter(function (array $item) use ($needle) {
                $haystack = mb_strtolower(implode(' ', [
                    $item['label'] ?? '',
                    $item['make'] ?? '',
                    $item['model'] ?? '',
                    $item['caliber'] ?? '',
                    $item['weapon_type_name'] ?? '',
                ]));

                return str_contains($haystack, $needle);
            })
            ->take($limit)
            ->map(fn (array $item) => [
                ...$item,
                'variant' => null,
                'source' => 'fallback',
            ])
            ->values()
            ->all();
    }

    private function buildLabel(string $make, string $model, string $caliber, ?string $variant): string
    {
        $parts = array_filter([trim($make), trim($model), trim($variant ?? '')]);
        $label = implode(' ', array_unique($parts));

        if ($caliber !== '') {
            $label .= ' — '.$caliber;
        }

        return $label;
    }

    private function categoryLabel(?string $category): ?string
    {
        if ($category === null) {
            return null;
        }

        return self::CATEGORY_LABELS[$category] ?? null;
    }
}

<?php

namespace App\AI\Tools;

use App\Services\EstateService;

class SearchEstatesTool
{
   private const PREVIEW_LIMIT = 3;

    public function __construct(
        private EstateService $estateService
    ) {}

    public function execute(array $arguments): array
    {
        // Remove null values before passing filters to Service.
        $filters = array_filter([
            'property_type' => $arguments['property_type'] ?? null,
            'district' => $arguments['district'] ?? null,
            'min_price' => $arguments['min_price'] ?? null,
            'max_price' => $arguments['max_price'] ?? null,
            'bedrooms' => $arguments['bedrooms'] ?? null,
        ], fn ($value) => $value !== null);

        // Backend controls the preview limit.
        $filters['per_page'] = self::PREVIEW_LIMIT;

        // Reuse existing EstateService.
        $paginator = $this->estateService->paginate($filters);

        // Return only the fields needed by the AI.
        $data = $paginator->getCollection()
            ->map(fn ($estate) => [
                'id' => $estate->id,
                'code' => $estate->code,
                'title' => $estate->title,
                'property_type' => $estate->property_type,
                'district' => $estate->district,
                'price_vnd' => $estate->price_vnd,
                'area_m2' => $estate->area_m2,
                'bedrooms' => $estate->bedrooms,
                'bathrooms' => $estate->bathrooms,
            ])
            ->values()
            ->all();

        return [
            'success' => true,
            'filters' => $filters,
            'requested_count' => $arguments['requested_count'] ?? null,
            'preview_limit' => self::PREVIEW_LIMIT,
            'total' => $paginator->total(),
            'has_more' => $paginator->total() > self::PREVIEW_LIMIT,
            'data' => $data,
        ];
    }
}
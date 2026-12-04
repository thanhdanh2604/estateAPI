<?php

namespace App\Services;

use App\Models\Estate;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EstateService
{
    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = Estate::query();

        if (array_key_exists('status', $filters)) {
            $query->byStatus($filters['status']);
        }

        if (array_key_exists('property_type', $filters)) {
            $query->byPropertyType($filters['property_type']);
        }

        if (array_key_exists('district', $filters)) {
            $query->byDistrict($filters['district']);
        }

       if (isset($filters['min_price'])) {
            $query->where('price_vnd', '>=', $filters['min_price']);
        }
        if (isset($filters['max_price'])) {
            $query->where('price_vnd', '<=', $filters['max_price']);
        }

        if (array_key_exists('min_area', $filters) && array_key_exists('max_area', $filters)) {
            $query->areaRange($filters['min_area'], $filters['max_area']);
        }

        if (array_key_exists('bedrooms', $filters)) {
            $query->where('bedrooms', $filters['bedrooms']);
        }

        if (array_key_exists('bathrooms', $filters)) {
            $query->where('bathrooms', $filters['bathrooms']);
        }

        if (array_key_exists('search', $filters)) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (array_key_exists('latitude', $filters) && array_key_exists('longitude', $filters)) {
            $radius = $filters['radius'] ?? 5;
            $query->nearby($filters['latitude'], $filters['longitude'], $radius);
        }

        $sortBy = $filters['sort_by'] ?? 'listed_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $filters['per_page'] ?? 15;

        return $query->paginate($perPage);
    }

    public function find(int $id): ?Estate
    {
        return Estate::with(['amenities', 'schools'])->find($id);
    }

    public function create(array $data): Estate
    {
        $estate = Estate::create($data);

        if (!empty($data['amenity_ids'])) {
            $estate->amenities()->attach($data['amenity_ids']);
        }

        if (!empty($data['schools'])) {
            $estate->schools()->attach($this->schoolsPivotData($data['schools']));
        }

        return $estate->load(['amenities', 'schools']);
    }

    public function update(Estate $estate, array $data, bool $syncAmenities = false, bool $syncSchools = false): Estate
    {
        $estate->update($data);

        if ($syncAmenities) {
            $estate->amenities()->sync($data['amenity_ids'] ?? []);
        }

        if ($syncSchools) {
            $estate->schools()->sync($this->schoolsPivotData($data['schools'] ?? []));
        }

        return $estate->load(['amenities', 'schools']);
    }

    public function delete(Estate $estate): void
    {
        $estate->delete();
    }

    public function stats(): array
    {
        return [
            'total_estates' => Estate::count(),
            'available' => Estate::byStatus('available')->count(),
            'reserved' => Estate::byStatus('reserved')->count(),
            'sold' => Estate::byStatus('sold')->count(),
            'by_property_type' => Estate::selectRaw('property_type, count(*) as count')
                ->groupBy('property_type')
                ->get(),
            'by_district' => Estate::selectRaw('district, count(*) as count')
                ->groupBy('district')
                ->get(),
            'average_price' => Estate::avg('price_vnd'),
            'average_area' => Estate::avg('area_m2'),
        ];
    }

    private function schoolsPivotData(array $schools): array
    {
        $schoolsData = [];

        foreach ($schools as $school) {
            $schoolsData[$school['id']] = ['distance_km' => $school['distance_km']];
        }

        return $schoolsData;
    }
}

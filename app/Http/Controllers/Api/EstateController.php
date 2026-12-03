<?php

namespace App\Http\Controllers\Api;

use App\Services\EstateService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class EstateController extends Controller
{
    public function __construct(private readonly EstateService $estateService)
    {
    }

    /**
     * Get all estates with filters
     */
    public function index(Request $request): JsonResponse
    {
        $filters = [];

        foreach ([
            'status', 'property_type', 'district', 'min_price', 'max_price',
            'min_area', 'max_area', 'bedrooms', 'bathrooms', 'search',
            'latitude', 'longitude', 'radius', 'sort_by', 'sort_order', 'per_page',
        ] as $key) {
            if ($request->has($key)) {
                $filters[$key] = $request->get($key);
            }
        }

        return response()->json($this->estateService->paginate($filters));
    }

    /**
     * Get single estate by ID
     */
    public function show($id): JsonResponse
    {
        $estate = $this->estateService->find((int) $id);

        if (!$estate) {
            return response()->json(['error' => 'Estate not found'], 404);
        }

        return response()->json($estate);
    }

    /**
     * Create new estate
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:estates|max:20',
            'title' => 'required|string|max:255',
            'property_type' => 'required|in:apartment,house,townhouse,villa',
            'district' => 'required|string|max:100',
            'address' => 'required|string',
            'price_vnd' => 'required|integer|min:1',
            'area_m2' => 'required|numeric|min:0.01',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'status' => 'required|in:available,reserved,sold',
            'legal_status' => 'required|string|max:30',
            'direction' => 'nullable|string|max:30',
            'furnishing' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'description' => 'nullable|string',
            'listed_at' => 'required|date',
            'amenity_ids' => 'nullable|array',
            'amenity_ids.*' => 'integer|exists:amenities,id',
            'schools' => 'nullable|array',
            'schools.*.id' => 'integer|exists:schools,id',
            'schools.*.distance_km' => 'numeric|min:0',
        ]);

        return response()->json($this->estateService->create($validated), 201);
    }

    /**
     * Update estate
     */
    public function update(Request $request, $id): JsonResponse
    {
        $estate = $this->estateService->find((int) $id);

        if (!$estate) {
            return response()->json(['error' => 'Estate not found'], 404);
        }

        $validated = $request->validate([
            'code' => 'sometimes|string|unique:estates,code,' . $id . '|max:20',
            'title' => 'sometimes|string|max:255',
            'property_type' => 'sometimes|in:apartment,house,townhouse,villa',
            'district' => 'sometimes|string|max:100',
            'address' => 'sometimes|string',
            'price_vnd' => 'sometimes|integer|min:1',
            'area_m2' => 'sometimes|numeric|min:0.01',
            'bedrooms' => 'sometimes|integer|min:0',
            'bathrooms' => 'sometimes|integer|min:0',
            'status' => 'sometimes|in:available,reserved,sold',
            'legal_status' => 'sometimes|string|max:30',
            'direction' => 'nullable|string|max:30',
            'furnishing' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'description' => 'nullable|string',
            'listed_at' => 'sometimes|date',
            'amenity_ids' => 'nullable|array',
            'amenity_ids.*' => 'integer|exists:amenities,id',
            'schools' => 'nullable|array',
            'schools.*.id' => 'integer|exists:schools,id',
            'schools.*.distance_km' => 'numeric|min:0',
        ]);

        return response()->json($this->estateService->update(
            $estate,
            $validated,
            $request->has('amenity_ids'),
            $request->has('schools')
        ), 200);
    }

    /**
     * Delete estate
     */
    public function destroy($id): JsonResponse
    {
        $estate = $this->estateService->find((int) $id);

        if (!$estate) {
            return response()->json(['error' => 'Estate not found'], 404);
        }

        $this->estateService->delete($estate);

        return response()->json(['message' => 'Estate deleted successfully']);
    }

    /**
     * Get estates statistics
     */
    public function stats(): JsonResponse
    {
        return response()->json($this->estateService->stats());
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Models\Estate;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class EstateController extends Controller
{
    /**
     * Get all estates with filters
     */
    public function index(Request $request): JsonResponse
    {
        $query = Estate::query();

        // Filter by status
        if ($request->has('status')) {
            $query->byStatus($request->status);
        }

        // Filter by property type
        if ($request->has('property_type')) {
            $query->byPropertyType($request->property_type);
        }

        // Filter by district
        if ($request->has('district')) {
            $query->byDistrict($request->district);
        }

        // Filter by price range
        if ($request->has('min_price') && $request->has('max_price')) {
            $query->priceRange($request->min_price, $request->max_price);
        }

        // Filter by area range
        if ($request->has('min_area') && $request->has('max_area')) {
            $query->areaRange($request->min_area, $request->max_area);
        }

        // Filter by bedrooms
        if ($request->has('bedrooms')) {
            $query->where('bedrooms', $request->bedrooms);
        }

        // Filter by bathrooms
        if ($request->has('bathrooms')) {
            $query->where('bathrooms', $request->bathrooms);
        }

        // Search by keyword in title, address, or description
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Nearby search
        if ($request->has('latitude') && $request->has('longitude')) {
            $radius = $request->get('radius', 5);
            $query->nearby($request->latitude, $request->longitude, $radius);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'listed_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $estates = $query->paginate($perPage);

        return response()->json($estates);
    }

    /**
     * Get single estate by ID
     */
    public function show($id): JsonResponse
    {
        $estate = Estate::with(['amenities', 'schools'])->find($id);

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

        $estate = Estate::create($validated);

        // Attach amenities
        if (!empty($validated['amenity_ids'])) {
            $estate->amenities()->attach($validated['amenity_ids']);
        }

        // Attach schools with distance
        if (!empty($validated['schools'])) {
            $schoolsData = [];
            foreach ($validated['schools'] as $school) {
                $schoolsData[$school['id']] = ['distance_km' => $school['distance_km']];
            }
            $estate->schools()->attach($schoolsData);
        }

        return response()->json($estate->load(['amenities', 'schools']), 201);
    }

    /**
     * Update estate
     */
    public function update(Request $request, $id): JsonResponse
    {
        $estate = Estate::find($id);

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

        $estate->update($validated);

        // Update amenities
        if ($request->has('amenity_ids')) {
            $estate->amenities()->sync($validated['amenity_ids']);
        }

        // Update schools
        if ($request->has('schools')) {
            $schoolsData = [];
            foreach ($validated['schools'] as $school) {
                $schoolsData[$school['id']] = ['distance_km' => $school['distance_km']];
            }
            $estate->schools()->sync($schoolsData);
        }

        return response()->json($estate->load(['amenities', 'schools']));
    }

    /**
     * Delete estate
     */
    public function destroy($id): JsonResponse
    {
        $estate = Estate::find($id);

        if (!$estate) {
            return response()->json(['error' => 'Estate not found'], 404);
        }

        $estate->delete();

        return response()->json(['message' => 'Estate deleted successfully']);
    }

    /**
     * Get estates statistics
     */
    public function stats(): JsonResponse
    {
        return response()->json([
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
        ]);
    }
}

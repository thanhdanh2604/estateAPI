<?php

namespace App\Http\Controllers\Api;

use App\Models\Amenity;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class AmenityController extends Controller
{
    /**
     * Get all amenities
     */
    public function index(Request $request): JsonResponse
    {
        $query = Amenity::query();

        // Search by name
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
        }

        // Pagination
        $perPage = $request->get('per_page', 50);
        $amenities = $query->paginate($perPage);

        return response()->json($amenities);
    }

    /**
     * Get single amenity by ID
     */
    public function show($id): JsonResponse
    {
        $amenity = Amenity::with('estates')->find($id);

        if (!$amenity) {
            return response()->json(['error' => 'Amenity not found'], 404);
        }

        return response()->json($amenity);
    }

    /**
     * Create new amenity
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:amenities|max:50',
            'name' => 'required|string|max:100',
        ]);

        $amenity = Amenity::create($validated);

        return response()->json($amenity, 201);
    }

    /**
     * Update amenity
     */
    public function update(Request $request, $id): JsonResponse
    {
        $amenity = Amenity::find($id);

        if (!$amenity) {
            return response()->json(['error' => 'Amenity not found'], 404);
        }

        $validated = $request->validate([
            'code' => 'sometimes|string|unique:amenities,code,' . $id . '|max:50',
            'name' => 'sometimes|string|max:100',
        ]);

        $amenity->update($validated);

        return response()->json($amenity);
    }

    /**
     * Delete amenity
     */
    public function destroy($id): JsonResponse
    {
        $amenity = Amenity::find($id);

        if (!$amenity) {
            return response()->json(['error' => 'Amenity not found'], 404);
        }

        $amenity->delete();

        return response()->json(['message' => 'Amenity deleted successfully']);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class SchoolController extends Controller
{
    /**
     * Get all schools with filters
     */
    public function index(Request $request): JsonResponse
    {
        $query = School::query();

        // Filter by level
        if ($request->has('level')) {
            $query->byLevel($request->level);
        }

        // Filter by district
        if ($request->has('district')) {
            $query->byDistrict($request->district);
        }

        // Search by name
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $schools = $query->paginate($perPage);

        return response()->json($schools);
    }

    /**
     * Get single school by ID
     */
    public function show($id): JsonResponse
    {
        $school = School::with('estates')->find($id);

        if (!$school) {
            return response()->json(['error' => 'School not found'], 404);
        }

        return response()->json($school);
    }

    /**
     * Create new school
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|in:preschool,primary,secondary,high',
            'district' => 'required|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $school = School::create($validated);

        return response()->json($school, 201);
    }

    /**
     * Update school
     */
    public function update(Request $request, $id): JsonResponse
    {
        $school = School::find($id);

        if (!$school) {
            return response()->json(['error' => 'School not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'level' => 'sometimes|in:preschool,primary,secondary,high',
            'district' => 'sometimes|string|max:100',
            'latitude' => 'sometimes|numeric|between:-90,90',
            'longitude' => 'sometimes|numeric|between:-180,180',
        ]);

        $school->update($validated);

        return response()->json($school);
    }

    /**
     * Delete school
     */
    public function destroy($id): JsonResponse
    {
        $school = School::find($id);

        if (!$school) {
            return response()->json(['error' => 'School not found'], 404);
        }

        $school->delete();

        return response()->json(['message' => 'School deleted successfully']);
    }

    /**
     * Get schools statistics
     */
    public function stats(): JsonResponse
    {
        return response()->json([
            'total_schools' => School::count(),
            'by_level' => School::selectRaw('level, count(*) as count')
                ->groupBy('level')
                ->get(),
            'by_district' => School::selectRaw('district, count(*) as count')
                ->groupBy('district')
                ->get(),
        ]);
    }
}

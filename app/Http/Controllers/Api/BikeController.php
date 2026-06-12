<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bike;
use Illuminate\Http\Request;

class BikeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Bike::query();

        if ($request->has('featured')) {
            $query->where('is_featured', filter_var($request->featured, FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->has('showcase')) {
            $query->where('is_showcase', filter_var($request->showcase, FILTER_VALIDATE_BOOLEAN));
        }

        return response()->json($query->orderBy('id', 'desc')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'engine' => 'required|string|max:255',
            'top_speed' => 'required|string|max:255',
            'rating' => 'nullable|integer|min:1|max:5',
            'image' => 'nullable|string',
            'alt' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_featured' => 'boolean',
            'is_showcase' => 'boolean',
        ]);

        $bike = Bike::create($validated);

        return response()->json([
            'message' => 'Bike created successfully',
            'bike' => $bike
        ], 210); // 201 Created
    }

    /**
     * Display the specified resource.
     */
    public function show(Bike $bike)
    {
        return response()->json($bike);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bike $bike)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'engine' => 'required|string|max:255',
            'top_speed' => 'required|string|max:255',
            'rating' => 'nullable|integer|min:1|max:5',
            'image' => 'nullable|string',
            'alt' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_featured' => 'boolean',
            'is_showcase' => 'boolean',
        ]);

        $bike->update($validated);

        return response()->json([
            'message' => 'Bike updated successfully',
            'bike' => $bike
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bike $bike)
    {
        $bike->delete();

        return response()->json([
            'message' => 'Bike deleted successfully'
        ]);
    }
}

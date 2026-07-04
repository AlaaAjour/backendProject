<?php

namespace App\Http\Controllers;

use App\Models\Resources;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierController extends Controller
{
     public function index()
    {
        $resources = Resources::where('user_id', Auth::id())
            ->latest()
            ->get();

        return response()->json($resources);
    }

    /**
     * Store a new resource.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'image' => 'required|string|max:255',
        ]);

        $resource = Resources::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'description' => $validated['description'],
            'quantity' => $validated['quantity'],
            'price' => $validated['price'],
            'unit' => $validated['unit'],
            'image' => $validated['image'],
            'status' => 'available',
        ]);

        return response()->json([
            'message' => 'Resource created successfully.',
            'resource' => $resource
        ], 201);
    }

    /**
     * Show one resource.
     */
    public function show(Resources $resource)
    {
        if ($resource->user_id != Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json($resource);
    }

    /**
     * Update resource.
     */
    public function update(Request $request, Resources $resource)
    {
        if ($resource->user_id != Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'quantity' => 'sometimes|integer|min:1',
            'price' => 'sometimes|numeric|min:0',
            'unit' => 'sometimes|string|max:50',
            'image' => 'sometimes|string|max:255',
            'status' => 'sometimes|in:available,unavailable',
        ]);

        $resource->update($validated);

        return response()->json([
            'message' => 'Resource updated successfully.',
            'resource' => $resource
        ]);
    }

    /**
     * Delete resource.
     */
    public function destroy(Resources $resource)
    {
        if ($resource->user_id != Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $resource->delete();

        return response()->json([
            'message' => 'Resource deleted successfully.'
        ]);
    }
}

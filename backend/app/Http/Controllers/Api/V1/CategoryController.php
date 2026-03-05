<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->where('user_id', auth()->user()->id)
            ->get();

        return response()->json([
            'data' => $categories
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
            'color_code' => 'nullable|string|max:50',
        ]);

        $category = Category::create([
            'user_id' => auth()->user()->id,
            'name' => $data['name'],
            'type' => $data['type'],
            'color_code' => $data['color_code'] ?? null,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Category created',
            'data' => $category
        ], 201);
    }

    public function destroy(Category $category)
    {
        if ($category->user_id !== auth()->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $category->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Category destroyed'
        ], 200);
    }
}

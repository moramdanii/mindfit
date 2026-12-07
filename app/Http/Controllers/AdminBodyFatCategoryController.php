<?php

namespace App\Http\Controllers;

use App\Models\BodyFatCategory;
use Illuminate\Http\Request;

class AdminBodyFatCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = BodyFatCategory::ordered()->get();
        return view('admin.bodyfat.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.bodyfat.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|in:M,F',
            'min_percentage' => 'required|numeric|min:0|max:100',
            'max_percentage' => 'nullable|numeric|min:0|max:100|gte:min_percentage',
            'exercise_recommendation' => 'required|string',
            'nutrition_recommendation' => 'nullable|string',
            'description' => 'nullable|string',
            'order' => 'required|integer|min:0',
        ]);

        BodyFatCategory::create($validated);

        return redirect()->route('admin.bodyfat-category.index')
            ->with('success', 'Kategori Body Fat berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = BodyFatCategory::findOrFail($id);
        return view('admin.bodyfat.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = BodyFatCategory::findOrFail($id);
        return view('admin.bodyfat.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = BodyFatCategory::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|in:M,F',
            'min_percentage' => 'required|numeric|min:0|max:100',
            'max_percentage' => 'nullable|numeric|min:0|max:100|gte:min_percentage',
            'exercise_recommendation' => 'required|string',
            'nutrition_recommendation' => 'nullable|string',
            'description' => 'nullable|string',
            'order' => 'required|integer|min:0',
        ]);

        $category->update($validated);

        return redirect()->route('admin.bodyfat-category.index')
            ->with('success', 'Kategori Body Fat berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = BodyFatCategory::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.bodyfat-category.index')
            ->with('success', 'Kategori Body Fat berhasil dihapus!');
    }
}

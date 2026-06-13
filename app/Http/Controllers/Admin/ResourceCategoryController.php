<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResourceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ResourceCategoryController extends Controller
{
    public function index()
    {
        $categories = ResourceCategory::withCount('resources')
            ->orderBy('sort_order')
            ->get();

        return view('admin.resources.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.resources.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:7',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        ResourceCategory::create($validated);

        return redirect()->route('admin.resources.categories')
            ->with('success', __('Resource category created!'));
    }

    public function edit(ResourceCategory $resourceCategory)
    {
        return view('admin.resources.categories.edit', compact('resourceCategory'));
    }

    public function update(Request $request, ResourceCategory $resourceCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:7',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        $resourceCategory->update($validated);

        return redirect()->route('admin.resources.categories')
            ->with('success', __('Resource category updated!'));
    }

    public function destroy(ResourceCategory $resourceCategory)
    {
        if ($resourceCategory->resources()->exists()) {
            return back()->with('error', __('Cannot delete category with resources.'));
        }

        $resourceCategory->delete();

        return redirect()->route('admin.resources.categories')
            ->with('success', __('Resource category deleted!'));
    }
}

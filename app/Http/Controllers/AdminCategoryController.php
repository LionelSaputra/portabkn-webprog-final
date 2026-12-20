<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('events')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'badge_color' => ['required', 'in:primary,info,success,warning,danger,secondary'],
        ]);

        Category::create([
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug($validated['name']),
            'badge_color' => $validated['badge_color'],
        ]);

        return redirect()->route('admin.categories.index')->with('success', __('app.category_created'));
    }

    public function edit(Category $category)
    {
        $categories = Category::withCount('events')->orderBy('name')->get();
        $editingCategory = $category;

        return view('admin.categories.index', compact('categories', 'editingCategory'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
            'badge_color' => ['required', 'in:primary,info,success,warning,danger,secondary'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug($validated['name'], $category->id),
            'badge_color' => $validated['badge_color'],
        ]);

        return redirect()->route('admin.categories.index')->with('success', __('app.category_updated'));
    }

    public function destroy(Category $category)
    {
        if ($category->events()->exists()) {
            return redirect()->route('admin.categories.index')->with('error', __('app.category_in_use'));
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', __('app.category_deleted'));
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'kategori';
        $slug = $base;
        $n = 2;

        while (Category::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }
}

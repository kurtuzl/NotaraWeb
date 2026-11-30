<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /** CREATE a category. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:categories,name'],
            'icon' => ['nullable', 'string', 'max:16'],
        ]);

        $data['icon'] = $data['icon'] ?: '📁';
        $category = Category::create($data);

        return redirect()->route('notes.index', ['category' => $category->id])
            ->with('success', "Category \"{$category->name}\" created.");
    }

    /** UPDATE (rename / change icon) a category. */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('categories', 'name')->ignore($category->id)],
            'icon' => ['nullable', 'string', 'max:16'],
        ]);

        $data['icon'] = $data['icon'] ?: '📁';
        $category->update($data);

        return back()->with('success', 'Category updated.');
    }

    /** DELETE a category. Its notes are kept and become uncategorized. */
    public function destroy(Category $category): RedirectResponse
    {
        $name = $category->name;
        $category->delete();

        return redirect()->route('notes.index')
            ->with('success', "Category \"{$name}\" deleted. Its notes were kept.");
    }
}

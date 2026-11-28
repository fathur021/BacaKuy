<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display the category list.
     */
    public function index()
    {
        $categories = Category::withCount('posts')->latest()->paginate(10);

        return view('categories.index', compact('categories'));
    }

    /**
     * Show the category creation form.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a new category.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|max:255',
            'slug' => 'required|unique:categories',
        ]);

        Category::create($validate);

        return redirect()->route('categories.index')->with('success', 'Category Created Successfully');
    }

    /**
     * Show the category edit form.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the given category.
     */
    public function update(Request $request, Category $category)
    {
        $validate = $request->validate([
            'name' => 'required|max:255',
            'slug' => 'required|unique:categories,slug,'.$category->id,
        ]);

        $category->update($validate);

        return redirect()->route('categories.index')->with('success', 'Category Updated Successfully');
    }

    /**
     * Delete the given category.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category Deleted Successfully');
    }
}

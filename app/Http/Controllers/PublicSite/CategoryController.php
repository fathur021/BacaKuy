<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Contracts\View\View;

class CategoryController extends Controller
{
    /**
     * Display published articles in a category.
     */
    public function show(Category $category): View
    {
        $posts = $category->posts()
            ->with('user')
            ->where('status', 'publish')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->get();

        return view('categories.show', compact('category', 'posts'));
    }
}

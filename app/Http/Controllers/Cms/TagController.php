<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Contracts\View\View;

class TagController extends Controller
{
    /**
     * Display tag statistics derived from categories.
     */
    public function tags(): View
    {
        $tags = Category::withCount([
            'posts as articles_count' => fn ($query) => $query->where('posts.status', 'publish'),
        ])
            ->latest()
            ->get()
            ->map(fn (Category $category): array => [
                'category' => $category,
                'name' => '#'.$category->name,
                'slug' => $category->slug,
                'status' => $category->articles_count >= 2 ? 'Trending' : 'Standar',
                'articles' => $category->articles_count,
                'responses' => Comment::where('status', 'approved')
                    ->whereHas('post', fn ($query) => $query->where('category_id', $category->id))
                    ->count(),
            ]);

        return view('cms.tags', compact('tags'));
    }
}

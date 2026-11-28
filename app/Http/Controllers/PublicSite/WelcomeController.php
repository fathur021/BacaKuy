<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $posts = Post::with(['category', 'user'])
            ->where('status', 'publish')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        $categories = Category::query()
            ->withCount(['posts as posts_count' => fn ($query) => $query->where('posts.status', 'publish')])
            ->with('latestPublishedImagePost')
            ->orderBy('name')
            ->get();

        return view('welcome', compact('posts', 'categories'));
    }
}

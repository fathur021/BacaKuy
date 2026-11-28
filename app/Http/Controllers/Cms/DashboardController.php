<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;

use App\Models\Category;
use App\Models\Post;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        $userId = auth()->id();

        $stats = [
            'total' => Post::where('user_id', $userId)->count(),
            'publish' => Post::where('user_id', $userId)->where('status', 'publish')->count(),
            'draft' => Post::where('user_id', $userId)->where('status', 'draft')->count(),
            'categories' => Category::count(),
        ];

        $latestPosts = Post::with('category')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'latestPosts'));
    }
}

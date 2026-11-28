<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\SiteSetting;
use Illuminate\Http\Response;

class FeedController extends Controller
{
    /**
     * Generate the RSS feed of published articles.
     */
    public function index(): Response
    {
        $judul = SiteSetting::query()
            ->where('key', 'site_name')
            ->value('value') ?: config('app.name', 'BacaKuy');

        $posts = Post::query()
            ->where('status', 'publish')
            ->with('category')
            ->latest('published_at')
            ->take(20)
            ->get();

        return response()
            ->view('feed.index', compact('judul', 'posts'))
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}

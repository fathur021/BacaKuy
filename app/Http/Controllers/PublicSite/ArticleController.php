<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class ArticleController extends Controller
{
    /**
     * Menampilkan detail satu artikel untuk publik.
     * Post yang masih draft tidak boleh terlihat oleh pengunjung.
     */
    public function show(Post $post): View
    {
        abort_unless($post->status === 'publish', 404);

        $post->load(['category', 'user']);

        $related = Post::with('category')
            ->where('status', 'publish')
            ->whereKeyNot($post->id)
            ->when($post->category_id, fn ($query) => $query->where('category_id', $post->category_id))
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->take(4)
            ->get();

        $comments = $post->comments()
            ->with('user')
            ->approved()
            ->latest()
            ->get();

        return view('articles.show', compact('post', 'related', 'comments'));
    }
}

<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;

use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function index(): View
    {
        $posts = Post::with(['category', 'user'])
            ->where('status', 'draft')
            ->latest()
            ->paginate(10);

        return view('reviews.index', compact('posts'));
    }

    public function approve(Post $post): RedirectResponse
    {
        abort_unless($post->status === 'draft', 404);

        $post->update([
            'status' => 'publish',
            'published_at' => now(),
        ]);

        return back()->with('success', 'Artikel berhasil disetujui dan diterbitkan.');
    }
}

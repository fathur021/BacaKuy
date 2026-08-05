<?php

namespace App\Http\Controllers;

use App\Models\Post;

class ArticleController extends Controller
{
    /**
     * Menampilkan detail satu artikel untuk publik.
     * Post yang masih draft tidak boleh terlihat oleh pengunjung.
     */
    public function show(Post $post)
    {
        abort_unless($post->status === 'publish', 404);

        return view('articles.show', ['post' => $post]);
    }
}

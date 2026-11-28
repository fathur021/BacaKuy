<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Contracts\View\View;

class MediaController extends Controller
{
    /**
     * Display the media library.
     */
    public function media(): View
    {
        $media = Post::whereNotNull('image')
            ->latest()
            ->get(['title', 'image', 'created_at']);

        return view('cms.media', compact('media'));
    }
}

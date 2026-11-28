<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Store a guest or member comment for moderation.
     */
    public function store(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->status === 'publish', 404);

        $rules = [
            'body' => ['required', 'string', 'max:1000'],
            'website' => ['prohibited'],
        ];

        if (! auth()->check()) {
            $rules['guest_name'] = ['required', 'string', 'max:80'];
            $rules['guest_email'] = ['required', 'email', 'max:150'];
        }

        $validated = $request->validate($rules);

        $post->comments()->create([
            'user_id' => auth()->id(),
            'guest_name' => auth()->check() ? null : $validated['guest_name'],
            'guest_email' => auth()->check() ? null : $validated['guest_email'],
            'body' => $validated['body'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Komentar terkirim dan menunggu moderasi redaksi.');
    }
}

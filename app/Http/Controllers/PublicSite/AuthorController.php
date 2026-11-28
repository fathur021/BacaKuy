<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;

use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\View\View;

class AuthorController extends Controller
{
    public function show(User $user): View
    {
        $posts = Post::with('category')
            ->where('user_id', $user->id)
            ->where('status', 'publish')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate(9);

        $otherAuthors = User::whereKeyNot($user->id)->take(3)->get();

        return view('authors.show', compact('user', 'posts', 'otherAuthors'));
    }
}

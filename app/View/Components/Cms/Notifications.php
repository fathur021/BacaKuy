<?php

namespace App\View\Components\Cms;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Notifications extends Component
{
    public int $pendingComments;

    public int $draftPosts;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->pendingComments = Comment::where('status', 'pending')->count();
        $this->draftPosts = Post::where('status', 'draft')->count();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('components.cms.notifications');
    }
}

<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Display the comment moderation queue.
     */
    public function comments(Request $request): View
    {
        $status = in_array($request->query('status'), ['pending', 'approved', 'rejected'], true)
            ? $request->query('status')
            : 'all';

        $comments = Comment::with(['post', 'user'])
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('cms.comments', [
            'comments' => $comments,
            'status' => $status,
            'pendingCount' => Comment::where('status', 'pending')->count(),
            'approvedCount' => Comment::where('status', 'approved')->count(),
            'rejectedCount' => Comment::where('status', 'rejected')->count(),
        ]);
    }

    /**
     * Approve a pending comment.
     */
    public function approve(Comment $comment): RedirectResponse
    {
        abort_unless($comment->status === 'pending', 404);

        $comment->update(['status' => 'approved']);

        return back()->with('success', 'Komentar disetujui dan tampil di artikel.');
    }

    /**
     * Reject a pending comment.
     */
    public function reject(Comment $comment): RedirectResponse
    {
        abort_unless($comment->status === 'pending', 404);

        $comment->update(['status' => 'rejected']);

        return back()->with('success', 'Komentar ditolak.');
    }
}

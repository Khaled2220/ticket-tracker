<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexCommentRequest;
use App\Http\Requests\DestroyCommentRequest;
use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Ticket;
use App\Services\CommentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function __construct(private CommentService $commentService)
    {
        //
    }

    public function index(IndexCommentRequest $request, Ticket $ticket): View
    {
        $comments = $this->commentService->getByTicket($ticket);

        return view('comments.index', compact('ticket', 'comments'));
    }

    public function store(StoreCommentRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->commentService->create($ticket, $request->user(), $request->validated());

        return back()->with('success', 'Comment added successfully.');
    }

    public function destroy(DestroyCommentRequest $request, Comment $comment): RedirectResponse
    {
        $this->commentService->delete($comment);

        return back()->with('success', 'Comment deleted successfully.');
    }
}

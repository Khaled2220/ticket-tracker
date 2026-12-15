<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexCommentRequest;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Ticket;
use App\Services\CommentService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CommentController extends Controller
{
    public function __construct(private CommentService $commentService)
    {
        //
    }

    public function index(IndexCommentRequest $request, Ticket $ticket): AnonymousResourceCollection
    {
        $comments = $this->commentService->getByTicket($ticket);

        return CommentResource::collection($comments);
    }

    public function store(StoreCommentRequest $request, Ticket $ticket): CommentResource
    {
        $comment = $this->commentService->create($ticket,$request->user(),$request->validated());

        return new CommentResource($comment);
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\DestroyCommentRequest;
use Illuminate\Http\JsonResponse;
use App\Models\Comment;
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
        $comment = $this->commentService->create($ticket,$request,$request->validated());

        return new CommentResource($comment);
    }

    public function destroy(DestroyCommentRequest $request, Comment $comment): JsonResponse
    {
        $this->commentService->delete($comment);

        return response()->json(['message' => 'Comment deleted successfully.',]);
    }
}
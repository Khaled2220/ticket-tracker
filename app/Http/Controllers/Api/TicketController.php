<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\DestroyTicketRequest;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\IndexTicketRequest;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TicketController extends Controller
{
    public function __construct(private TicketService $ticketService) 
    {
        //
    }

    public function index(IndexTicketRequest $request): AnonymousResourceCollection
    {
        $tickets = $this->ticketService->getVisibleTo($request,$request->validated());

        return TicketResource::collection($tickets);
    }

    public function show(Ticket $ticket): TicketResource
    {
        return new TicketResource($this->ticketService->getDetails($ticket));
    }

    public function store(StoreTicketRequest $request): TicketResource
    {
        $ticket = $this->ticketService->create($request,$request->validated());

        return new TicketResource($ticket);
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket): TicketResource
    {
        $ticket = $this->ticketService->update($ticket,$request->validated());

        return new TicketResource($ticket);
    }

    public function updateStatus(UpdateTicketStatusRequest $request, Ticket $ticket): TicketResource
    {
        $ticket = $this->ticketService->updateStatus($ticket,$request->validated());

        return new TicketResource($ticket);
    }

    public function destroy(DestroyTicketRequest $request, Ticket $ticket): JsonResponse
    {
        $this->ticketService->delete($ticket);

        return response()->json(['message' => 'Ticket deleted successfully.',]);
    }
}
 
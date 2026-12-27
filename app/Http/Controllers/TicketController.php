<?php

namespace App\Http\Controllers;

use App\Services\ProjectService;
use App\Http\Requests\DestroyTicketRequest;
use App\Http\Requests\IndexTicketRequest;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(private TicketService $ticketService, private ProjectService $projectService)
    {
        //
    }

    public function index(IndexTicketRequest $request): View
    {
        $tickets = $this->ticketService->getVisibleTo($request, $request->validated());

        $projects = $this->projectService->getForTicketForm($request);

        return view('tickets.index', compact('tickets', 'projects'));
    }

    public function create(Request $request): View
    {
        $projects = $this->projectService->getForTicketForm($request);

        return view('tickets.create', compact('projects'));
    }

    public function edit(Ticket $ticket): View
    {
        return view('tickets.edit', compact('ticket'));
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $this->ticketService->create($request, $request->validated());

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket created successfully.');
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->ticketService->update($ticket, $request->validated());

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket updated successfully.');
    }

    public function updateStatus(UpdateTicketStatusRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->ticketService->updateStatus($ticket, $request->validated());

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket status updated successfully.');
    }

    public function destroy(DestroyTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->ticketService->delete($ticket);

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket deleted successfully.');
    }

    public function myTickets(IndexTicketRequest $request): View
    {
        $tickets = $this->ticketService->getMyTickets($request, $request->validated());

        $projects = $this->projectService->getForTicketForm($request);

        return view('tickets.index', compact('tickets', 'projects'));
    }
}


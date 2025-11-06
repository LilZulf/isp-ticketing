<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TicketService;

class TicketController extends Controller
{
    protected $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }

    public function index(Request $request)
    {
        return $this->ticketService->getData(
            $request->query('search_field'),
            $request->query('search'),
            $request->query('per_page', 25),
            $request->query('fields', ['*']),
            $request->query('sort_by', 'created_at'),
            $request->query('sort_order', 'desc')
        );
    }

    public function show(string $id)
    {
        return $this->ticketService->findById($id);
    }

    public function store(Request $request)
    {
        return $this->ticketService->create($request->all());
    }

    public function update(Request $request, string $id)
    {
        return $this->ticketService->update($id, $request->all());
    }

    public function updateEvidence(Request $request, string $id)
    {
        return $this->ticketService->updateEvidence($id, $request->file('evidence'));
    }


    public function destroy(string $id)
    {
        return $this->ticketService->delete($id);
    }

    public function assignTicket(Request $request, string $id)
    {
        return $this->ticketService->assignTicket($id, $request->all());
    }

    public function changeStatus(Request $request, string $id)
    {
        return $this->ticketService->changeStatus($id, $request->all());
    }

    public function getCustomerPackages(Request $request)
    {
        return $this->ticketService->getCustomerPackages(
            null,
            $request->query('search')
        );
    }
}

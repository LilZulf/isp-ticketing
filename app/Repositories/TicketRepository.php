<?php
namespace App\Repositories;

use App\Interfaces\TicketRepositoryInterface;
use App\Models\Ticket;
use App\Models\TicketLog;

class TicketRepository implements TicketRepositoryInterface
{
    public function create(array $data)
    {
        // Generate ticket number otomatis
        $data['ticket_number'] = $this->generateTicketNumber();

        return Ticket::create($data);
    }

    public function findById(string $id)
    {
        return Ticket::with([
            'ticketLogs',
            'creator',
            'assignee',
            'customerPackage',
            'customerPackage.customer',
            'customerPackage.package'
        ])->find($id);
    }

    public function update(string $id, array $data)
    {
        $ticket = Ticket::findOrFail($id);
        if ($ticket) {
            $ticket->fill($data);
            $ticket->save();
        }
        return $ticket;
    }

    public function delete(string $id)
    {
        $ticket = Ticket::find($id);
        if ($ticket) {
            $ticket->delete();
            return true;
        }
        return false;
    }
    public function getData($search_field = null, $search = null, $per_page = 25, $fields = ['*'], $sort_by = 'created_at', $sort_order = 'desc')
    {
        $query = Ticket::query();

        $query->select($fields)->with([
            'creator:id,full_name,email',
            'assignee:id,full_name,email'
        ]);


        if ($search_field && $search) {
            $query->where($search_field, 'LIKE', "%{$search}%");
        }

        if (!$search_field && $search) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    ->orWhere('status', 'LIKE', "%{$search}%")
                    ->orWhere('ticket_number', 'LIKE', "%{$search}%")
                    ->orWhere('severity', 'LIKE', "%{$search}%");
            });
        }

        $query->orderBy($sort_by, $sort_order);

        return $query->latest()->paginate($per_page);
    }
    public function createLog(string $ticket_id, array $data)
    {
        $data['ticket_id'] = $ticket_id;
        return TicketLog::create($data);
    }

    /**
     * Generate nomor ticket unik
     * Format contoh: TCK-20251105-0001
     */
    private function generateTicketNumber(): string
    {
        $prefix = 'TCK-' . now()->format('Ymd') . '-';

        // Ambil nomor terakhir dari hari yang sama
        $latestTicket = Ticket::whereDate('created_at', now()->toDateString())
            ->orderBy('ticket_number', 'desc')
            ->first();

        $lastNumber = 0;

        if ($latestTicket && preg_match('/(\d+)$/', $latestTicket->ticket_number, $matches)) {
            $lastNumber = (int) $matches[1];
        }

        $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        return $prefix . $nextNumber;
    }

    public function getCustomerPackages($search_field = null, $search = null)
    {
        $query = \App\Models\CustomerPackage::query();

        if ($search_field && $search) {
            $query->where($search_field, 'LIKE', "%{$search}%");
        }

        if (!$search_field && $search) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'LIKE', "%{$search}%")
                    ->orWhere('package_id', 'LIKE', "%{$search}%")
                    ->orWhere('customer_id', 'LIKE', "%{$search}%")
                    ->orWhereHas('customer', function ($query) use ($search) {
                        $query->where('full_name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('package', function ($query) use ($search) {
                        $query->where('name', 'LIKE', "%{$search}%");
                    });
            });
        }

        return $query->with(['customer', 'package'])->get();
    }
}


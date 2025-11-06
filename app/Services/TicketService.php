<?php

namespace App\Services;

use App\Interfaces\TicketRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Validation\Rule;

use InvalidArgumentException;

class TicketService
{
    protected $ticketRepository;

    public function __construct(TicketRepositoryInterface $ticketRepository)
    {
        $this->ticketRepository = $ticketRepository;
    }

    /**
     * Ambil semua ticket (dengan pagination, search, sorting)
     */
    public function getData($search_field = null, $search = null, $per_page = 25, $fields = ['*'], $sort_by = 'created_at', $sort_order = 'desc')
    {
        try {
            [$fields, $sort_by, $sort_order, $search_field] = validateFieldsAndSort('tickets', $fields, $sort_by, $sort_order, $search_field);
        } catch (InvalidArgumentException $e) {
            return errorResponse($e->getMessage(), 422);
        }

        $tickets = $this->ticketRepository->getData($search_field, $search, $per_page, $fields, $sort_by, $sort_order);
        return paginateResponse($tickets);
    }

    /**
     * Ambil ticket berdasarkan ID
     */
    public function findById(string $id)
    {
        try {
            $ticket = $this->ticketRepository->findById($id);
        } catch (\Throwable $e) {
            return errorResponse('Ticket tidak ditemukan atau kamu tidak memiliki akses.', 404);
        }

        return successResponse($ticket, 'Ticket ditemukan.');
    }

    /**
     * Buat ticket baru
     */
    public function create(array $data)
    {
        $user = Auth::guard('api')->user();

        $validator = Validator::make($data, [
            'customer_package_id' => 'required|exists:customer_packages,id',
            'description' => 'required|string',
            'severity' => 'in:low,medium,high',
            'evidence' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return errorResponse('Error validasi data.', 422, $validator->errors());
        }

        if ($user->role === 'noc') {
            return errorResponse('Hanya Customer Service dan Admin yang dapat membuat ticket.', 403);
        }

        // Set data dasar ticket
        $data['created_by'] = $user->id;
        $data['status'] = 'open';
        $data['assigned_to'] = null;

        // Handle upload file (opsional)
        if (isset($data['evidence']) && $data['evidence'] instanceof UploadedFile) {
            // Simpan file ke storage/public/evidences
            $path = $data['evidence']->store('evidences', 'public');
            $data['evidence'] = $path; // Simpan path di database
        }

        $ticket = $this->ticketRepository->create($data);

        // 🔹 Tambahkan log otomatis
        $this->ticketRepository->createLog($ticket->id, [
            'comment' => 'Ticket dibuat oleh ' . $user->full_name,
            'processed_by' => $user->id,
            'last_status' => null,
            'new_status' => 'open',
        ]);

        return successResponse($ticket, 'Ticket berhasil dibuat.');
    }

    /**
     * Update ticket
     */
    public function update(string $id, array $data)
    {
        $user = Auth::guard('api')->user();

        $validator = Validator::make($data, [
            'customer_package_id' => 'sometimes|exists:customer_packages,id',
            'status' => 'sometimes|in:open,in_progress,resolved,closed,archive',
            'severity' => 'sometimes|in:low,medium,high',
            'description' => 'sometimes|string',
            'assigned_to' => 'sometimes|nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return errorResponse('Error validasi data.', 422, $validator->errors());
        }

        $ticket = $this->ticketRepository->findById($id);

        if (!$ticket) {
            return errorResponse('Ticket tidak ditemukan.', 404);
        }

        // Non-admin hanya bisa ubah ticket miliknya
        if ($user->role !== 'admin' && !in_array($user->id, [$ticket->created_by, $ticket->assigned_to])) {
            return errorResponse('Kamu tidak memiliki akses untuk mengubah ticket ini.', 403);
        }


        switch ($user->role) {
            case 'cs':
                $allowedData = [
                    'severity' => $data['severity'] ?? $ticket->severity,
                    'description' => $data['description'] ?? $ticket->description,
                    'evidence' => $data['evidence'] ?? $ticket->evidence,
                    'customer_package_id' => $data['customer_package_id'] ?? $ticket->customer_package_id,
                ];
                $ticket = $this->ticketRepository->update($id, $allowedData);
                break;
            case 'admin':
                // dd($data);
                // Admin bisa ubah apa saja
                $ticket = $this->ticketRepository->update($id, $data);

                // Tambahkan log jika status berubah
                if (isset($data['status']) && $ticket->status !== $data['status']) {
                    $this->ticketRepository->createLog($id, [
                        'comment' => 'Ticket diubah oleh ' . $user->full_name,
                        'proceeded_by' => $user->id,
                        'last_status' => $data['status'],
                        'new_status' => $ticket->status,
                    ]);
                }

                break;
            default:
                return errorResponse('Anda tidak memiliki akses!', 403);
        }


        return successResponse($ticket, 'Ticket berhasil diperbarui.');
    }

    public function updateEvidence(string $id, UploadedFile $file)
    {
        $user = Auth::guard('api')->user();
        if (!$user) {
            return errorResponse('User tidak terautentikasi.', 401);
        }

        $ticket = $this->ticketRepository->findById($id);
        if (!$ticket) {
            return errorResponse('Ticket tidak ditemukan.', 404);
        }

        // Simpan file ke storage/public/evidences
        $path = $file->store('evidences', 'public');

        $ticket = $this->ticketRepository->update($id, ['evidence' => $path]);

        return successResponse($ticket, 'Evidence ticket berhasil diperbarui.');
    }

    public function assignTicket(string $id, array $data)
    {
        $user = Auth::guard('api')->user();
        if (!$user) {
            return errorResponse('User tidak terautentikasi.', 401);
        }

        $ticket = $this->ticketRepository->findById($id);
        if (!$ticket) {
            return errorResponse('Ticket tidak ditemukan.', 404);
        }

        try {
            $staff_id = $this->determineStaffId($user, $data);
        } catch (InvalidArgumentException $e) {
            return errorResponse($e->getMessage(), 422);
        }

        $ticket = $this->ticketRepository->update($id, ['assigned_to' => $staff_id]);

        return successResponse($ticket, 'Ticket berhasil ditetapkan.');
    }

    private function determineStaffId($user, array $data)
    {
        switch ($user->role) {
            case 'admin':
            case 'cs':
                // dd($data);
                $staff_id = $data['staff_id'] ?? null;
                if (!$staff_id)
                    throw new InvalidArgumentException('staff_id wajib diisi oleh Customer Service.');

                $staff = User::where('id', $staff_id)->where('role', 'noc')->first();
                if (!$staff)
                    throw new InvalidArgumentException('Customer Service hanya dapat menetapkan ticket ke staff NOC.');
                return $staff->id;

            case 'noc':
                return $user->id;

            default:
                return 'Anda tidak memiliki akses!';
        }
    }

    public function changeStatus(string $id, array $data)
    {
        $validator = Validator::make($data, [
            'next_status' => [
                'required',
                Rule::in(['open', 'in_progress', 'resolved', 'closed', 'archive']),
            ],
        ]);

        if ($validator->fails()) {
            return errorResponse('Error validasi data.', 422, $validator->errors());
        }

        $next_status = $data['next_status'] ?? null;
        $user = Auth::guard('api')->user();
        $ticket = $this->ticketRepository->findById($id);
        if (!$ticket) {
            return errorResponse('Ticket tidak ditemukan.', 404);
        }

        $validTransitions = [
            'open' => ['in_progress'],
            'in_progress' => ['resolved'],
            'resolved' => ['closed'],
            'closed' => ['archive'],
            'archive' => [], // tidak bisa pindah
        ];

        $current = $ticket->status;
        if (!isset($validTransitions[$current]) || !in_array($next_status, $validTransitions[$current])) {
            return errorResponse("Tidak bisa pindah dari status '{$current}' ke '{$next_status}'.", 422);
        }

        $ticket = $this->ticketRepository->update($id, ['status' => $next_status]);

        $this->ticketRepository->createLog($id, [
            'comment' => "Status diubah dari {$current} menjadi {$next_status} oleh {$user->full_name}.",
            'proceeded_by' => $user->id,
            'last_status' => $current,
            'new_status' => $next_status,
        ]);
        return successResponse($ticket, "Status berhasil diubah menjadi {$next_status}.");
    }


    /**
     * Hapus ticket (hanya admin & assigned staff)
     */
    public function delete(string $id)
    {
        $user = Auth::guard('api')->user();

        $ticket = $this->ticketRepository->findById($id);
        if (!$ticket) {
            return errorResponse('Ticket tidak ditemukan.', 404);
        }

        if ($user->role !== 'admin' && $ticket->assigned_to !== $user->id) {
            return errorResponse('Hanya admin atau assigned staff yang dapat menghapus ticket.', 403);
        }

        $this->ticketRepository->delete($id);

        // $this->ticketRepository->createLog($id, [
        //     'action' => 'deleted',
        //     'message' => "Ticket dihapus oleh {$user->name}",
        //     'user_id' => $user->id,
        // ]);

        return successResponse(null, 'Ticket berhasil dihapus.');
    }

    public function getCustomerPackages($search_field = null, $search = null)
    {
        $packages = $this->ticketRepository->getCustomerPackages($search_field, $search);
        return successResponse($packages, 'Customer packages retrieved successfully.');
    }
}

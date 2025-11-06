<?php

namespace App\Services;

use App\Interfaces\CustomerRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

class CustomerService
{
    protected $customerRepository;

    public function __construct(CustomerRepositoryInterface $customerRepository)
    {
        $this->customerRepository = $customerRepository;
    }

    public function getData($search = null, $per_page = 25, $fields = ['*'], $sort_by = 'created_at', $sort_order = 'desc')
    {
        try {
            [$fields, $sort_by, $sort_order] = validateFieldsAndSort('customers', $fields, $sort_by, $sort_order);
        } catch (InvalidArgumentException $e) {
            return errorResponse($e->getMessage(), 422);
        }

        // Ambil data lewat repository
        $customers = $this->customerRepository->getData($search, $per_page, $fields, $sort_by, $sort_order);

        // Response standar JSON
        return paginateResponse($customers);
    }

    public function findById(string $id)
    {
        try {
            $data = $this->customerRepository->findById($id);
        } catch (\Throwable $e) {
            return errorResponse('Customer tidak ditemukan.', 404);
        }


        return successResponse($data, 'Customer ditemukan.');
    }

    public function create(array $data)
    {


        $validator = Validator::make($data, [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone_number' => 'nullable|string|max:20'
        ]);

        if ($validator->fails()) {
            return errorResponse('Error Validasi', 422, $validator->errors());
        }

        $customer = $this->customerRepository->create($data);
        return successResponse($customer, 'Customer berhasil dibuat.');
    }

    public function update(string $id, array $data)
    {


        $validator = Validator::make($data, [
            'full_name' => 'sometimes|required|string|max:255',
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('customers', 'email')->ignore($id, 'id')
            ],
            'phone_number' => 'sometimes|nullable|string|max:20'
        ]);

        if ($validator->fails()) {
            return errorResponse('Error Validasi', 422, $validator->errors());
        }

        if (empty($data)) {
            return errorResponse('Tidak ada data yang diperbarui.', 422);
        }

        $customer = $this->customerRepository->update($id, $data);

        return successResponse($customer, 'Customer berhasil diperbarui.');
    }

    public function delete(string $id)
    {

        try {
            $this->customerRepository->delete($id);
        } catch (\Throwable $e) {
            return errorResponse('Customer tidak ditemukan.', 404);
        }
        return successResponse(null, 'Customer berhasil dihapus.');
    }

    private function authorizeAdmin()
    {
        $user = Auth::guard('api')->user();
        if (!$user || $user->role !== 'admin') {
            abort(errorResponse('Hanya admin yang memiliki akses untuk melakukan operasi ini.', 403));
        }
    }

}

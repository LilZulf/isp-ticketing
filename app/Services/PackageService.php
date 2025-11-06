<?php

namespace App\Services;

use App\Interfaces\PackageRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

class PackageService
{
    protected $packageRepository;

    public function __construct(PackageRepositoryInterface $packageRepository)
    {
        $this->packageRepository = $packageRepository;
    }

    public function getData($search = null, $per_page = 25, $fields = ['*'], $sort_by = 'created_at', $sort_order = 'desc')
    {
        try {
            [$fields, $sort_by, $sort_order] = validateFieldsAndSort('packages', $fields, $sort_by, $sort_order);
        } catch (InvalidArgumentException $e) {
            return errorResponse($e->getMessage(), 422);
        }

        $data = $this->packageRepository->getData($search, $per_page, $fields, $sort_by, $sort_order);
        return paginateResponse($data);
    }

    public function findById(string $id)
    {
        try {
            $data = $this->packageRepository->findById($id);
        } catch (\Throwable $e) {
            return errorResponse('Package tidak ditemukan.', 404);
        }

        return successResponse($data, 'Package ditemukan.');
    }

    public function create(array $data)
    {
       

        $validator = Validator::make($data, [
            'name' => 'required|string|max:255',
            'speed' => 'required|string|max:100',
            'payment_term' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'status' => 'in:active,inactive,archive',
        ]);

        if ($validator->fails()) {
            return errorResponse('Error Validasi', 422, $validator->errors());
        }

        $package = $this->packageRepository->create($data);
        return successResponse($package, 'Package berhasil dibuat.');
    }

    public function update(string $id, array $data)
    {
       

        $validator = Validator::make($data, [
            'name' => 'sometimes|required|string|max:255',
            'speed' => 'sometimes|required|string|max:100',
            'payment_term' => 'sometimes|required|string|max:100',
            'price' => 'sometimes|required|numeric|min:0',
            'status' => 'sometimes|in:active,inactive,archive',
        ]);

        if ($validator->fails()) {
            return errorResponse('Error Validasi', 422, $validator->errors());
        }

        if (empty($data)) {
            return errorResponse('Tidak ada data yang diperbarui.', 422);
        }

        $package = $this->packageRepository->update($id, $data);
        return successResponse($package, 'Package berhasil diperbarui.');
    }

    public function delete(string $id)
    {
       

        try {
            $this->packageRepository->delete($id);
        } catch (\Throwable $e) {
            return errorResponse('Package tidak ditemukan.', 404);
        }

        return successResponse(null, 'Package berhasil dihapus.');
    }

}

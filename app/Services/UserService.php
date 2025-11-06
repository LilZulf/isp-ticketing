<?php

namespace App\Services;

use App\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

class UserService
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getData($search = null, $perPage = 25, $fields = ['*'], $sort_by = 'created_at', $sort_order = 'desc')
    {
        try {
            [$fields, $sort_by, $sort_order] = validateFieldsAndSort('users', $fields, $sort_by, $sort_order);
        } catch (InvalidArgumentException $e) {
            return errorResponse($e->getMessage(), 422);
        }

        $data = $this->userRepository->getData($search, $perPage, $fields, $sort_by, $sort_order);

        return paginateResponse($data);
    }

    public function findById(string $id)
    {
        try {
            $data = $this->userRepository->findById($id);
        } catch (\Throwable $e) {
            return errorResponse("User tidak ditemukan.", 404);
        }

        return successResponse($data, "User ditemukan.");
    }

    public function create(array $data)
    {
        // dd($data);
        $validator = Validator::make($data, [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,cs,noc',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return errorResponse("Error validasi data.", 422, $validator->errors());
        }

        // Hash password
        $data['password'] = bcrypt($data['password']);

        $user = $this->userRepository->create($data);

        return successResponse($user, "User berhasil dibuat.");
    }

    public function update(string $id, array $data)
    {
        $validator = Validator::make($data, [
            'full_name' => 'sometimes|required|string|max:255',
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($id)
            ],
            'role' => 'sometimes|in:admin,cs,noc',
            'password' => 'sometimes|string|min:6',
        ]);

        if ($validator->fails()) {
            return errorResponse("Error validasi data.", 422, $validator->errors());
        }

        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }

        $user = $this->userRepository->update($id, $data);

        return successResponse($user, "User berhasil diperbarui.");
    }

    public function delete(string $id)
    {
        try {
            $this->userRepository->delete($id);
        } catch (\Throwable $e) {
            return errorResponse("User tidak ditemukan.", 404);
        }

        return successResponse(null, "User berhasil dihapus.");
    }

}

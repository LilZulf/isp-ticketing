<?php

namespace App\Repositories;

use App\Interfaces\UserRepositoryInterface;
use App\Models\User;

class UserRepository implements UserRepositoryInterface
{
    public function getData($search = null, $perPage = 25, $fields = ['*'], $sort_by = 'created_at', $sort_order = 'desc')
    {
        $query = User::query();

        $query->select($fields);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $query->orderBy($sort_by, $sort_order);

        return $query->paginate($perPage);
    }

    public function findById(string $id)
    {
        return User::findOrFail($id);
    }

    public function create(array $data)
    {
        return User::create($data);
    }

    public function update(string $id, array $data)
    {
        $user = User::findOrFail($id);
        $user->update($data);
        return $user;
    }

    public function delete(string $id)
    {
        $user = User::findOrFail($id);
        return $user->delete();
    }
}

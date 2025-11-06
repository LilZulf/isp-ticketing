<?php

namespace App\Repositories;

use App\Interfaces\PackageRepositoryInterface;
use App\Models\Package;

class PackageRepository implements PackageRepositoryInterface
{
    public function getData($search = null, $per_page = 25, $fields = ['*'], $sort_by = 'created_at', $sort_order = 'desc')
    {
        $query = Package::query()->select($fields);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('speed', 'LIKE', "%{$search}%")
                    ->orWhere('payment_term', 'LIKE', "%{$search}%");
            });
        }

        return $query->orderBy($sort_by, $sort_order)->paginate($per_page);
    }

    public function findById(string $id)
    {
        return Package::findOrFail($id);
    }

    public function create(array $data)
    {
        return Package::create($data);
    }

    public function update(string $id, array $data)
    {
        $package = Package::findOrFail($id);
        $package->fill($data);
        $package->save();

        return $package;
    }

    public function delete(string $id)
    {
        $package = Package::findOrFail($id);
        return $package->delete();
    }
}

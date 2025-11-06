<?php

namespace App\Repositories;

use App\Interfaces\CustomerRepositoryInterface;
use App\Models\Customer;

class CustomerRepository implements CustomerRepositoryInterface
{
    public function getData($search = null, $per_page = 25, $fields = ['*'], $sort_by = 'created_at', $sort_order = 'desc')
    {
        $query = Customer::query();

        $query->select($fields);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('phone_number', 'LIKE', "%{$search}%");
            });
        }
        $query->orderBy($sort_by, $sort_order);

        return $query->latest()->paginate($per_page);
    }


    public function findById(string $id)
    {
        return Customer::with(['customerPackages.package'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return Customer::create($data);
    }

    public function update(string $id, array $data)
    {
        $customer = Customer::findOrFail($id);
        $customer->fill($data);
        $customer->save();

        return $customer;
    }


    public function delete(string $id)
    {
        $customer = Customer::findOrFail($id);
        return $customer->delete();
    }
}

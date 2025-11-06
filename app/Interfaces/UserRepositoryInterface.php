<?php

namespace App\Interfaces;

interface UserRepositoryInterface
{
    public function getData($search = null, $perPage = 25, $fields = ['*'], $sort_by = 'created_at', $sort_order = 'desc');
    public function findById(string $id);
    public function create(array $data);
    public function update(string $id, array $data);
    public function delete(string $id);
}

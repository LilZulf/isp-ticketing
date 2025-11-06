<?php

namespace App\Interfaces;

interface CustomerRepositoryInterface
{
    public function create(array $data);

    public function findById(string $id);

    public function update(string $id, array $data);
    public function delete(string $id);
    public function getData($search = null, $per_page = 25, $fields = ['*'], $sort_by = 'created_at', $sort_order = 'desc');
}

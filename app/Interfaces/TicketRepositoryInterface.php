<?php

namespace App\Interfaces;

interface TicketRepositoryInterface
{
    public function create(array $data);
    public function findById(string $id);
    public function update(string $id, array $data);
    public function delete(string $id);
    public function getData($search_field = null, $search = null, $per_page = 25, $fields = ['*'], $sort_by = 'created_at', $sort_order = 'desc');
    public function createLog(string $ticket_id, array $data);
    public function getCustomerPackages($search_field = null, $search = null);
}

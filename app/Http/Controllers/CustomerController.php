<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CustomerService;

class CustomerController extends Controller
{
    protected $customerService;

    public function __construct(CustomerService $customerService)
    {
        $this->customerService = $customerService;
    }

    public function index(Request $request)
    {

        return $this->customerService->getData(
            $request->query('search'),
            $request->query('per_page', 25),
            $request->query('fields', ['*']),
            $request->query('sort_by', 'created_at'),
            $request->query('sort_order', 'desc')
        );
    }

    public function show(string $id, Request $request)
    {
        return $this->customerService->findById(
            $id
        );
    }

    public function store(Request $request)
    {
        return $this->customerService->create($request->all());
    }

    public function update(Request $request, string $id)
    {
        return $this->customerService->update($id, $request->all());
    }

    public function destroy(string $id)
    {
        return $this->customerService->delete($id);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PackageService;

class PackageController extends Controller
{
    protected $packageService;

    public function __construct(PackageService $packageService)
    {
        $this->packageService = $packageService;
    }

    public function index(Request $request)
    {
        return $this->packageService->getData(
            $request->query('search'),
            $request->query('per_page', 25),
            $request->query('fields', ['*']),
            $request->query('sort_by', 'created_at'),
            $request->query('sort_order', 'desc')
        );
    }

    public function show(string $id)
    {
        return $this->packageService->findById($id);
    }

    public function store(Request $request)
    {
        return $this->packageService->create($request->all());
    }

    public function update(Request $request, string $id)
    {
        return $this->packageService->update($id, $request->all());
    }

    public function destroy(string $id)
    {
        return $this->packageService->delete($id);
    }
}

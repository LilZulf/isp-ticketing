<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\UserService;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index(Request $request)
    {
        return $this->userService->getData(
            $request->query('search'),
            $request->query('per_page', 25),
            $request->query('fields', ['*']),
            $request->query('sort_by', 'created_at'),
            $request->query('sort_order', 'desc')
        );
    }

    public function show(string $id)
    {
        return $this->userService->findById($id);
    }

    public function store(Request $request)
    {
        return $this->userService->create($request->all());
    }

    public function update(Request $request, string $id)
    {
        return $this->userService->update($id, $request->all());
    }

    public function destroy(string $id)
    {
        return $this->userService->delete($id);
    }
}

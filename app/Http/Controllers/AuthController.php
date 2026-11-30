<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Services\LoginService;
use Illuminate\Http\Request;
class AuthController extends Controller
{
    public function __construct(protected LoginService $loginService)
    {}
    /**
     * Display a listing of the resource.
     */
    public function login(LoginRequest $request) 
    {
        //
        return $this->loginService->login($request->username, $request->password);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function listUser() 
    {
        //
        return $this->loginService->listUser();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function logout(Request $request)
    {
        //
        return $this->loginService->logout();
    }

    /**
     * Display the specified resource.
     */
    public function resetPassword()
    {
        //
        return $this->loginService->resetPassword();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

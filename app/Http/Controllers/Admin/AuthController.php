<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Constant;
use App\Http\Controllers\ResponseController;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends ResponseController
{
    public function showLoginForm()
    {
        $title = 'Admin  login';
        return view('admin.auth.login', ['title' => $title]);
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();
        $user = User::where('email', $credentials['email'])->first();
        if (!$user) {
            return $this->errorResponse('Invalid email or password.', 401);
        }

        if ($user->status != Constant::ACTIVE) {
            return $this->errorResponse('Your account is inactive. Please contact administrator.', 403);
        }


        $roles = $user->roles->pluck('name')->toArray();
        if (!array_intersect($roles, Constant::PANEL_ACCESS_ROLE)) {
            return $this->errorResponse('Access denied. Only Admin or Management Staff can log in.', 403);
        }

        if (!Hash::check($credentials['password'], $user->password)) {
            return $this->errorResponse('Invalid email or password.', 401);
        }
        Auth::login($user);

        return $this->successResponse(
            [],
            'Login successful',
            route('admin.dashboard')
        );
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->successResponse(
            [],
            'Logout successful',
            route('login')
        );
    }
}

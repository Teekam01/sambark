<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InviteUser;
use Illuminate\Support\Facades\Auth;


class DashboardController extends Controller
{
    public function index()
    {
        $title = 'Dashboard';
        $invitations = InviteUser::where(['email' => Auth::user()->email, 'status' => 'pending'])->get();
        return view('admin.dashboard', ['title' => $title, 'invitations' => $invitations]);
    }
}

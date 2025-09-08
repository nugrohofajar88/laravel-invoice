<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        if (logged_in()) {
            return redirect()->intended('dashboard');
        }
        return  view('auth.login');
    }

    public function loginProcess(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username tidak boleh kosong',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password harus terdiri dari minimal 8 karakter',
        ]);

        $data = $request->only('username', 'password');

        if (Auth::attempt($data)) {
            $data = User::with('group', 'office')->find(Auth::user()->id);
            $userdata = [
                'user_id' => $data->id,
                'user_name' => $data->first_name,
                'group_id' => $data->group[0]->id,
                'group_name' => $data->group[0]->name,
                'group' => $data->group[0]->description,
                'id_office' => $data->office->id,
                'name_office' => $data->office->name,
            ];

            session(['userdata' => $userdata]);

            return redirect()->intended('dashboard');
        } else {
            return redirect()->back()->with('error', 'Username atau password salah!');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Anda telah logout!');
    }
}

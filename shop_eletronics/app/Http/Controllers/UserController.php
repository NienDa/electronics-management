<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function login()
    {
        return view('login');
    }
    public function login_submit(Request $request)
    {
        $user = User::query()->where('email', $request->email)->first();
        if (!$user) return "khong thay user";
        //pass
        if ($request->password != $user->password) {
            return "sai mk";
        };
        //save session
        session([
            'user_id' => $user->id,
            'user_rule' => $user->role,
            'username' => $user->username,

        ]);
        if ($user->role == 'admin') return redirect('/manage');
        return redirect('/');
    }
    //register
    public function register()
    {
        return view('register');
    }
    public function register_submit(Request $request)
    {
        User::query()->create([
            'username' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'customer',
        ]);
        return redirect('register');
    }
    //Logout
    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }

    //Admin manage
    public function manage()
    {
        return view('manage');
    }
}

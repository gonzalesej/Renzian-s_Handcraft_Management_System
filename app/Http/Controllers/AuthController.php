<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {

    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = \App\Models\User::where('UserName', $request->username)->first();

        if ($user && \Illuminate\Support\Facades\Hash::check($request->password, $user->Password)) {
            auth()->login($user);
            $request->session()->regenerate();

            if ($user->UserType === 'Admin') {
                return redirect('/admin/dashboard');
            } else {
                return redirect('/customer/dashboard');
            }
        }

        return back()->withErrors([
            'username' => 'Incorrect username or password.',
        ]);
    }

    public function showRegister() {
        return view('auth.customer-register');
    }

    public function register(Request $request) {
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|unique:user,UserName|max:100', // ← fixed table name
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = \App\Models\User::create([
            'UserName' => $request->username,
'Password' => \Illuminate\Support\Facades\Hash::make('newpassword123'),
            'UserType' => 'Customer',
        ]);

        \App\Models\Customer::create([
            'UserID' => $user->UserID, // ← fixed primary key
            'Name'   => $request->name,
        ]);

        auth()->login($user);
        $request->session()->regenerate();

        return redirect('/customer/dashboard');
    }

    public function showCustomerLogin() {
        return view('auth.login');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
<?php
namespace App\Http\Controllers\Website;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class WebsiteAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('website.auth.login');
    }
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);
        $credentials = $request->only('email', 'password');
        $credentials['role'] = 'user';

        if (Auth::attempt($credentials)) {
            return redirect('/')->with('success', 'Login successful!');
        }
        return back()->withErrors(['email' => 'Invalid credentials or role.'])->withInput();
    }
    public function showRegisterForm()
    {
        return view('website.auth.register');
    }
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role'     => 'user',     // ✅ Sets user role
            'status'   => 'active',   // ✅ Adds user status
        ]); 
        return redirect()->route('web.login.form')->with('success', 'Registration successful. Please log in.');
    }
}

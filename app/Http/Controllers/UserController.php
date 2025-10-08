<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class UserController extends Controller
{
    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'You have been logged out.');
    }
    public function register(Request $request)
    {
        $inocomingfields = $request->validate([
            'name' => ['required', 'min:3', Rule::unique('users', 'name')], 
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'password' => 'required',
        ]);

        $inocomingfields['password'] = bcrypt($inocomingfields['password']);
        $user = User::create($inocomingfields);
        auth()->login($user);
        // Handle registration logic here
        return redirect('/')->with('success', 'Registration successful!');
    }

public function login(Request $request)
{
    $inocomingfields = $request->validate([
        'loginname' => 'required',
        'loginpassword' => 'required',
    ]);

    // map incoming form fields to actual user columns (name/email) and the 'password' key
    $credentials = [
        'name' => $inocomingfields['loginname'],
        'password' => $inocomingfields['loginpassword'],
    ];

    if (auth()->attempt($credentials)) {
        $request->session()->regenerate();
        return redirect('/')->with('success', 'Logged in successfully!');
    }

    return back()->withErrors(['loginname' => 'Invalid credentials'])->onlyInput('loginname');
}

}
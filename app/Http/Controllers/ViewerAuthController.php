<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Viewer;
use Illuminate\Support\Facades\Hash;
class ViewerAuthController extends Controller
{
    public function showRegistrationForm()
    {
        return view('viewers.register');
    }

    // Handle registration
    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:viewers',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $viewer = Viewer::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        

        return redirect()->route('index'); // Redirect to viewer dashboard
    }

    // Show the login form
    public function showLoginForm()
    {
        return view('viewers.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->put('viewer_logged_in', true);

            return redirect()->route('index');
        }
         return redirect()->back()->withErrors(['email' => 'The provided credentials do not match our records.']);
    }

    // Logout the viewer
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->forget('viewer_logged_in');

        return redirect()->route('viewer.login');
    }
}

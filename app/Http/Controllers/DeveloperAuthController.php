<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Developer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DeveloperAuthController extends Controller
{
    public function showLogin()
    {
        return view('developer.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $developer = Developer::where('email', $request->email)->first();

        if ($developer && Hash::check($request->password, $developer->password)) {
            $request->session()->put('developer_authenticated', true);
            $request->session()->put('developer_id', $developer->id);
            $request->session()->put('developer_name', $developer->name);
            
            return redirect()->route('developer.dashboard')
                ->with('success', 'Welcome back, ' . $developer->name . '!');
        }

        return back()->withErrors(['email' => 'Invalid credentials.'])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        $request->session()->forget('developer_authenticated');
        $request->session()->forget('developer_id');
        $request->session()->forget('developer_name');
        
        return redirect()->route('landing')
            ->with('success', 'Logged out successfully.');
    }
}

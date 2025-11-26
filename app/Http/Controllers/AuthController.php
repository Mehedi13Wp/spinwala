<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Login + Signup UI দেখানোর জন্য
    public function showLogin(Request $request)
    {
        // যদি login URL-এও ?ref=CODE আসে তাহলে সেশনে রেখে দেই
        if ($request->has('ref')) {
            $request->session()->put('referral', $request->query('ref'));
        }

        return view('auth.login-register');
    }

    // Sign up (register)
    public function signup(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // সেশনে থাকা রেফারেল কোড নিলাম
        $refCode  = $request->session()->get('referral');
        $referrer = null;

        if ($refCode) {
            $referrer = User::where('referral_code', $refCode)->first();
        }

        // নতুন ইউজার বানানো
        $user = new User();
        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->password = Hash::make($request->password);
        $user->coins    = $user->coins ?? 0;

        if ($referrer) {
            $user->referred_by_id = $referrer->id;
        }

        // এই নতুন ইউজারের জন্যও একটা ইউনিক referral_code
        if (empty($user->referral_code)) {
            $user->referral_code = strtoupper(substr(md5($user->email . '|' . microtime(true)), 0, 8));
        }

        $user->save();

        // যদি রেফারার থাকে তাহলে দুজনকেই বোনাস দেই
        if ($referrer) {
            $bonus = 50;

            // রেফার করা ইউজার
            $referrer->coins = ($referrer->coins ?? 0) + $bonus;
            $referrer->save();

            // নতুন সাইনআপ ইউজার
            $user->coins = ($user->coins ?? 0) + $bonus;
            $user->save();
        }

        // রেফারেল সেশন ক্লিয়ার
        $request->session()->forget('referral');

        // নতুন ইউজারকে লগইন করিয়ে দেই
        Auth::login($user);

        return redirect()->route('home')->with('success', 'Welcome to SpinWala! 🎉');
    }

    // Login
    public function login(Request $request)
    {
        $request->validate([
            'login_id' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginId = $request->login_id;
        $field   = filter_var($loginId, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        if (Auth::attempt([$field => $loginId, 'password' => $request->password], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('home')->with('success', 'Logged in successfully ✅');
        }

        return back()->with('error', 'Invalid login details.')->withInput($request->only('login_id'));
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Logged out.');
    }
}

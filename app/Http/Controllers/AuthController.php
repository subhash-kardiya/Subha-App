<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Save session ID BEFORE auth attempt (session may regenerate on login)
        $oldSessionId = session()->getId();

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Transfer session-based cart to authenticated user
            $sessionCart = \App\Models\Cart::where('session_id', $oldSessionId)->first();
            if ($sessionCart && $sessionCart->items->count() > 0) {
                $userCart = \App\Models\Cart::where('user_id', auth()->id())->first();
                if ($userCart) {
                    foreach ($sessionCart->items as $item) {
                        $existingItem = $userCart->items()->where('product_id', $item->product_id)->first();
                        if ($existingItem) {
                            $existingItem->update(['quantity' => $existingItem->quantity + $item->quantity]);
                        } else {
                            $userCart->items()->create([
                                'product_id' => $item->product_id,
                                'quantity' => $item->quantity,
                                'price' => $item->price,
                            ]);
                        }
                    }
                    $sessionCart->delete();
                } else {
                    $sessionCart->update(['user_id' => auth()->id(), 'session_id' => null]);
                }
            }

            return redirect()->intended('/')->with('success', 'Welcome back!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Save session ID BEFORE login (session may regenerate)
        $oldSessionId = session()->getId();

        Auth::login($user);

        // Transfer session-based cart to newly registered user
        $sessionCart = \App\Models\Cart::where('session_id', $oldSessionId)->first();
        if ($sessionCart && $sessionCart->items->count() > 0) {
            $sessionCart->update(['user_id' => auth()->id(), 'session_id' => null]);
        }

        return redirect('/')->with('success', 'Account created successfully!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully!');
    }
}

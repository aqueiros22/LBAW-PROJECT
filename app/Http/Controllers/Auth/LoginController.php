<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use App\Models\User; 
use App\Models\UserAppeal;
use App\Models\Admin;
use App\Models\Notification;

class LoginController extends Controller
{
    /**
     * Display a login form.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        return view('auth.login');
    }

    /**
     * Handle an authentication attempt.
     */
    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $request->email)->first();

        // Check if the user is blocked
        if ($user && $user->is_blocked) {
            $appealExists = UserAppeal::where('id_user', $user->id)->exists();

            // Redirect with an option to submit an appeal
            return redirect()->route('login')
                ->with([
                    'is_blocked' => true,
                    'appeal_submitted' => $appealExists,
                    'user_id' => $user->id,
                ]);
        }

        // Attempt to authenticate the user
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended('/auctions');
        }

        // Authentication failed
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Handle appeal submission.
     */
    public function submitAppeal(Request $request): RedirectResponse
    {
        $request->validate([
            'id_user' => ['required', 'exists:users,id'],
            'content' => ['required', 'string', 'max:1000'],
        ]);

        $appealExists = UserAppeal::where('id_user', $request->id_user)->exists();

        // Check if an appeal has already been submitted
        if ($appealExists) {
            return redirect()->route('login')->withErrors([
                'appeal' => 'You have already submitted an appeal.',
            ]);
        }

        // Create a new appeal
        UserAppeal::create([
            'id_user' => $request->id_user,
            'content' => $request->content,
        ]);

        // Notify all admins about the new appeal
        $admins = Admin::all();
        foreach ($admins as $admin) {
            Notification::create([
                'id_user' => $admin->id_user,
                'content' => "A new appeal has been submitted by user ID {$request->id_user}.",
                'date_' => now(),
                'done' => false,
                'id_user_appeal' => $request->id_user,
            ]);
        }

        return redirect()->route('login')->withSuccess('Your appeal has been submitted.');
    }

    /**
     * Log out the user from application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')
            ->withSuccess('You have logged out successfully!');
    }
}
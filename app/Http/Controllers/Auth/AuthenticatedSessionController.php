<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session; // ADDED: Required for Session management
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Authenticate the user (standard Laravel Breeze)
        $request->authenticate();

        $request->session()->regenerate();

        // --- LAB 13.2 SESSION & JSON LOGIC START ---

        // Get the authenticated user
        $user = Auth::user();

        // Retrieve existing session data or set a default value
        $loginCounter = Session::get('login_counter', 0);
        
        // Retrieve the last login time before updating it. This is the "Previous" time.
        $lastLoginTime = Session::get('last_login_time', 'Never logged in before');
        
        // 1. Define the associative array for JSON storage (Requirement: JSON [course, semester, year])
        $jsonArray = [
            'course' => 'Web Engineering',
            'semester' => 7,
            'year' => date('Y'),
        ];
        
        // 2. Convert the array to a JSON string (Requirement: json_encode())
        $jsonPayload = json_encode($jsonArray);

        // 3. Store all updated values in the session
        Session::put('login_counter', $loginCounter + 1); // Increment and store the new counter
        Session::put('last_login_time', now()->toDateTimeString()); // Set the CURRENT time as the new last login time
        Session::put('previous_login_time', $lastLoginTime); // Store the actual previous time for display on dashboard
        
        // Store other required values (Username, Role)
        Session::put('username', $user->name);
        Session::put('role', 'Administrator (Lab Requirement)');
        Session::put('user_details_json', $jsonPayload); // Store the JSON string

        // --- LAB 13.2 SESSION & JSON LOGIC END ---

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
<?php // Controller for user authentication in venue reservation system

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Inquirer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Show the login form
     */
    public function showLogin()
    {
        // If user is already logged in, redirect to appropriate dashboard
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|email',
            'password' => 'required',
        ]);

        Log::info('Login attempt', [
            'email' => $request->username,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        // Attempt to authenticate the user
        $credentials = [
            'email' => $request->username,
            'password' => $request->password
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Check if email is verified
            if (!$user->email_verified_at) {
                Auth::logout();
                return back()->withErrors([
                    'username' => 'Please verify your email address before logging in. Check your email for the verification link.',
                ])->withInput(['username' => $request->username]);
            }
            
            Log::info('Successful login', [
                'user_id' => $user->id,
                'name' => $user->name,
                'role' => $user->role,
                'email' => $user->email
            ]);

            // Regenerate session to prevent fixation attacks
            $request->session()->regenerate();

            // Store additional user info in session
            session([
                'user_role' => $user->role,
                'user_name' => $user->name,
                'logged_in' => true
            ]);

            // Redirect based on user role
            return $this->redirectBasedOnRole($user);
        }

        Log::warning('Failed login attempt', [
            'email' => $request->username,
            'ip' => $request->ip()
        ]);

        // Authentication failed
        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->withInput(['username' => $request->username]);
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        $user = Auth::user();
        
        if ($user) {
            Log::info('User logout', [
                'user_id' => $user->id,
                'name' => $user->name,
                'role' => $user->role
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('message', 'You have been logged out successfully.');
    }

    /**
     * Handle signup request
     */
    public function signup(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'department' => 'required|string|max:255',
        ]);

        $user = User::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'department' => $request->department,
            'role' => 'Users', // Automatically assign 'Users' role to all new signups
            'email_verified_at' => null // Initially not verified
        ]);

        // Generate verification token
        $token = Str::random(60);
        
        // Store token in session or database for verification
        session(['email_verification_token' => $token, 'user_email' => $user->email]);

        // Send email verification
        try {
            Mail::send('emails.verify', ['token' => $token, 'user' => $user], function ($message) use ($user) {
                $message->to($user->email);
                $message->subject('Verify Your Email - PCC Venue Reservation');
            });
            
            Log::info('Verification email sent', ['user_id' => $user->id, 'email' => $user->email]);
        } catch (\Exception $e) {
            Log::error('Failed to send verification email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage()
            ]);
        }

        return redirect()->route('login')->with('success', 'Account created successfully! Please verify your email before logging in.');
    }

    /**
     * Handle email verification
     */
    public function verifyEmail($token)
    {
        // Get token and email from session
        $sessionToken = session('email_verification_token');
        $userEmail = session('user_email');
        
        if (!$sessionToken || !$userEmail || $sessionToken !== $token) {
            return redirect()->route('login')->with('error', 'Invalid or expired verification link.');
        }
        
        // Find user and verify email
        $user = User::where('email', $userEmail)->first();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'User not found.');
        }
        
        if ($user->email_verified_at) {
            return redirect()->route('login')->with('info', 'Email already verified. You can now log in.');
        }
        
        // Verify the email
        $user->email_verified_at = now();
        $user->save();
        
        // Clear session data
        session()->forget(['email_verification_token', 'user_email']);
        
        Log::info('Email verified successfully', [
            'user_id' => $user->id,
            'email' => $user->email
        ]);
        
        return redirect()->route('login')->with('success', 'Email verified successfully! You can now log in.');
    }

    /**
     * Redirect user based on their role
     */
    private function redirectBasedOnRole(User $user)
    {
        switch ($user->role) {
            case 'IOSA':
                return redirect()->route('iosa.calendar');
            
            case 'GSU':
                return redirect()->route('gsu.calendar');
            
            case 'Office of the President':
                return redirect()->route('drjavier.calendar');
            
            case 'Users':
                return redirect()->route('user.reservation');
            
            case 'Ms. Mhadel':
                return redirect()->route('mhadel.calendar');
            
            default:
                Log::warning('Unknown user role during redirect', [
                    'user_id' => $user->id,
                    'role' => $user->role
                ]);
                return redirect()->route('user.reservation');
        }
    }
}

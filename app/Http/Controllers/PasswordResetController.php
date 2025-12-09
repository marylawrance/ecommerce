<?php

namespace App\Http\Controllers;

use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules;

class PasswordResetController extends Controller
{
    protected $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Show the password reset request form
     */
    public function showRequestForm()
    {
        return view('auth.password-request');
    }

    /**
     * Send OTP for password reset
     */
    public function requestOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        // Check if user exists
        $user = \App\Models\User::where('email', $request->email)->first();
        
        if (!$user) {
            return back()->withErrors([
                'email' => 'No account found with this email address.',
            ])->withInput();
        }

        // Generate and send OTP
        $otp = $this->otpService->generateOtp($request->email);

        // Store email and OTP in session for verification step
        $request->session()->put('reset_email', $request->email);
        
        // For development/testing: Store OTP in session to display it
        if (config('app.env') === 'local' || config('app.debug')) {
            $request->session()->put('dev_otp', $otp);
            $request->session()->put('show_dev_otp', true);
        }

        $successMessage = 'OTP has been sent to your email address.';
        
        // For development: add OTP info to message
        if (config('app.env') === 'local' || config('app.debug')) {
            $successMessage .= " [DEV MODE: OTP is {$otp}]";
        }

        return redirect()->route('password.verify.form')
            ->with('success', $successMessage);
    }

    /**
     * Show the OTP verification form
     */
    public function showVerifyForm(Request $request)
    {
        $email = $request->session()->get('reset_email');
        
        if (!$email) {
            return redirect()->route('password.request')
                ->with('error', 'Please request a password reset first.');
        }

        // Clear development OTP display flag if not set
        if (!session('show_dev_otp')) {
            $request->session()->forget(['dev_otp', 'show_dev_otp']);
        }

        return view('auth.password-verify', ['email' => $email]);
    }

    /**
     * Verify OTP and show password reset form
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $email = $request->session()->get('reset_email');
        
        if (!$email) {
            return redirect()->route('password.request')
                ->with('error', 'Session expired. Please request password reset again.');
        }

        if ($this->otpService->verifyOtp($email, $request->otp)) {
            // Clear development OTP data
            $request->session()->forget(['dev_otp', 'show_dev_otp']);
            
            return view('auth.password-reset', ['email' => $email]);
        }

        return back()->withErrors([
            'otp' => 'Invalid or expired OTP. Please try again.',
        ])->withInput();
    }

    /**
     * Reset password with new credentials
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $email = $request->session()->get('reset_email');
        
        if ($email !== $request->email) {
            return back()->withErrors([
                'email' => 'Email mismatch. Please try again.',
            ]);
        }

        // Update user password
        $user = \App\Models\User::where('email', $email)->first();
        
        if ($user) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);

            // Clear session
            $request->session()->forget(['reset_email', 'dev_otp', 'show_dev_otp']);

            return redirect()->route('login')
                ->with('success', 'Password has been reset successfully. Please login with your new password.');
        }

        return back()->withErrors([
            'email' => 'User not found.',
        ]);
    }

    /**
     * Resend OTP
     */
    public function resendOtp(Request $request)
    {
        $email = $request->session()->get('reset_email');
        
        if (!$email) {
            return redirect()->route('password.request')
                ->with('error', 'Session expired. Please request password reset again.');
        }

        // Generate new OTP
        $otp = $this->otpService->generateOtp($email);

        // Update development OTP in session
        if (config('app.env') === 'local' || config('app.debug')) {
            $request->session()->put('dev_otp', $otp);
            $request->session()->put('show_dev_otp', true);
        }

        $successMessage = 'New OTP has been sent to your email address.';
        
        // For development: add OTP info to message
        if (config('app.env') === 'local' || config('app.debug')) {
            $successMessage .= " [DEV MODE: New OTP is {$otp}]";
        }

        return back()->with('success', $successMessage);
    }
}
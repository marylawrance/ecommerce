<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class OtpService
{
    /**
     * Generate and store OTP for password reset
     *
     * @param string $email
     * @return string|null
     */
    public function generateOtp($email)
    {
        // Clean up expired OTPs for this email
        $this->cleanupExpiredOtps($email);

        // Generate 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store OTP in database
        DB::table('password_reset_otps')->insert([
            'email' => $email,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(10), // OTP expires in 10 minutes
            'created_at' => now(),
        ]);

        // Send OTP via email
        $this->sendOtpEmail($email, $otp);

        return $otp;
    }

    /**
     * Verify OTP
     *
     * @param string $email
     * @param string $otp
     * @return bool
     */
    public function verifyOtp($email, $otp)
    {
        $record = DB::table('password_reset_otps')
            ->where('email', $email)
            ->where('otp', $otp)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->first();

        if ($record) {
            // Mark OTP as used
            DB::table('password_reset_otps')
                ->where('id', $record->id)
                ->update(['used' => true, 'used_at' => now()]);

            return true;
        }

        return false;
    }

    /**
     * Check if OTP exists and is valid
     *
     * @param string $email
     * @param string $otp
     * @return bool
     */
    public function isValidOtp($email, $otp)
    {
        return DB::table('password_reset_otps')
            ->where('email', $email)
            ->where('otp', $otp)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->exists();
    }

    /**
     * Clean up expired OTPs
     *
     * @param string $email
     * @return void
     */
    private function cleanupExpiredOtps($email)
    {
        DB::table('password_reset_otps')
            ->where('email', $email)
            ->where(function ($query) {
                $query->where('used', true)
                      ->orWhere('expires_at', '<=', now());
            })
            ->delete();
    }

    /**
     * Send OTP via email
     *
     * @param string $email
     * @param string $otp
     * @return void
     */
    private function sendOtpEmail($email, $otp)
    {
        $subject = 'Password Reset OTP - ' . config('app.name');
        $body = "
        <h2>Password Reset Request</h2>
        <p>You have requested to reset your password for your account.</p>
        <p>Your One-Time Password (OTP) is: <strong>{$otp}</strong></p>
        <p>This OTP will expire in 10 minutes.</p>
        <p>If you did not request this password reset, please ignore this email.</p>
        <p>Thank you!</p>
        ";

        try {
            // Check if we're in development mode - for testing, we'll log the OTP to make it visible
            if (config('app.env') === 'local' || config('app.debug')) {
                Log::info("=== OTP EMAIL FOR {$email} ===");
                Log::info("Subject: {$subject}");
                Log::info("OTP: {$otp}");
                Log::info("Full email content: {$body}");
                Log::info("=== END OTP EMAIL ===");
                
                // In development, also try to send via Mail facade if configured
                if (config('mail.default') !== 'log') {
                    Mail::raw($body, function ($message) use ($email, $subject) {
                        $message->to($email)->subject($subject);
                    });
                    Log::info("OTP email sent successfully to {$email}");
                }
            } else {
                // Production: Actually send the email
                Mail::raw($body, function ($message) use ($email, $subject) {
                    $message->to($email)->subject($subject);
                });
                Log::info("OTP email sent successfully to {$email}");
            }
        } catch (\Exception $e) {
            // Log error but don't throw exception to prevent user flow interruption
            Log::error("Failed to send OTP email to {$email}: " . $e->getMessage());
            
            // For development, always log the OTP so it's visible
            Log::info("OTP for {$email}: {$otp} (email sending failed, check logs)");
        }
    }

    /**
     * Get remaining attempts for OTP verification
     *
     * @param string $email
     * @return int
     */
    public function getRemainingAttempts($email)
    {
        // This could be enhanced to track attempts per email
        return 3; // Max 3 attempts
    }

    /**
     * Check if too many attempts have been made
     *
     * @param string $email
     * @return bool
     */
    public function isBlocked($email)
    {
        // This could be enhanced to implement rate limiting
        return false;
    }
}
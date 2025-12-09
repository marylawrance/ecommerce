<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RecaptchaService
{
    private $siteKey;
    private $secretKey;
    private $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';

    public function __construct()
    {
        $this->siteKey = config('services.recaptcha.site_key');
        $this->secretKey = config('services.recaptcha.secret_key');
    }

    /**
     * Verify reCAPTCHA response
     *
     * @param string $recaptchaResponse
     * @param string $remoteIp
     * @return bool
     */
    public function verifyResponse($recaptchaResponse, $remoteIp = null)
    {
        if (empty($recaptchaResponse)) {
            return false;
        }

        try {
            $response = Http::asForm()->post($this->verifyUrl, [
                'secret' => $this->secretKey,
                'response' => $recaptchaResponse,
                'remoteip' => $remoteIp,
            ]);

            $data = $response->json();

            return $data['success'] ?? false;

        } catch (\Exception $e) {
            Log::error('reCAPTCHA verification failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get site key for client-side rendering
     *
     * @return string
     */
    public function getSiteKey()
    {
        return $this->siteKey;
    }

    /**
     * Check if reCAPTCHA is enabled
     *
     * @return bool
     */
    public function isEnabled()
    {
        return !empty($this->siteKey) && !empty($this->secretKey);
    }
}
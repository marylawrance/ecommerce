<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Services\RecaptchaService;

class Recaptcha extends Component
{
    public $siteKey;
    public $action;
    public $callback;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(RecaptchaService $recaptchaService, $action = 'submit')
    {
        $this->siteKey = $recaptchaService->getSiteKey();
        $this->action = $action;
        $this->callback = 'onRecaptchaSubmit';
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.recaptcha');
    }

    /**
     * Check if reCAPTCHA is enabled
     *
     * @return bool
     */
    public function isEnabled()
    {
        return !empty($this->siteKey);
    }
}
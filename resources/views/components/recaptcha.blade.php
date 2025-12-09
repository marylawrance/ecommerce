@if($isEnabled())
    <div class="form-group mb-3">
        <div class="g-recaptcha" 
             data-sitekey="{{ $siteKey }}" 
             data-action="{{ $action }}" 
             style="transform: scale(0.95); transform-origin: 0 0;">
        </div>
        <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
    </div>
    
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script>
        function onRecaptchaSubmit(token) {
            document.getElementById('g-recaptcha-response').value = token;
        }

        window.addEventListener('load', function() {
            var recaptchas = document.querySelectorAll('.g-recaptcha');
            recaptchas.forEach(function(el) {
                el.setAttribute('data-callback', 'onRecaptchaSubmit');
            });
        });
    </script>

    <style>
        /* Optional: Maroon-themed border for reCAPTCHA container */
        .g-recaptcha {
            border: 2px solid #800000;
            border-radius: 8px;
            padding: 5px;
            background-color: #fff0f0; /* subtle light maroon tint */
        }
    </style>
@endif

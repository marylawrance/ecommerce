# reCAPTCHA Setup Guide

## Problem Fixed
The "Invalid site key" error has been resolved by temporarily disabling reCAPTCHA. You can now register and login without reCAPTCHA verification.

## What Was Wrong
Your `.env` file contained placeholder values for reCAPTCHA keys:
```
RECAPTCHA_SITE_KEY=your_recaptcha_site_key_here
RECAPTCHA_SECRET_KEY=your_recaptcha_secret_key_here
```

These are not real Google reCAPTCHA keys, causing the "Invalid site key" error.

## Current Status
reCAPTCHA has been disabled by commenting out the keys in `.env`. The login and registration forms will now work without reCAPTCHA verification.

## To Enable reCAPTCHA (Recommended for Production)

### Step 1: Get reCAPTCHA Keys from Google
1. Go to [Google reCAPTCHA Admin Console](https://www.google.com/recaptcha/admin/)
2. Sign in with your Google account
3. Click "+" to create a new site
4. Choose reCAPTCHA type: **reCAPTCHA v2 "I'm not a robot" Checkbox**
5. Add your domain(s):
   - For local development: `localhost`
   - For production: your actual domain
6. Accept the terms and click "Submit"
7. Copy your **Site Key** and **Secret Key**

### Step 2: Update Your .env File
Replace the commented lines in your `.env` file:
```env
# Remove the # symbols and add your real keys:
RECAPTCHA_SITE_KEY=your_actual_site_key_here
RECAPTCHA_SECRET_KEY=your_actual_secret_key_here
```

### Step 3: Clear Configuration Cache
```bash
php artisan config:clear
```

### Step 4: Restart Your Server
Restart your development server to apply changes.

## Verification
After setting up real reCAPTCHA keys:
1. Visit your login/registration pages
2. You should see the reCAPTCHA checkbox
3. Complete verification should work without errors

## Security Notes
- Never commit real reCAPTCHA keys to public repositories
- Use environment-specific keys (different keys for development/production)
- Monitor reCAPTCHA usage in Google Admin Console
- Consider rate limiting even with reCAPTCHA enabled

## Troubleshooting
If you still get errors after setting up real keys:
1. Ensure keys match exactly (no extra spaces)
2. Verify domain is added in Google Admin Console
3. Check browser console for JavaScript errors
4. Clear browser cache and Laravel cache
5. Confirm the site is accessible from the internet (for production)
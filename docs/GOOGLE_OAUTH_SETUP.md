# Google OAuth Setup Guide

## Overview
Google OAuth authentication has been successfully implemented in your application. Users can now register and login using their Google accounts.

## Setup Instructions

### 1. Google Cloud Console Setup

1. Go to the [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. Enable the Google+ API:
   - Go to "APIs & Services" > "Library"
   - Search for "Google+ API" and enable it
4. Create OAuth 2.0 credentials:
   - Go to "APIs & Services" > "Credentials"
   - Click "Create Credentials" > "OAuth 2.0 Client IDs"
   - Choose "Web application"
   - Add authorized redirect URIs:
     - `http://localhost/native/google-auth/google-callback.php` (for development)
     - `https://yourdomain.com/google-auth/google-callback.php` (for production)

### 2. Update Configuration

Update the Google OAuth credentials in `Core/Config.php`:

```php
'google' => [
    'client_id' => 'YOUR_GOOGLE_CLIENT_ID',
    'client_secret' => 'YOUR_GOOGLE_CLIENT_SECRET',
    'redirect_uri' => 'http://localhost/native/google-auth/google-callback.php',
    'scopes' => ['email', 'profile']
],
```

### 3. Install Dependencies

Run the following command to install the Google API client:

```bash
composer install
```

## Features Implemented

### ✅ Complete OAuth Flow
- Google login/registration button on login and register pages
- Secure OAuth 2.0 authentication flow
- Automatic user creation for new Google users
- Account linking for existing users

### ✅ Database Integration
- Users table supports `google_id` and `avatar` fields
- Automatic user data creation for Google users
- Proper session management

### ✅ Security Features
- CSRF protection through Google's OAuth flow
- Secure token handling
- Session regeneration on login
- Proper error handling and logging

### ✅ User Experience
- Beautiful Google-branded login buttons
- Seamless integration with existing auth system
- Success/error messages
- Automatic redirects

## File Structure

```
Core/
├── GoogleAuth.php          # Google OAuth service class
├── Config.php              # Updated with Google credentials

Http/Controllers/
└── AuthController.php      # Updated with Google OAuth methods

public/google-auth/
├── google-login.php        # Updated OAuth initiation
└── google-callback.php     # Updated OAuth callback

views/
├── login.php              # Updated with Google button
└── register.php           # Updated with Google button

routes.php                 # Added Google OAuth routes
```

## Usage

### For Users
1. Visit the login or register page
2. Click "Continue with Google"
3. Complete Google authentication
4. Automatically logged in and redirected

### For Developers
The Google OAuth integration is fully automated. No additional code is needed for basic functionality.

## Testing

1. Ensure Google OAuth credentials are properly configured
2. Test the login flow:
   - Click "Continue with Google"
   - Complete Google authentication
   - Verify user is logged in
3. Test registration flow:
   - Use a new Google account
   - Verify user is created in database
   - Verify user is logged in

## Troubleshooting

### Common Issues

1. **"Invalid client" error**: Check client ID and secret in Config.php
2. **"Redirect URI mismatch"**: Verify redirect URI in Google Cloud Console matches Config.php
3. **"Access blocked"**: Ensure Google+ API is enabled in Google Cloud Console

### Debug Mode

Enable error logging by checking the error logs in your web server or PHP error log.

## Security Notes

- Never commit real Google OAuth credentials to version control
- Use environment variables for production credentials
- Regularly rotate OAuth credentials
- Monitor OAuth usage in Google Cloud Console

## Production Deployment

1. Update redirect URI to production domain
2. Use environment variables for credentials
3. Enable HTTPS for all OAuth flows
4. Update Google Cloud Console with production URLs
5. Test thoroughly before going live

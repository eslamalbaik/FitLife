# Environment Setup Instructions

## Security Fix Applied

The Google OAuth Client Secret has been removed from the codebase and moved to environment variables for security.

## Required Setup

1. Create a `.env` file in the project root directory
2. Copy the following template and fill in your actual values:

```env
# Database Configuration
DB_HOST=localhost
DB_NAME=native
DB_USER=root
DB_PASSWORD=
DB_CHARSET=utf8mb4

# Google OAuth Configuration
GOOGLE_CLIENT_ID=your_google_client_id_here
GOOGLE_CLIENT_SECRET=your_google_client_secret_here
GOOGLE_REDIRECT_URI=http://localhost/native/google-auth/google-callback.php

# Application Configuration
APP_ROOT=/native
APP_BASE_URL=http://localhost/native
```

## Important Security Notes

- The `.env` file is already included in `.gitignore` and will NOT be committed to version control
- Never commit sensitive credentials to your repository
- The Google OAuth Client Secret should be regenerated in your Google Cloud Console for additional security
- Consider using different credentials for development and production environments

## Google OAuth Setup

If you need to regenerate your Google OAuth credentials:

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Navigate to APIs & Services > Credentials
3. Find your OAuth 2.0 Client ID
4. Regenerate the client secret
5. Update the `.env` file with the new credentials

## Verification

After setting up the `.env` file, verify that the application still works correctly with Google OAuth authentication.

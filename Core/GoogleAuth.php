<?php

namespace Core;

use Google_Client;
use Google_Service_Oauth2;
use Exception;

class GoogleAuth
{
    private $client;
    private $config;

    public function __construct()
    {
        $this->config = Config::get('google');
        $this->client = new Google_Client();
        $this->setupClient();
    }

    private function setupClient()
    {
        $this->client->setClientId($this->config['client_id']);
        $this->client->setClientSecret($this->config['client_secret']);
        $this->client->setRedirectUri($this->config['redirect_uri']);
        
        // Add scopes
        foreach ($this->config['scopes'] as $scope) {
            $this->client->addScope($scope);
        }
        
        // Set access type to offline to get refresh token
        $this->client->setAccessType('offline');
        $this->client->setApprovalPrompt('force');
    }

    public function getAuthUrl()
    {
        return $this->client->createAuthUrl();
    }

    public function authenticate($code)
    {
        try {
            // Exchange code for token
            $token = $this->client->fetchAccessTokenWithAuthCode($code);

            // Check for errors
            if (isset($token['error'])) {
                throw new Exception("Google OAuth error: " . ($token['error_description'] ?? $token['error']));
            }

            $this->client->setAccessToken($token);

            // Get user profile info
            $oauth = new Google_Service_Oauth2($this->client);
            $googleUser = $oauth->userinfo->get();

            if (!$googleUser || empty($googleUser->email)) {
                throw new Exception("Failed to fetch user info from Google.");
            }

            return [
                'id' => $googleUser->id,
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'avatar' => $googleUser->picture ?? null,
                'verified_email' => $googleUser->verifiedEmail ?? false
            ];

        } catch (Exception $e) {
            throw new Exception("Google authentication failed: " . $e->getMessage());
        }
    }

    public function revokeToken($token)
    {
        try {
            $this->client->revokeToken($token);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}

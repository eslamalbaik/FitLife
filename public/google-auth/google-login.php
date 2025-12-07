<?php

require_once '../../vendor/autoload.php';
require_once '../../Core/Config.php';
require_once '../../Core/GoogleAuth.php';

use Core\GoogleAuth;

session_start();

try {
    $googleAuth = new GoogleAuth();
    $authUrl = $googleAuth->getAuthUrl();
    
    header('Location: ' . $authUrl);
    exit;
} catch (Exception $e) {
    error_log("Google login redirect failed: " . $e->getMessage());
    $_SESSION['error'] = 'Google login is currently unavailable. Please try again later.';
    header('Location: ../login');
    exit;
}
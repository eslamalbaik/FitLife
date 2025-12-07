<?php

namespace Core;

class Config {
    private static $loaded = false;
    private static $config = [
        'db' => [
            'host' => '',
            'name' => '',
            'charset' => '',
            'user' => '',
            'password' => ''
        ],
        
        'google' => [
            'client_id' => '',
            'client_secret' => '',
            'redirect_uri' => 'http://localhost/native/google-auth/google-callback.php',
            'scopes' => ['email', 'profile']
        ],

        'app' => [
            'root' => '',
            'base_url' => ''
        ]
    ];

    private static function loadEnv() {
        if (self::$loaded) {
            return;
        }

        // Load .env file if it exists
        $envFile = __DIR__ . '/../.env';
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
                    list($key, $value) = explode('=', $line, 2);
                    $_ENV[trim($key)] = trim($value);
                }
            }
        }

        // Update config with environment variables
        self::$config['db']['host'] = $_ENV['DB_HOST'] ?? 'localhost';
        self::$config['db']['name'] = $_ENV['DB_NAME'] ?? 'native';
        self::$config['db']['charset'] = $_ENV['DB_CHARSET'] ?? 'utf8mb4';
        self::$config['db']['user'] = $_ENV['DB_USER'] ?? 'root';
        self::$config['db']['password'] = $_ENV['DB_PASSWORD'] ?? '';

        self::$config['google']['client_id'] = $_ENV['GOOGLE_CLIENT_ID'] ?? '';
        self::$config['google']['client_secret'] = $_ENV['GOOGLE_CLIENT_SECRET'] ?? '';
        self::$config['google']['redirect_uri'] = $_ENV['GOOGLE_REDIRECT_URI'] ?? 'http://localhost/native/google-auth/google-callback.php';

        self::$config['app']['root'] = $_ENV['APP_ROOT'] ?? '/native';
        self::$config['app']['base_url'] = $_ENV['APP_BASE_URL'] ?? 'http://localhost/native';

        self::$loaded = true;
    }

    public static function get($key) {
        self::loadEnv();
        return self::$config[$key];
    }
}

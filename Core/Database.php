<?php

namespace Core;

use PDO;
use PDOException;
use Core\Config;

class Database {
    
    private static $instance = null;
    private $pdo = null;
    private $config = [];

    private function __construct() {
        $this->config = Config::get("db");
        $this->connect();

        // import the sql file (Remove this line after first import)
        // $this->importSqlFile();
    }

    private function importSqlFile() {
        $sqlFile = file_get_contents(base_path("native.sql"));
        $this->pdo->exec($sqlFile);
    }

    private function connect() {
        try {
            // Build DSN string
            $dsn = "mysql:host={$this->config['host']};dbname={$this->config['name']};charset={$this->config['charset']}";
            
            // PDO options
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$this->config['charset']}"
            ];

            // Create PDO connection
            $this->pdo = new PDO($dsn, $this->config['user'], $this->config['password'], $options);
            
        } catch (PDOException $e) {
            throw new PDOException("Database connection failed: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }

    public function isConnected() {
        return $this->pdo !== null;
    }

    public function getConfig() {
        return $this->config;
    }

    // Prevent cloning
    private function __clone() {}

    // Prevent unserialization
    public function __wakeup() {
        throw new \Exception("Cannot unserialize singleton");
    }
}
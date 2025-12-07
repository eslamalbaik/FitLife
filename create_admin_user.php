<?php
/**
 * Script to create an admin user for testing
 * Run this script once to create an admin user
 */

require_once 'vendor/autoload.php';
require_once 'Core/Database.php';

use Core\Database;

try {
    $db = Database::getInstance()->getConnection();
    
    // Check if admin user already exists
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(['admin@fitlife.com']);
    
    if ($stmt->fetch()) {
        echo "Admin user already exists!\n";
        exit;
    }
    
    // Create admin user
    $adminPassword = password_hash('admin123', PASSWORD_BCRYPT);
    
    $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(['Admin User', 'admin@fitlife.com', $adminPassword, 'admin']);
    
    $userId = $db->lastInsertId();
    
    // Add sample user data
    $stmt = $db->prepare("INSERT INTO user_data (user_id, age, gender, goal, height, weight, activity_level) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$userId, 30, 'male', 'maintain', 180, 75, 'moderate']);
    
    echo "Admin user created successfully!\n";
    echo "Email: admin@fitlife.com\n";
    echo "Password: admin123\n";
    echo "Role: admin\n";
    
} catch (Exception $e) {
    echo "Error creating admin user: " . $e->getMessage() . "\n";
}

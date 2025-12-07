<?php

require_once '../../vendor/autoload.php';
require_once '../../Core/Config.php';
require_once '../../Core/Database.php';
require_once '../../Core/Session.php';
require_once '../../Core/GoogleAuth.php';
require_once '../../Core/functions.php';

use Core\GoogleAuth;
use Core\Database;
use Core\Session;

session_start();

try {
    if (!isset($_GET['code'])) {
        throw new Exception("No authorization code returned from Google.");
    }

    $googleAuth = new GoogleAuth();
    $googleUser = $googleAuth->authenticate($_GET['code']);

    $conn = Database::getInstance()->getConnection();

    // Check if user already exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE google_id = :google_id OR email = :email LIMIT 1");
    $stmt->bindValue(':google_id', $googleUser['id']);
    $stmt->bindValue(':email', $googleUser['email']);
    $stmt->execute();
    $user = $stmt->fetch();

    if ($user) {
        // If user exists but doesn't have google_id, update it
        if (empty($user->google_id)) {
            $updateStmt = $conn->prepare("UPDATE users SET google_id = :google_id, avatar = :avatar WHERE id = :id");
            $updateStmt->bindValue(':google_id', $googleUser['id']);
            $updateStmt->bindValue(':avatar', $googleUser['avatar']);
            $updateStmt->bindValue(':id', $user->id);
            $updateStmt->execute();
        }
        $userId = $user->id;
    } else {
        // Create new user
        $conn->beginTransaction();

        $stmt = $conn->prepare("INSERT INTO users (name, email, google_id, avatar, role, status) VALUES (:name, :email, :google_id, :avatar, :role, :status)");
        $stmt->bindValue(':name', $googleUser['name']);
        $stmt->bindValue(':email', $googleUser['email']);
        $stmt->bindValue(':google_id', $googleUser['id']);
        $stmt->bindValue(':avatar', $googleUser['avatar']);
        $stmt->bindValue(':role', 'user');
        $stmt->bindValue(':status', 'active');
        $stmt->execute();

        $userId = $conn->lastInsertId();

        // Insert user data with default values
        $stmt = $conn->prepare("INSERT INTO user_data (user_id) VALUES (:user_id)");
        $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->execute();

        $conn->commit();
    }

    // Start session
    session_regenerate_id(true);
    Session::put('user', [
        'id'    => $userId,
        'name'  => $googleUser['name'],
        'email' => $googleUser['email'],
        'role'  => $user->role ?? 'user',
        'avatar' => $googleUser['avatar']
    ]);

    Session::flash('success', 'Successfully logged in with Google!');
    
    // Redirect to home page
    header("Location: ../");
    exit;

} catch (\PDOException $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    error_log("Google callback DB error: " . $e->getMessage());
    $_SESSION['error'] = 'Something went wrong during Google login. Please try again.';
    header('Location: ../login');
    exit;
} catch (Exception $e) {
    error_log("Google callback error: " . $e->getMessage());
    $_SESSION['error'] = 'Google login failed. Please try again.';
    header('Location: ../login');
    exit;
}

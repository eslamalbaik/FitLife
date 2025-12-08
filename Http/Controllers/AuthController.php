<?php

namespace Http\Controllers;

use Core\Database;
use Core\Session;
use Core\Validation;
use Exception;

class AuthController
{
    private $conn;
    private $validator;

    public function __construct()
    {
        $this->conn = Database::getInstance()->getConnection();
        $this->validator = new Validation();
    }

    public function registerView() {
        return view("register.php");
    }

    public function register($_DATA)
    {
        if(empty($_DATA)){
            return "No data submitted";
        }
        try {
            // Centralized validation
            $rules = [
                'name' => 'required|string|min:2|max:100',
                'email' => 'required|email|max:255',
                'password' => 'required|string|min:6|confirmed:confirmPassword',
                'confirmPassword' => 'required|string|min:6',
                'age' => 'required|integer|between:12,100',
                'gender' => 'required|in:Male,Female',
                'goal' => 'required|in:Weight loss,Muscle gain,Maintain weight',
                'height' => 'required|integer|between:100,250',
                'weight' => 'required|integer|between:30,300',
                'activity' => 'required|in:Sedentary,Lightly active,Moderately active,Very active'
            ];

            [$input, $errors] = $this->validator->validate($_DATA, $rules);
            if (!empty($errors)) {
                // Return first error message for simplicity (existing pattern)
                $firstField = array_key_first($errors);
                return $errors[$firstField][0] ?? 'Invalid input';
            }

            $name = $input['name'];
            $email = $input['email'];
            $password = $input['password'];
            $age = $input['age'];
            $gender = $input['gender'];
            $goal = $input['goal'];
            $height = $input['height'];
            $weight = $input['weight'];
            $activity = $input['activity'];

            // Check if email is unique
            $check = $this->conn->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
            $check->bindParam(':email', $email);
            $check->execute();

            if ($check->fetch()) {
                throw new Exception("Email is already registered.");
            }

            // Hash password
            $hashed = password_hash($password, PASSWORD_BCRYPT);

            // Start transaction
            $this->conn->beginTransaction();

            // Insert user
            $stmt = $this->conn->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
            $stmt->bindValue(':name', $name);
            $stmt->bindValue(':email', $email);
            $stmt->bindValue(':password', $hashed);
            $stmt->execute();

            // Get inserted user id
            $userId = $this->conn->lastInsertId();

            // Insert user data
            $stmt = $this->conn->prepare("INSERT INTO user_data (user_id, age, gender, goal, height, weight, activity_level) VALUES (:user_id, :age, :gender, :goal, :height, :weight, :activity)");
            $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);
            $stmt->bindValue(':age', $age);
            $stmt->bindValue(':gender', $gender);
            $stmt->bindValue(':goal', $goal);
            $stmt->bindValue(':height', $height);
            $stmt->bindValue(':weight', $weight);
            $stmt->bindValue(':activity', $activity);
            $stmt->execute();

            // Commit both queries
            $this->conn->commit();

            return redirect("/login");

        } catch (\PDOException $e) {
            LogError("<DB ERROR> Registration failed: " . $e->getMessage() . "\n");
            // Show more helpful error message in development
            $errorMsg = "Database error: " . $e->getMessage();
            // In production, you might want to hide the actual error
            // $errorMsg = "Something went wrong, please contact support to fix this issue.";
            return $errorMsg;
        }
        catch (Exception $e) {
            // Rollback everything if error
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            LogError("Registration failed: " . $e->getMessage() . "\n");
            return $e->getMessage();
        }
    }

    public function loginView() {
        return view("login.php");
    }

    public function login($_DATA)
    {
        if(empty($_DATA)){
            return "No data submitted";
        }
        try {
            // Validate
            $rules = [
                'email' => 'required|email|max:255',
                'password' => 'required|string|min:6'
            ];
            [$input, $errors] = $this->validator->validate($_DATA, $rules);
            if (!empty($errors)) {
                $firstField = array_key_first($errors);
                return $errors[$firstField][0] ?? 'Invalid input';
            }

            $email = $input['email'];
            $password = $input['password'];

            
            // Prepare + bindValue
            $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
            $stmt->bindValue(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user->password)) {
                throw new Exception("Make sure your credentials are correct!");
            }

            
            // Start session
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            session_regenerate_id(true);
            Session::put('user', [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role
            ]);

            // Session::flash('success', 'Login successful');
            
            // Redirect admin users to admin panel, regular users to home
            if($user->role === 'admin') {
                return redirect("/admin-control");
            } else {
                return redirect("/");
            }
        }
        catch (\PDOException $e) {
            LogError("<DB ERROR> Login failed: " . $e->getMessage() . "\n");
            return "Something went wrong, please contact support to fix this issue.";
        }
        catch (Exception $e) {
            LogError("Login failed: " . $e->getMessage() . "\n");
            return $e->getMessage();
        }
    }

    public function logout(){
        try {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            // Unset all session variables
            Session::flush();

            // Destroy the session
            Session::destroy();
            redirect("/login");
            return true;
        } catch (\Exception $e) {
            LogError("Logout failed: " . $e->getMessage() . "\n");
            redirect("/login");
            return false;
        }
    }

}

<?php

namespace Http\Controllers;
use Core\Database;
use Core\Validation;
use Core\Session;

use Exception;

class ProfileController
{
    private $conn;
    private $validator;

    public function __construct()
    {
        $this->conn = Database::getInstance()->getConnection();
        $this->validator = new Validation();
    }

    public function editProfile($_DATA)
    {
        if (empty($_DATA) || empty($_SESSION['user']['id'])) {
            Session::flash('error', 'No data submitted');
            redirect('/profile');
            return;
        }

        $userId = $_SESSION['user']['id'];
        
        try {
            // Centralized validation
            $rules = [
                'name' => 'required|string|min:2|max:100',
                'age' => 'required|integer|between:12,100',
                'gender' => 'required|in:Male,Female',
                'goal' => 'required|in:Weight loss,Muscle gain,Maintain weight',
                'height' => 'required|integer|between:100,250',
                'weight' => 'required|integer|between:30,300',
                'activity' => 'required|in:Sedentary,Lightly active,Moderately active,Very active'
            ];

            [$input, $errors] = $this->validator->validate($_DATA, $rules);
            if (!empty($errors)) {
                $firstField = array_key_first($errors);
                Session::flash('error', $errors[$firstField][0] ?? 'Invalid input');
                redirect('/profile');
                return;
            }

            $name = $input['name'];
            $age = $input['age'];
            $gender = $input['gender'];
            $goal = $input['goal'];
            $height = $input['height'];
            $weight = $input['weight'];
            $activity = $input['activity'];

            // Start transaction
            $this->conn->beginTransaction();

            // Update main user (only name allowed here)
            $stmt = $this->conn->prepare("UPDATE users SET name = :name WHERE id = :id");
            $stmt->bindValue(':name', $name);
            $stmt->bindValue(':id', $userId, \PDO::PARAM_INT);
            $stmt->execute();

            // Update user data
            $stmt = $this->conn->prepare("UPDATE user_data 
            SET age = :age, gender = :gender, goal = :goal, 
                height = :height, weight = :weight, activity_level = :activity
            WHERE user_id = :user_id");
            $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);
            $stmt->bindValue(':age', $age);
            $stmt->bindValue(':gender', $gender);
            $stmt->bindValue(':goal', $goal);
            $stmt->bindValue(':height', $height);
            $stmt->bindValue(':weight', $weight);
            $stmt->bindValue(':activity', $activity);
            $stmt->execute();

            // Commit changes
            $this->conn->commit();

            $_SESSION['user']['name'] = $name;
            Session::flash('success', 'Profile updated successfully');
            
            // Redirect to profile page
            redirect('/profile');
            return;

        } catch (\PDOException $e) {
            LogError("<DB ERROR> Profile update failed: " . $e->getMessage() . "\n");
            Session::flash('error', 'Something went wrong, please contact support to fix this issue.');
            redirect('/profile');
            return;
        }
        catch (Exception $e) {
            // Rollback only if inside a transaction
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            LogError("Edit profile failed: " . $e->getMessage() . "\n");
            Session::flash('error', $e->getMessage());
            redirect('/profile');
            return;
        }
    }

    public function profileView() {
        return view("profile.php");
    }

    public function getProfile(){
        if (empty($_SESSION['user']['id'])) {
            return "user is not logged in";
        }
        $userId = $_SESSION['user']['id'];
        $stmt = $this->conn->prepare("SELECT * FROM user_data WHERE user_id = :id");
        $stmt->bindValue(':id', $userId, \PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch();
        return $user;
    }

}
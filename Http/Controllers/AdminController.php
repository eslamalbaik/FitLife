<?php

namespace Http\Controllers;

use Core\Database;
use Core\Response;
use Core\Validation;

class AdminController
{
    private $db;
    private $validator;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        $this->validator = new Validation();
    }

    /**
     * Main admin dashboard view
     */
    public function adminView()
    {
        return view("admin-control.php");
    }

    /**
     * Diet management view
     */
    public function dietManagement()
    {
        return view("admin/diet-management-new.php");
    }

    /**
     * Exercise management view
     */
    public function exerciseManagement()
    {
        return view("admin/exercise-management-new.php");
    }

    /**
     * User management view
     */
    public function userManagement()
    {
        return view("admin/user-management-new.php");
    }

    /**
     * Get diet data by diet type
     */
    public function getDietData()
    {
        $dietType = $_GET['type'] ?? '';
        
        if (empty($dietType)) {
            return Response::json(['error' => 'Diet type parameter is required'], 400);
        }
        
        try {
            // Get main diet plan data
            $sql = "SELECT * FROM diet_plans WHERE diet_type = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$dietType]);
            $result = $stmt->fetchAll();

            if (!$result || count($result) === 0) {
                return Response::json(['error' => 'Diet not found'], 404);
            }
            
            $dietPlan = $result[0];
            $dietPlanId = $dietPlan->id;
            
            // Get features
            $featuresSql = "SELECT feature_text FROM diet_features WHERE diet_plan_id = ? ORDER BY sort_order";
            $stmt = $this->db->prepare($featuresSql);
            $stmt->execute([$dietPlanId]);
            $features = $stmt->fetchAll();

            $dietPlan->overview_features = json_encode(array_column($features ?: [], 'feature_text'));
            
            // Get allowed foods
            $allowedSql = "SELECT food_name FROM diet_foods WHERE diet_plan_id = ? AND food_type = 'allowed' ORDER BY sort_order";
            $stmt = $this->db->prepare($allowedSql);
            $stmt->execute([$dietPlanId]);
            $allowed = $stmt->fetchAll();

            $dietPlan->allowed_foods = json_encode(array_column($allowed ?: [], 'food_name'));
            
            // Get avoid foods
            $avoidSql = "SELECT food_name FROM diet_foods WHERE diet_plan_id = ? AND food_type = 'avoid' ORDER BY sort_order";
            $stmt = $this->db->prepare($avoidSql);
            $stmt->execute([$dietPlanId]);
            $avoid = $stmt->fetchAll();
            $dietPlan->avoid_foods = json_encode(array_column($avoid ?: [], 'food_name'));
            
            // Get weekly meal plan
            $mealSql = "SELECT day_of_week, breakfast, lunch, dinner FROM diet_meal_plans WHERE diet_plan_id = ?";
            $stmt = $this->db->prepare($mealSql);
            $stmt->execute([$dietPlanId]);
            $meals = $stmt->fetchAll();

            $weekPlan = [];
            foreach ($meals ?: [] as $meal) {
                $weekPlan[$meal->day_of_week] = [
                    'breakfast' => $meal->breakfast,
                    'lunch' => $meal->lunch,
                    'dinner' => $meal->dinner
                ];
            }
            $dietPlan->weekly_plan = json_encode($weekPlan);
            
            // Get recipes
            $recipesSql = "SELECT title, time_minutes, servings, image_name, ingredients FROM diet_recipes WHERE diet_plan_id = ? ORDER BY sort_order";
            $stmt = $this->db->prepare($recipesSql);
            $stmt->execute([$dietPlanId]);
            $recipes = $stmt->fetchAll();

            $dietPlan->recipes = json_encode($recipes ?: []);
            
            // Get tips
            $tipsSql = "SELECT tip_text FROM diet_tips WHERE diet_plan_id = ? ORDER BY sort_order";
            $stmt = $this->db->prepare($tipsSql);
            $stmt->execute([$dietPlanId]);
            $tips = $stmt->fetchAll();

            $dietPlan->tips = json_encode(array_column($tips ?: [], 'tip_text'));
            
            return Response::json($dietPlan);
        } catch (\Exception $e) {
            return Response::json(['error' => 'Failed to fetch diet data'], 500);
        }
    }

    /**
     * Get all diet plans for table with full details
     */
    public function getAllDietsForTable()
    {
        try {
            $sql = "SELECT id, diet_type, hero_title, status 
                    FROM diet_plans ORDER BY id DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $diets = $stmt->fetchAll();
            
            return Response::json($diets);
        } catch (\Exception $e) {
            return Response::json(['error' => 'Failed to fetch diet plans'], 500);
        }
    }

    /**
     * Create new diet plan
     */
    public function createDiet()
    {
        try {
            // Handle multipart form data for file uploads
            if ($_SERVER['CONTENT_TYPE'] && strpos($_SERVER['CONTENT_TYPE'], 'multipart/form-data') !== false) {
                $files = $_FILES;
                $input = isset($_POST['data']) ? json_decode($_POST['data'], true) : $_POST;
            } else {
                $input = json_decode(file_get_contents('php://input'), true);
                $files = [];
            }
            
            if (!$input) {
                return Response::json(['error' => 'Invalid data'], 400);
            }

            // Validate essential diet fields
            $flat = [
                'diet' => $input['diet'] ?? null,
                'hero.title' => $input['hero']['title'] ?? null,
                'overview.title' => $input['overview']['title'] ?? null,
            ];
            $rules = [
                'diet' => 'required|in:keto,vegan,mediterranean,low-carb',
                'hero.title' => 'required|string|min:3|max:255',
                'overview.title' => 'required|string|min:3|max:255'
            ];
            [, $errors] = $this->validator->validate($flat, $rules);
            if (!empty($errors)) {
                return Response::json(['errors' => $errors], 422);
            }

            $dietType = $input['diet'] ?? '';
            $hero = $input['hero'] ?? [];
            $overview = $input['overview'] ?? [];
            $foods = $input['foods'] ?? [];
            $week = $input['week'] ?? [];
            $recipes = $input['recipes'] ?? [];
            $tips = $input['tips'] ?? [];

            // Log received data for debugging
            error_log("Create Diet - Type: {$dietType}, Foods Allowed: " . count($foods['allowed'] ?? []) . ", Foods Avoid: " . count($foods['avoid'] ?? []) . ", Recipes: " . count($recipes) . ", Tips: " . count($tips) . ", Week Days: " . count($week));

            // Check if diet type already exists
            $checkSql = "SELECT id FROM diet_plans WHERE diet_type = ?";
            $stmt = $this->db->prepare($checkSql);
            $stmt->execute([$dietType]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                return Response::json(['error' => 'Diet plan with this type already exists'], 400);
            }

            // Start transaction
            $this->db->beginTransaction();

            // Insert main diet plan
            $sql = "INSERT INTO diet_plans (diet_type, hero_title, hero_subtitle, 
                    overview_title, overview_text, status)
                    VALUES (?, ?, ?, ?, ?, 'active')";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $dietType,
                $hero['title'] ?? '',
                $hero['subtitle'] ?? '',
                $overview['title'] ?? '',
                $overview['text'] ?? ''
            ]);

            // Get diet plan ID
            $dietPlanId = $this->db->lastInsertId();

            // Insert features
            $featuresCount = 0;
            foreach ($overview['features'] ?? [] as $index => $feature) {
                if (!empty(trim($feature))) {
                    $stmt = $this->db->prepare("INSERT INTO diet_features (diet_plan_id, feature_text, sort_order) VALUES (?, ?, ?)");
                    $stmt->execute([$dietPlanId, trim($feature), $index]);
                    $featuresCount++;
                }
            }
            error_log("Inserted {$featuresCount} features for diet plan ID: {$dietPlanId}");

            // Insert foods
            $allowedCount = 0;
            foreach ($foods['allowed'] ?? [] as $index => $food) {
                if (!empty(trim($food))) {
                    $stmt = $this->db->prepare("INSERT INTO diet_foods (diet_plan_id, food_name, food_type, sort_order) VALUES (?, ?, 'allowed', ?)");
                    $stmt->execute([$dietPlanId, trim($food), $index]);
                    $allowedCount++;
                }
            }
            $avoidCount = 0;
            foreach ($foods['avoid'] ?? [] as $index => $food) {
                if (!empty(trim($food))) {
                    $stmt = $this->db->prepare("INSERT INTO diet_foods (diet_plan_id, food_name, food_type, sort_order) VALUES (?, ?, 'avoid', ?)");
                    $stmt->execute([$dietPlanId, trim($food), $index]);
                    $avoidCount++;
                }
            }
            error_log("Inserted {$allowedCount} allowed foods and {$avoidCount} avoid foods for diet plan ID: {$dietPlanId}");

            // Insert weekly meal plan
            $weekCount = 0;
            foreach ($week as $day => $meals) {
                if (is_array($meals)) {
                    $stmt = $this->db->prepare("INSERT INTO diet_meal_plans (diet_plan_id, day_of_week, breakfast, lunch, dinner) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $dietPlanId, 
                        $day, 
                        trim($meals['breakfast'] ?? ''), 
                        trim($meals['lunch'] ?? ''), 
                        trim($meals['dinner'] ?? '')
                    ]);
                    $weekCount++;
                }
            }
            error_log("Inserted {$weekCount} meal plan days for diet plan ID: {$dietPlanId}");

            // Insert recipes
            $recipesCount = 0;
            foreach ($recipes as $index => $recipe) {
                $imagePath = null;
                
                // Handle recipe image upload
                if (isset($files["recipe_image_{$index}"]) && $files["recipe_image_{$index}"]['error'] === UPLOAD_ERR_OK) {
                    try {
                        $imagePath = $this->handleFileUpload($files["recipe_image_{$index}"], 'image');
                    } catch (\Exception $e) {
                        error_log("Failed to upload recipe image: " . $e->getMessage());
                    }
                }
                
                $rTitle = isset($recipe['title']) ? substr((string)$recipe['title'], 0, 255) : '';
                $rTime = isset($recipe['time']) && is_numeric($recipe['time']) ? max(1, (int)$recipe['time']) : 15;
                $rServ = isset($recipe['servings']) && is_numeric($recipe['servings']) ? max(1, (int)$recipe['servings']) : 2;

                if (!empty($rTitle)) {
                    $stmt = $this->db->prepare("INSERT INTO diet_recipes (diet_plan_id, title, time_minutes, servings, image_name, ingredients, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $ingredients = is_array($recipe['ingredients'] ?? []) 
                        ? implode('\\n', array_filter($recipe['ingredients'])) 
                        : (trim($recipe['ingredients'] ?? '') ?: '');
                    $stmt->execute([$dietPlanId, $rTitle, $rTime, $rServ, 
                         $imagePath ?: ($recipe['imageName'] ?? ''), $ingredients, $index]);
                    $recipesCount++;
                }
            }
            error_log("Inserted {$recipesCount} recipes for diet plan ID: {$dietPlanId}");

            // Insert tips
            $tipsCount = 0;
            foreach ($tips as $index => $tip) {
                if (!empty(trim($tip))) {
                    $stmt = $this->db->prepare("INSERT INTO diet_tips (diet_plan_id, tip_text, sort_order) VALUES (?, ?, ?)");
                    $stmt->execute([$dietPlanId, trim($tip), $index]);
                    $tipsCount++;
                }
            }
            error_log("Inserted {$tipsCount} tips for diet plan ID: {$dietPlanId}");

            $this->db->commit();
            
            error_log("Diet plan created successfully - ID: {$dietPlanId}, Type: {$dietType}");
            return Response::json([
                'message' => 'Diet plan created successfully', 
                'diet_type' => $dietType,
                'diet_plan_id' => $dietPlanId,
                'summary' => [
                    'features' => $featuresCount,
                    'allowed_foods' => $allowedCount,
                    'avoid_foods' => $avoidCount,
                    'meal_plan_days' => $weekCount,
                    'recipes' => $recipesCount,
                    'tips' => $tipsCount
                ]
            ]);
        } catch (\Exception $e) {
            $this->db->rollback();
            return Response::json(['error' => 'Failed to create diet plan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Delete diet plan
     */
    public function deleteDiet()
    {
        try {
            $dietType = $_GET['type'] ?? '';
            
            if (empty($dietType)) {
                return Response::json(['error' => 'Diet type parameter is required'], 400);
            }
            
            // Start transaction
            $this->db->beginTransaction();

            // Get diet plan ID
            $sql = "SELECT id FROM diet_plans WHERE diet_type = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$dietType]);
            $dietPlan = $stmt->fetch();
            
            if (!$dietPlan) {
                $this->db->rollback();
                return Response::json(['error' => 'Diet plan not found'], 404);
            }
            
            $dietPlanId = $dietPlan->id;

            // Delete related data
            $tables = [
                'diet_features',
                'diet_foods',
                'diet_meal_plans',
                'diet_recipes',
                'diet_tips'
            ];
            
            foreach ($tables as $table) {
                $stmt = $this->db->prepare("DELETE FROM {$table} WHERE diet_plan_id = ?");
                $stmt->execute([$dietPlanId]);
            }

            // Delete main diet plan
            $stmt = $this->db->prepare("DELETE FROM diet_plans WHERE id = ?");
            $stmt->execute([$dietPlanId]);

            $this->db->commit();
            
            return Response::json(['message' => 'Diet plan deleted successfully']);
        } catch (\Exception $e) {
            $this->db->rollback();
            return Response::json(['error' => 'Failed to delete diet plan'], 500);
        }
    }

    /**
     * Handle file upload
     */
    private function handleFileUpload($file, $type = 'image')
    {
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $allowedTypes = $type === 'image' 
            ? ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp']
            : ['video/mp4', 'video/webm', 'video/ogg', 'video/avi', 'video/mov'];

        if (!in_array($file['type'], $allowedTypes)) {
            throw new \Exception('Invalid file type');
        }

        $maxSize = $type === 'image' ? 5 * 1024 * 1024 : 50 * 1024 * 1024; // 5MB for images, 50MB for videos
        if ($file['size'] > $maxSize) {
            throw new \Exception('File too large');
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $uploadDir = $type === 'image' ? 'uploads/images/' : 'uploads/videos/';
        $uploadPath = $uploadDir . $filename;

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return $uploadPath;
        }

        throw new \Exception('Failed to upload file');
    }

    /**
     * Update diet data
     */
    public function updateDiet()
    {
        try {
            // Handle multipart form data for file uploads
            if ($_SERVER['CONTENT_TYPE'] && strpos($_SERVER['CONTENT_TYPE'], 'multipart/form-data') !== false) {
                $files = $_FILES;
                // Get JSON data from 'data' field in FormData
                $input = isset($_POST['data']) ? json_decode($_POST['data'], true) : $_POST;
            } else {
                $input = json_decode(file_get_contents('php://input'), true);
                $files = [];
            }
            
            if (!$input) {
                return Response::json(['error' => 'Invalid data'], 400);
            }

            // Basic validation for main fields
            $flat = [
                'diet' => $input['diet'] ?? null,
                'hero.title' => $input['hero']['title'] ?? null,
                'overview.title' => $input['overview']['title'] ?? null,
            ];
            $rules = [
                'diet' => 'required|in:keto,vegan,mediterranean,low-carb',
                'hero.title' => 'required|string|min:3|max:255',
                'overview.title' => 'required|string|min:3|max:255'
            ];
            [, $errors] = $this->validator->validate($flat, $rules);
            if (!empty($errors)) {
                return Response::json(['errors' => $errors], 422);
            }

            $dietType = $input['diet'] ?? '';
            $hero = $input['hero'] ?? [];
            $overview = $input['overview'] ?? [];
            $foods = $input['foods'] ?? [];
            $week = $input['week'] ?? [];
            $recipes = $input['recipes'] ?? [];
            $tips = $input['tips'] ?? [];

            // Start transaction
            $this->db->beginTransaction();

            // Update main diet plan
            $sql = "UPDATE diet_plans SET 
                    hero_title = ?, hero_subtitle = ?, 
                    overview_title = ?, overview_text = ?
                    WHERE diet_type = ?";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $hero['title'] ?? '',
                $hero['subtitle'] ?? '',
                $overview['title'] ?? '',
                $overview['text'] ?? '',
                $dietType
            ]);

            // Get diet plan ID
            $dietPlanSql = "SELECT id FROM diet_plans WHERE diet_type = ?";
            $stmt = $this->db->prepare($dietPlanSql);
            $stmt->execute([$dietType]);
            $dietPlanResult = $stmt->fetchAll();
            $dietPlanId = $dietPlanResult[0]->id;

            // Update features
            $stmt = $this->db->prepare("DELETE FROM diet_features WHERE diet_plan_id = ?");
            $stmt->execute([$dietPlanId]);
            foreach ($overview['features'] ?? [] as $index => $feature) {
                $stmt = $this->db->prepare("INSERT INTO diet_features (diet_plan_id, feature_text, sort_order) VALUES (?, ?, ?)");
                $stmt->execute([$dietPlanId, $feature, $index]);
            }

            // Update foods
            $stmt = $this->db->prepare("DELETE FROM diet_foods WHERE diet_plan_id = ?");
            $stmt->execute([$dietPlanId]);
            foreach ($foods['allowed'] ?? [] as $index => $food) {
                $stmt = $this->db->prepare("INSERT INTO diet_foods (diet_plan_id, food_name, food_type, sort_order) VALUES (?, ?, 'allowed', ?)");
                $stmt->execute([$dietPlanId, $food, $index]);
            }
            foreach ($foods['avoid'] ?? [] as $index => $food) {
                $stmt = $this->db->prepare("INSERT INTO diet_foods (diet_plan_id, food_name, food_type, sort_order) VALUES (?, ?, 'avoid', ?)");
                $stmt->execute([$dietPlanId, $food, $index]);
            }

            // Update weekly meal plan
            $stmt = $this->db->prepare("DELETE FROM diet_meal_plans WHERE diet_plan_id = ?");
            $stmt->execute([$dietPlanId]);
            foreach ($week as $day => $meals) {
                $stmt = $this->db->prepare("INSERT INTO diet_meal_plans (diet_plan_id, day_of_week, breakfast, lunch, dinner) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$dietPlanId, $day, $meals['breakfast'] ?? '', $meals['lunch'] ?? '', $meals['dinner'] ?? '']);
            }

            // Update recipes
            $stmt = $this->db->prepare("DELETE FROM diet_recipes WHERE diet_plan_id = ?");
            $stmt->execute([$dietPlanId]);
            foreach ($recipes as $index => $recipe) {
                $imagePath = null;
                
                // Handle recipe image upload
                if (isset($files["recipe_image_{$index}"]) && $files["recipe_image_{$index}"]['error'] === UPLOAD_ERR_OK) {
                    try {
                        $imagePath = $this->handleFileUpload($files["recipe_image_{$index}"], 'image');
                    } catch (\Exception $e) {
                        // Log error but continue with other recipes
                        error_log("Failed to upload recipe image: " . $e->getMessage());
                    }
                }
                
                $rTitle = isset($recipe['title']) ? substr((string)$recipe['title'], 0, 255) : '';
                $rTime = isset($recipe['time']) && is_numeric($recipe['time']) ? max(1, (int)$recipe['time']) : 15;
                $rServ = isset($recipe['servings']) && is_numeric($recipe['servings']) ? max(1, (int)$recipe['servings']) : 2;

                $stmt = $this->db->prepare("INSERT INTO diet_recipes (diet_plan_id, title, time_minutes, servings, image_name, ingredients, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$dietPlanId, $rTitle, $rTime, $rServ, 
                     $imagePath ?: ($recipe['imageName'] ?? ''), $recipe['ingredients'] ? implode('\\n', $recipe['ingredients']) : '', $index]);
            }

            // Update tips
            $stmt = $this->db->prepare("DELETE FROM diet_tips WHERE diet_plan_id = ?");
            $stmt->execute([$dietPlanId]);
            foreach ($tips as $index => $tip) {
                $stmt = $this->db->prepare("INSERT INTO diet_tips (diet_plan_id, tip_text, sort_order) VALUES (?, ?, ?)");
                $stmt->execute([$dietPlanId, $tip, $index]);
            }

            $this->db->commit();
            
            return Response::json(['message' => 'Diet updated successfully']);
        } catch (\Exception $e) {
            $this->db->rollback();
            return Response::json(['error' => 'Failed to update diet'], 500);
        }
    }

    /**
     * Get exercise data by exercise type
     */
    public function getExerciseData()
    {
        $exerciseType = $_GET['type'] ?? '';
        
        if (empty($exerciseType)) {
            return Response::json(['error' => 'Exercise type parameter is required'], 400);
        }
        
        try {
            // Get main exercise data
            $sql = "SELECT * FROM exercises WHERE exercise_type = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$exerciseType]);
            $result = $stmt->fetchAll();
            
            if (!$result || count($result) === 0) {
                return Response::json(['error' => 'Exercise not found'], 404);
            }
            
            $exercise = $result[0];
            $exerciseId = $exercise->id;
            
            // Get benefits
            $benefitsSql = "SELECT benefit_text FROM exercise_benefits WHERE exercise_id = ? ORDER BY sort_order";
            $stmt = $this->db->prepare($benefitsSql);
            $stmt->execute([$exerciseId]);
            $benefits = $stmt->fetchAll();

            $exercise->benefits = json_encode(array_column($benefits ?: [], 'benefit_text'));
            
            // Get target muscles
            $musclesSql = "SELECT muscle_name FROM exercise_muscles WHERE exercise_id = ? ORDER BY sort_order";
            $stmt = $this->db->prepare($musclesSql);
            $stmt->execute([$exerciseId]);
            $muscles = $stmt->fetchAll();

            $exercise->target_muscles = json_encode(array_column($muscles ?: [], 'muscle_name'));
            
            // Get steps
            $stepsSql = "SELECT title, description, duration_seconds, repetitions, image_name FROM exercise_steps WHERE exercise_id = ? ORDER BY sort_order";
            $stmt = $this->db->prepare($stepsSql);
            $stmt->execute([$exerciseId]);
            $steps = $stmt->fetchAll();

            $exercise->steps = json_encode($steps ?: []);
            
            // Get required equipment
            $requiredSql = "SELECT equipment_name FROM exercise_equipment WHERE exercise_id = ? AND equipment_type = 'required' ORDER BY sort_order";
            $stmt = $this->db->prepare($requiredSql);
            $stmt->execute([$exerciseId]);
            $required = $stmt->fetchAll();

            $exercise->required_equipment = json_encode(array_column($required ?: [], 'equipment_name'));
            
            // Get optional equipment
            $optionalSql = "SELECT equipment_name FROM exercise_equipment WHERE exercise_id = ? AND equipment_type = 'optional' ORDER BY sort_order";
            $stmt = $this->db->prepare($optionalSql);
            $stmt->execute([$exerciseId]);
            $optional = $stmt->fetchAll();

            $exercise->optional_equipment = json_encode(array_column($optional ?: [], 'equipment_name'));
            
            // Get tips
            $tipsSql = "SELECT tip_text FROM exercise_tips WHERE exercise_id = ? ORDER BY sort_order";
            $stmt = $this->db->prepare($tipsSql);
            $stmt->execute([$exerciseId]);
            $tips = $stmt->fetchAll();

            $exercise->tips = json_encode(array_column($tips ?: [], 'tip_text'));
            
            return Response::json($exercise);
        } catch (\Exception $e) {
            return Response::json(['error' => 'Failed to fetch exercise data'], 500);
        }
    }

    /**
     * Get all exercises for dropdown
     */
    public function getAllExercises()
    {
        try {
            $sql = "SELECT exercise_type, hero_title FROM exercises ORDER BY hero_title";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $exercises = $stmt->fetchAll();
            
            return Response::json($exercises);
        } catch (\Exception $e) {
            return Response::json(['error' => 'Failed to fetch exercises'], 500);
        }
    }

    /**
     * Get all exercises for table with full details
     */
    public function getAllExercisesForTable()
    {
        try {
            $sql = "SELECT id, exercise_type, hero_title, category, difficulty, duration_minutes, status 
                    FROM exercises ORDER BY id DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $exercises = $stmt->fetchAll();
            
            // Log for debugging
            error_log("getAllExercisesForTable: Found " . count($exercises) . " exercises");
            
            return Response::json($exercises);
        } catch (\PDOException $e) {
            error_log("Database error in getAllExercisesForTable: " . $e->getMessage());
            return Response::json(['error' => 'Database error: ' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            error_log("Error in getAllExercisesForTable: " . $e->getMessage());
            return Response::json(['error' => 'Failed to fetch exercises: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Create new exercise
     */
    public function createExercise()
    {
        try {
            // Handle multipart form data for file uploads
            if ($_SERVER['CONTENT_TYPE'] && strpos($_SERVER['CONTENT_TYPE'], 'multipart/form-data') !== false) {
                $files = $_FILES;
                $input = isset($_POST['data']) ? json_decode($_POST['data'], true) : $_POST;
            } else {
                $input = json_decode(file_get_contents('php://input'), true);
                $files = [];
            }
            
            if (!$input) {
                return Response::json(['error' => 'Invalid data'], 400);
            }

            // Validate essential exercise fields
            $flatEx = [
                'hero.title' => $input['hero']['title'] ?? null,
                'overview.title' => $input['overview']['title'] ?? null,
                'overview.difficulty' => $input['overview']['difficulty'] ?? null,
                'overview.duration' => $input['overview']['duration'] ?? null,
                'overview.category' => $input['overview']['category'] ?? null,
            ];
            $rulesEx = [
                'hero.title' => 'required|string|min:3|max:255',
                'overview.title' => 'required|string|min:3|max:255',
                'overview.difficulty' => 'in:beginner,intermediate,advanced',
                'overview.duration' => 'integer|between:0,300',
                'overview.category' => 'in:cardio,strength,flexibility,core,upper-body,lower-body',
            ];
            [, $errorsEx] = $this->validator->validate($flatEx, $rulesEx);
            if (!empty($errorsEx)) {
                return Response::json(['errors' => $errorsEx], 422);
            }

            // Generate unique exercise_type from title
            $heroTitle = $input['hero']['title'] ?? '';
            $exerciseType = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $heroTitle)) . '-' . time();

            $hero = $input['hero'] ?? [];
            $overview = $input['overview'] ?? [];
            $steps = $input['steps'] ?? [];
            $equipment = $input['equipment'] ?? [];
            $media = $input['media'] ?? [];
            $tips = $input['tips'] ?? [];

            // Start transaction
            $this->db->beginTransaction();

            // Handle exercise image upload
            $exerciseImagePath = null;
            if (isset($files['exercise_image']) && $files['exercise_image']['error'] === UPLOAD_ERR_OK) {
                try {
                    $exerciseImagePath = $this->handleFileUpload($files['exercise_image'], 'image');
                } catch (\Exception $e) {
                    error_log("Failed to upload exercise image: " . $e->getMessage());
                }
            }

            // Insert main exercise
            $sql = "INSERT INTO exercises (exercise_type, hero_title, hero_subtitle, 
                    overview_title, overview_text, difficulty, duration_minutes, 
                    category, image_name, video_url, sets, rest_time_seconds, frequency_per_week, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $exerciseType,
                $hero['title'] ?? '',
                $hero['subtitle'] ?? '',
                $overview['title'] ?? '',
                $overview['text'] ?? '',
                $overview['difficulty'] ?? 'beginner',
                $overview['duration'] ?? 30,
                $overview['category'] ?? 'cardio',
                $exerciseImagePath ?: ($media['imageName'] ?? ''),
                $media['videoUrl'] ?? '',
                $overview['sets'] ?? '3-4 sets',
                $overview['rest_time_seconds'] ?? 45,
                $overview['frequency_per_week'] ?? '2-3 times per week'
            ]);

            // Get exercise ID
            $exerciseId = $this->db->lastInsertId();

            // Insert benefits
            foreach ($overview['benefits'] ?? [] as $index => $benefit) {
                $stmt = $this->db->prepare("INSERT INTO exercise_benefits (exercise_id, benefit_text, sort_order) VALUES (?, ?, ?)");
                $stmt->execute([$exerciseId, $benefit, $index]);
            }

            // Insert target muscles
            foreach ($overview['muscles'] ?? [] as $index => $muscle) {
                $stmt = $this->db->prepare("INSERT INTO exercise_muscles (exercise_id, muscle_name, sort_order) VALUES (?, ?, ?)");
                $stmt->execute([$exerciseId, $muscle, $index]);
            }

            // Insert steps
            foreach ($steps as $index => $step) {
                $stepImagePath = null;
                
                // Handle step image upload
                if (isset($files["step_image_{$index}"]) && $files["step_image_{$index}"]['error'] === UPLOAD_ERR_OK) {
                    try {
                        $stepImagePath = $this->handleFileUpload($files["step_image_{$index}"], 'image');
                    } catch (\Exception $e) {
                        error_log("Failed to upload step image: " . $e->getMessage());
                    }
                }

                $stmt = $this->db->prepare("INSERT INTO exercise_steps (exercise_id, title, description, duration_seconds, repetitions, image_name, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$exerciseId, $step['title'] ?? '', $step['description'] ?? '', 
                     $step['duration'] ?? 30, $step['reps'] ?? 10, $stepImagePath ?: ($step['imageName'] ?? ''), $index]);
            }

            // Insert equipment
            foreach ($equipment['required'] ?? [] as $index => $equip) {
                $stmt = $this->db->prepare("INSERT INTO exercise_equipment (exercise_id, equipment_name, equipment_type, sort_order) VALUES (?, ?, 'required', ?)");
                $stmt->execute([$exerciseId, $equip, $index]);
            }
            foreach ($equipment['optional'] ?? [] as $index => $equip) {
                $stmt = $this->db->prepare("INSERT INTO exercise_equipment (exercise_id, equipment_name, equipment_type, sort_order) VALUES (?, ?, 'optional', ?)");
                $stmt->execute([$exerciseId, $equip, $index]);
            }

            // Insert tips
            foreach ($tips as $index => $tip) {
                $stmt = $this->db->prepare("INSERT INTO exercise_tips (exercise_id, tip_text, sort_order) VALUES (?, ?, ?)");
                $stmt->execute([$exerciseId, $tip, $index]);
            }

            $this->db->commit();
            
            return Response::json(['message' => 'Exercise created successfully', 'exercise_type' => $exerciseType]);
        } catch (\Exception $e) {
            $this->db->rollback();
            return Response::json(['error' => 'Failed to create exercise: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Delete exercise
     */
    public function deleteExercise()
    {
        try {
            $exerciseType = $_GET['type'] ?? '';
            
            if (empty($exerciseType)) {
                return Response::json(['error' => 'Exercise type parameter is required'], 400);
            }
            
            // Start transaction
            $this->db->beginTransaction();

            // Get exercise ID
            $sql = "SELECT id FROM exercises WHERE exercise_type = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$exerciseType]);
            $exercise = $stmt->fetch();
            
            if (!$exercise) {
                $this->db->rollback();
                return Response::json(['error' => 'Exercise not found'], 404);
            }
            
            $exerciseId = $exercise->id;

            // Delete related data
            $tables = [
                'exercise_benefits',
                'exercise_muscles',
                'exercise_steps',
                'exercise_equipment',
                'exercise_tips'
            ];
            
            foreach ($tables as $table) {
                $stmt = $this->db->prepare("DELETE FROM {$table} WHERE exercise_id = ?");
                $stmt->execute([$exerciseId]);
            }

            // Delete main exercise
            $stmt = $this->db->prepare("DELETE FROM exercises WHERE id = ?");
            $stmt->execute([$exerciseId]);

            $this->db->commit();
            
            return Response::json(['message' => 'Exercise deleted successfully']);
        } catch (\Exception $e) {
            $this->db->rollback();
            return Response::json(['error' => 'Failed to delete exercise'], 500);
        }
    }

    /**
     * Update exercise data
     */
    public function updateExercise()
    {   
        try {
            // Handle multipart form data for file uploads
            if ($_SERVER['CONTENT_TYPE'] && strpos($_SERVER['CONTENT_TYPE'], 'multipart/form-data') !== false) {
                $files = $_FILES;
                // Get JSON data from 'data' field in FormData
                $input = isset($_POST['data']) ? json_decode($_POST['data'], true) : $_POST;
            } else {
                $input = json_decode(file_get_contents('php://input'), true);
                $files = [];
            }
            
            if (!$input) {
                return Response::json(['error' => 'Invalid data'], 400);
            }

            // Validate essential exercise fields
            $flatEx = [
                'exercise' => $input['exercise'] ?? null,
                'hero.title' => $input['hero']['title'] ?? null,
                'overview.title' => $input['overview']['title'] ?? null,
                'overview.difficulty' => $input['overview']['difficulty'] ?? null,
                'overview.duration' => $input['overview']['duration'] ?? null,
                'overview.category' => $input['overview']['category'] ?? null,
                'overview.rest_time_seconds' => $input['overview']['rest_time_seconds'] ?? null,
            ];
            $rulesEx = [
                'exercise' => 'required|string|min:2|max:100',
                'hero.title' => 'required|string|min:3|max:255',
                'overview.title' => 'required|string|min:3|max:255',
                'overview.difficulty' => 'in:beginner,intermediate,advanced',
                'overview.duration' => 'integer|between:0,300',
                'overview.category' => 'in:cardio,strength,flexibility,core,upper-body,lower-body',
                'overview.rest_time_seconds' => 'integer|between:0,600'
            ];
            [, $errorsEx] = $this->validator->validate($flatEx, $rulesEx);
            if (!empty($errorsEx)) {
                return Response::json(['errors' => $errorsEx], 422);
            }

            $exerciseType = $input['exercise'] ?? '';
            $hero = $input['hero'] ?? [];
            $overview = $input['overview'] ?? [];
            $steps = $input['steps'] ?? [];
            $equipment = $input['equipment'] ?? [];
            $media = $input['media'] ?? [];
            $tips = $input['tips'] ?? [];

            // Start transaction
            $this->db->beginTransaction();

            // Handle exercise image upload
            $exerciseImagePath = null;
            if (isset($files['exercise_image']) && $files['exercise_image']['error'] === UPLOAD_ERR_OK) {
                try {
                    $exerciseImagePath = $this->handleFileUpload($files['exercise_image'], 'image');
                } catch (\Exception $e) {
                    error_log("Failed to upload exercise image: " . $e->getMessage());
                }
            }

            // Update main exercise
            $sql = "UPDATE exercises SET 
                    hero_title = ?, hero_subtitle = ?, 
                    overview_title = ?, overview_text = ?, difficulty = ?, duration_minutes = ?, 
                    category = ?, image_name = ?, video_url = ?, sets = ?, rest_time_seconds = ?, frequency_per_week = ?
                    WHERE exercise_type = ?";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $hero['title'] ?? '',
                $hero['subtitle'] ?? '',
                $overview['title'] ?? '',
                $overview['text'] ?? '',
                $overview['difficulty'] ?? 'beginner',
                $overview['duration'] ?? 30,
                $overview['category'] ?? 'cardio',
                $exerciseImagePath ?: ($media['imageName'] ?? ''),
                $media['videoUrl'] ?? '',
                $overview['sets'] ?? '3-4 sets',
                $overview['rest_time_seconds'] ?? 45,
                $overview['frequency_per_week'] ?? '2-3 times per week',
                $exerciseType
            ]);

            // Get exercise ID
            $exerciseSql = "SELECT id FROM exercises WHERE exercise_type = ?";
            $stmt = $this->db->prepare($exerciseSql);
            $stmt->execute([$exerciseType]);
            $exerciseResult = $stmt->fetchAll();

            $exerciseId = $exerciseResult[0]->id;

            // Update benefits
            $stmt = $this->db->prepare("DELETE FROM exercise_benefits WHERE exercise_id = ?");
            $stmt->execute([$exerciseId]);
            foreach ($overview['benefits'] ?? [] as $index => $benefit) {
                $stmt = $this->db->prepare("INSERT INTO exercise_benefits (exercise_id, benefit_text, sort_order) VALUES (?, ?, ?)");
                $stmt->execute([$exerciseId, $benefit, $index]);
            }

            // Update target muscles
            $stmt = $this->db->prepare("DELETE FROM exercise_muscles WHERE exercise_id = ?");
            $stmt->execute([$exerciseId]);
            foreach ($overview['muscles'] ?? [] as $index => $muscle) {
                $stmt = $this->db->prepare("INSERT INTO exercise_muscles (exercise_id, muscle_name, sort_order) VALUES (?, ?, ?)");
                $stmt->execute([$exerciseId, $muscle, $index]);
            }

            // Update steps
            $stmt = $this->db->prepare("DELETE FROM exercise_steps WHERE exercise_id = ?");
            $stmt->execute([$exerciseId]);
            foreach ($steps as $index => $step) {
                $stepImagePath = null;
                
                // Handle step image upload
                if (isset($files["step_image_{$index}"]) && $files["step_image_{$index}"]['error'] === UPLOAD_ERR_OK) {
                    try {
                        $stepImagePath = $this->handleFileUpload($files["step_image_{$index}"], 'image');
                        error_log("Step {$index} image uploaded: {$stepImagePath}");
                    } catch (\Exception $e) {
                        error_log("Failed to upload step image {$index}: " . $e->getMessage());
                    }
                } else {
                    error_log("Step {$index} no file uploaded. imageName: " . ($step['imageName'] ?? 'empty'));
                }

                // Use uploaded file path if available, otherwise use imageName from payload
                $finalImageName = $stepImagePath ?: ($step['imageName'] ?? '');
                error_log("Step {$index} final image_name: {$finalImageName}");

                $stmt = $this->db->prepare("INSERT INTO exercise_steps (exercise_id, title, description, duration_seconds, repetitions, image_name, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$exerciseId, $step['title'] ?? '', $step['description'] ?? '', 
                     $step['duration'] ?? 30, $step['reps'] ?? 10, $finalImageName, $index]);
            }

            // Update equipment
            $stmt = $this->db->prepare("DELETE FROM exercise_equipment WHERE exercise_id = ?");
            $stmt->execute([$exerciseId]);
            foreach ($equipment['required'] ?? [] as $index => $equip) {
                $stmt = $this->db->prepare("INSERT INTO exercise_equipment (exercise_id, equipment_name, equipment_type, sort_order) VALUES (?, ?, 'required', ?)");
                $stmt->execute([$exerciseId, $equip, $index]);
            }
            foreach ($equipment['optional'] ?? [] as $index => $equip) {
                $stmt = $this->db->prepare("INSERT INTO exercise_equipment (exercise_id, equipment_name, equipment_type, sort_order) VALUES (?, ?, 'optional', ?)");
                $stmt->execute([$exerciseId, $equip, $index]);
            }

            // Update tips
            $stmt = $this->db->prepare("DELETE FROM exercise_tips WHERE exercise_id = ?");
            $stmt->execute([$exerciseId]);
            foreach ($tips as $index => $tip) {
                $stmt = $this->db->prepare("INSERT INTO exercise_tips (exercise_id, tip_text, sort_order) VALUES (?, ?, ?)");
                $stmt->execute([$exerciseId, $tip, $index]);
            }

            $this->db->commit();
            
            return Response::json(['message' => 'Exercise updated successfully']);
        } catch (\Exception $e) {
            $this->db->rollback();
            return Response::json(['error' => 'Failed to update exercise'], 500);
        }
    }

    /**
     * Get all users
     */
    public function getUsers()
    {
        try {
            $sql = "SELECT id, name, email, phone, role, status FROM users ORDER BY id DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll();
            
            return Response::json($result ?? []);
        } catch (\Exception $e) {
            return Response::json(['error' => 'Failed to fetch users'], 500);
        }
    }

    /**
     * Create or update user
     */
    public function saveUser()
    {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                return Response::json(['error' => 'Invalid JSON data'], 400);
            }

            $id = $input['id'] ?? null;
            $rules = [
                'name' => 'required|string|min:2|max:100',
                'email' => 'required|email|max:255',
                'password' => 'string|min:6',
                'phone' => 'string|max:20',
                'role' => 'in:user,admin',
                'status' => 'in:active,inactive'
            ];
            [$san, $errors] = $this->validator->validate($input, $rules);
            if (!empty($errors)) {
                return Response::json(['errors' => $errors], 422);
            }

            $name = $san['name'] ?? '';
            $email = $san['email'] ?? '';
            $password = $san['password'] ?? '';
            $phone = $san['phone'] ?? '';
            $role = $san['role'] ?? 'user';
            $status = $san['status'] ?? 'active';

            if ($id) {
                // Update existing user
                if ($password) {
                    $hashed = password_hash($password, PASSWORD_BCRYPT);
                    $sql = "UPDATE users SET name = ?, email = ?, password = ?, phone = ?, role = ?, status = ? WHERE id = ?";
                    $stmt = $this->db->prepare($sql);
                    $stmt->execute([$name, $email, $hashed, $phone, $role, $status, $id]);
                } else {
                    $sql = "UPDATE users SET name = ?, email = ?, phone = ?, role = ?, status = ? WHERE id = ?";
                    $stmt = $this->db->prepare($sql);
                    $stmt->execute([$name, $email, $phone, $role, $status, $id]);
                }
            } else {
                // Create new user
                $sql = "INSERT INTO users (name, email, password, phone, role, status) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $this->db->prepare($sql);
                $hashed = $password ? password_hash($password, PASSWORD_BCRYPT) : password_hash(bin2hex(random_bytes(6)), PASSWORD_BCRYPT);
                $stmt->execute([$name, $email, $hashed, $phone, $role, $status]);
            }
            
            return Response::json(['message' => 'User saved successfully']);
        } catch (\Exception $e) {
            return Response::json(['error' => 'Failed to save user'], 500);
        }
    }

    /**
     * Delete user
     */
    public function deleteUser()
    {
        try {
            $id = $_GET['id'] ?? '';
            
            if (empty($id)) {
                return Response::json(['error' => 'User ID parameter is required'], 400);
            }
            
            // Delete user from user_data table
            $sql = "DELETE FROM user_data WHERE user_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);

            // Delete user from users table
            $sql = "DELETE FROM users WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            
            return Response::json(['message' => 'User deleted successfully']);
        } catch (\Exception $e) {
            return Response::json(['error' => 'Failed to delete user'], 500);
        }
    }
}
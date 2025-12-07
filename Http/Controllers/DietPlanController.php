<?php

namespace Http\Controllers;

use Core\Database;
use Core\Response;

class DietPlanController {
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function veganPlansView() {
        return view("vegan-diet.php");
    }

    public function ketoPlansView() {
        return view("keto-diet.php");
    }

    public function mediterraneanPlansView() {
        return view("mediterranean-diet.php");
    }

    public function lowCarbPlansView() {
        return view("low-carb-diet.php");
    }

    /**
     * Get diet plan data for public pages
     */
    public function getDietPlanData()
    {
        $dietType = $_GET['type'] ?? '';
        
        if (empty($dietType)) {
            return Response::json(['error' => 'Diet type parameter is required'], 400);
        }
        
        try {
            // Get main diet plan data - try active first, then any status
            $sql = "SELECT * FROM diet_plans WHERE diet_type = ? AND status = 'active'";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$dietType]);
            $result = $stmt->fetchAll();

            // If no active diet found, try to get any diet with this type
            if (!$result || count($result) === 0) {
                $sql = "SELECT * FROM diet_plans WHERE diet_type = ? LIMIT 1";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([$dietType]);
                $result = $stmt->fetchAll();
            }

            if (!$result || count($result) === 0) {
                return Response::json(['error' => 'Diet not found. Please check if the diet plan exists in the database.'], 404);
            }
            
            $dietPlan = $result[0];
            $dietPlanId = $dietPlan->id;
            
            // Get features
            $featuresSql = "SELECT feature_text FROM diet_features WHERE diet_plan_id = ? ORDER BY sort_order";
            $stmt = $this->db->prepare($featuresSql);
            $stmt->execute([$dietPlanId]);
            $features = $stmt->fetchAll();

            $dietPlan->features = $features ? array_column($features, 'feature_text') : [];
            
            // Get allowed foods
            $allowedSql = "SELECT food_name FROM diet_foods WHERE diet_plan_id = ? AND food_type = 'allowed' ORDER BY sort_order";
            $stmt = $this->db->prepare($allowedSql);
            $stmt->execute([$dietPlanId]);
            $allowed = $stmt->fetchAll();

            $dietPlan->allowed_foods = $allowed ? array_column($allowed, 'food_name') : [];
            
            // Get avoid foods
            $avoidSql = "SELECT food_name FROM diet_foods WHERE diet_plan_id = ? AND food_type = 'avoid' ORDER BY sort_order";
            $stmt = $this->db->prepare($avoidSql);
            $stmt->execute([$dietPlanId]);
            $avoid = $stmt->fetchAll();
            $dietPlan->avoid_foods = $avoid ? array_column($avoid, 'food_name') : [];
            
            // Get weekly meal plan
            $mealSql = "SELECT day_of_week, breakfast, lunch, dinner FROM diet_meal_plans WHERE diet_plan_id = ? ORDER BY FIELD(day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday')";
            $stmt = $this->db->prepare($mealSql);
            $stmt->execute([$dietPlanId]);
            $meals = $stmt->fetchAll();

            $dietPlan->meal_plan = $meals ?: [];
            
            // Get recipes
            $recipesSql = "SELECT title, time_minutes, servings, image_name, ingredients FROM diet_recipes WHERE diet_plan_id = ? ORDER BY sort_order";
            $stmt = $this->db->prepare($recipesSql);
            $stmt->execute([$dietPlanId]);
            $recipes = $stmt->fetchAll();

            $dietPlan->recipes = $recipes ?: [];
            
            // Get tips
            $tipsSql = "SELECT tip_text FROM diet_tips WHERE diet_plan_id = ? ORDER BY sort_order";
            $stmt = $this->db->prepare($tipsSql);
            $stmt->execute([$dietPlanId]);
            $tips = $stmt->fetchAll();

            $dietPlan->tips = $tips ? array_column($tips, 'tip_text') : [];
            
            // Convert object to array for JSON encoding
            $dietPlanArray = (array) $dietPlan;
            
            return Response::json($dietPlanArray);
        } catch (\Exception $e) {
            error_log("Diet plan error: " . $e->getMessage());
            return Response::json(['error' => 'Failed to fetch diet data: ' . $e->getMessage()], 500);
        }
    }
}
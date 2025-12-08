<?php

namespace Http\Controllers;

use Core\Database;
use Core\Response;
use PDO;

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
            // Normalize diet type to match database values
            $dietTypeMap = [
                'vegan' => 'vegan',
                'keto' => 'keto',
                'mediterranean' => 'mediterranean',
                'low-carb' => 'low-carb'
            ];
            
            $normalizedDietType = $dietTypeMap[$dietType] ?? $dietType;
            
            // Get main diet plan data - try active first, then any status
            $sql = "SELECT * FROM diet_plans WHERE diet_type = ? AND status = 'active'";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$normalizedDietType]);
            $result = $stmt->fetchAll(PDO::FETCH_OBJ);

            // If no active diet found, try to get any diet with this type
            if (!$result || count($result) === 0) {
                $sql = "SELECT * FROM diet_plans WHERE diet_type = ? LIMIT 1";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([$normalizedDietType]);
                $result = $stmt->fetchAll(PDO::FETCH_OBJ);
            }

            if (!$result || count($result) === 0) {
                error_log("Diet Plan API - No diet plan found for type: {$normalizedDietType}");
                return Response::json(['error' => 'Diet not found. Please check if the diet plan exists in the database.'], 404);
            }
            
            $dietPlan = $result[0];
            $dietPlanId = $dietPlan->id;
            
            // Get features
            $featuresSql = "SELECT feature_text FROM diet_features WHERE diet_plan_id = ? ORDER BY sort_order";
            $stmt = $this->db->prepare($featuresSql);
            $stmt->execute([$dietPlanId]);
            $features = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $featuresList = $features && count($features) > 0 ? array_column($features, 'feature_text') : [];
            
            // Get allowed foods
            $allowedSql = "SELECT food_name FROM diet_foods WHERE diet_plan_id = ? AND food_type = 'allowed' ORDER BY sort_order";
            $stmt = $this->db->prepare($allowedSql);
            $stmt->execute([$dietPlanId]);
            $allowed = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $allowedFoodsList = $allowed && count($allowed) > 0 ? array_column($allowed, 'food_name') : [];
            
            // Get avoid foods
            $avoidSql = "SELECT food_name FROM diet_foods WHERE diet_plan_id = ? AND food_type = 'avoid' ORDER BY sort_order";
            $stmt = $this->db->prepare($avoidSql);
            $stmt->execute([$dietPlanId]);
            $avoid = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $avoidFoodsList = $avoid && count($avoid) > 0 ? array_column($avoid, 'food_name') : [];
            
            // Get weekly meal plan
            $mealSql = "SELECT day_of_week, breakfast, lunch, dinner FROM diet_meal_plans WHERE diet_plan_id = ? ORDER BY FIELD(day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday')";
            $stmt = $this->db->prepare($mealSql);
            $stmt->execute([$dietPlanId]);
            $meals = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $mealPlanList = $meals && count($meals) > 0 ? $meals : [];
            
            // Get recipes
            $recipesSql = "SELECT title, time_minutes, servings, image_name, ingredients FROM diet_recipes WHERE diet_plan_id = ? ORDER BY sort_order";
            $stmt = $this->db->prepare($recipesSql);
            $stmt->execute([$dietPlanId]);
            $recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $recipesList = $recipes && count($recipes) > 0 ? $recipes : [];
            
            // Get tips
            $tipsSql = "SELECT tip_text FROM diet_tips WHERE diet_plan_id = ? ORDER BY sort_order";
            $stmt = $this->db->prepare($tipsSql);
            $stmt->execute([$dietPlanId]);
            $tips = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $tipsList = $tips && count($tips) > 0 ? array_column($tips, 'tip_text') : [];
            
            // Debug logging
            error_log("Diet Plan API - Type: {$normalizedDietType}, ID: {$dietPlanId}, Features: " . count($featuresList) . ", Allowed Foods: " . count($allowedFoodsList) . ", Avoid Foods: " . count($avoidFoodsList) . ", Meals: " . count($mealPlanList) . ", Recipes: " . count($recipesList) . ", Tips: " . count($tipsList));
            
            // Build response array manually to ensure proper JSON encoding
            $dietPlanArray = [
                'id' => (int)$dietPlan->id,
                'diet_type' => $dietPlan->diet_type,
                'hero_title' => $dietPlan->hero_title ?? '',
                'hero_subtitle' => $dietPlan->hero_subtitle ?? '',
                'overview_title' => $dietPlan->overview_title ?? '',
                'overview_text' => $dietPlan->overview_text ?? '',
                'status' => $dietPlan->status ?? 'active',
                'created_at' => $dietPlan->created_at ?? null,
                'updated_at' => $dietPlan->updated_at ?? null,
                'features' => $featuresList,
                'allowed_foods' => $allowedFoodsList,
                'avoid_foods' => $avoidFoodsList,
                'meal_plan' => $mealPlanList,
                'recipes' => $recipesList,
                'tips' => $tipsList
            ];
            
            // Log final array structure for debugging
            error_log("Diet Plan API Response - Diet Type: {$dietPlanArray['diet_type']}, Features: " . count($dietPlanArray['features']) . ", Allowed Foods: " . count($dietPlanArray['allowed_foods']) . ", Avoid Foods: " . count($dietPlanArray['avoid_foods']) . ", Meals: " . count($dietPlanArray['meal_plan']) . ", Recipes: " . count($dietPlanArray['recipes']) . ", Tips: " . count($dietPlanArray['tips']));
            
            return Response::json($dietPlanArray);
        } catch (\Exception $e) {
            error_log("Diet plan error: " . $e->getMessage() . " | Trace: " . $e->getTraceAsString());
            return Response::json(['error' => 'Failed to fetch diet data: ' . $e->getMessage()], 500);
        }
    }
}
-- Simple version: Copy all data from Keto Diet to Vegan Diet
-- This assumes Keto Diet has id=1 and Vegan Diet has id=2

-- Step 1: Delete existing Vegan Diet data (if any)
DELETE FROM diet_tips WHERE diet_plan_id = 2;
DELETE FROM diet_recipes WHERE diet_plan_id = 2;
DELETE FROM diet_meal_plans WHERE diet_plan_id = 2;
DELETE FROM diet_foods WHERE diet_plan_id = 2;
DELETE FROM diet_features WHERE diet_plan_id = 2;

-- Step 2: Copy Features
INSERT INTO diet_features (diet_plan_id, feature_text, sort_order, created_at)
SELECT 2, feature_text, sort_order, NOW()
FROM diet_features
WHERE diet_plan_id = 1;

-- Step 3: Copy Foods
INSERT INTO diet_foods (diet_plan_id, food_name, food_type, sort_order, created_at)
SELECT 2, food_name, food_type, sort_order, NOW()
FROM diet_foods
WHERE diet_plan_id = 1;

-- Step 4: Copy Meal Plans
INSERT INTO diet_meal_plans (diet_plan_id, day_of_week, breakfast, lunch, dinner, created_at, updated_at)
SELECT 2, day_of_week, breakfast, lunch, dinner, NOW(), NOW()
FROM diet_meal_plans
WHERE diet_plan_id = 1;

-- Step 5: Copy Recipes
INSERT INTO diet_recipes (diet_plan_id, title, time_minutes, servings, image_name, ingredients, instructions, sort_order, created_at, updated_at)
SELECT 2, title, time_minutes, servings, image_name, ingredients, instructions, sort_order, NOW(), NOW()
FROM diet_recipes
WHERE diet_plan_id = 1;

-- Step 6: Copy Tips
INSERT INTO diet_tips (diet_plan_id, tip_text, sort_order, created_at)
SELECT 2, tip_text, sort_order, NOW()
FROM diet_tips
WHERE diet_plan_id = 1;

-- Step 7: Update Vegan Diet status to active
UPDATE diet_plans SET status = 'active' WHERE id = 2;

-- Verification: Check what was copied
SELECT 'Features copied:' AS info, COUNT(*) AS count FROM diet_features WHERE diet_plan_id = 2
UNION ALL
SELECT 'Foods copied:', COUNT(*) FROM diet_foods WHERE diet_plan_id = 2
UNION ALL
SELECT 'Meal plans copied:', COUNT(*) FROM diet_meal_plans WHERE diet_plan_id = 2
UNION ALL
SELECT 'Recipes copied:', COUNT(*) FROM diet_recipes WHERE diet_plan_id = 2
UNION ALL
SELECT 'Tips copied:', COUNT(*) FROM diet_tips WHERE diet_plan_id = 2;

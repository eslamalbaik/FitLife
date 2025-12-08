-- Copy all data from Keto Diet (id=1) to Vegan Diet (id=2)
-- Run this script in phpMyAdmin

-- First, get the IDs
SET @keto_id = (SELECT id FROM diet_plans WHERE diet_type = 'keto' LIMIT 1);
SET @vegan_id = (SELECT id FROM diet_plans WHERE diet_type = 'vegan' LIMIT 1);

-- Verify IDs exist
SELECT CONCAT('Keto Diet ID: ', @keto_id) AS info
UNION ALL
SELECT CONCAT('Vegan Diet ID: ', @vegan_id) AS info;

-- Delete existing data for Vegan Diet (if any) to avoid duplicates
DELETE FROM diet_tips WHERE diet_plan_id = @vegan_id;
DELETE FROM diet_recipes WHERE diet_plan_id = @vegan_id;
DELETE FROM diet_meal_plans WHERE diet_plan_id = @vegan_id;
DELETE FROM diet_foods WHERE diet_plan_id = @vegan_id;
DELETE FROM diet_features WHERE diet_plan_id = @vegan_id;

-- Copy diet_features
INSERT INTO diet_features (diet_plan_id, feature_text, sort_order, created_at)
SELECT @vegan_id, feature_text, sort_order, NOW()
FROM diet_features
WHERE diet_plan_id = @keto_id;

-- Copy diet_foods
INSERT INTO diet_foods (diet_plan_id, food_name, food_type, sort_order, created_at)
SELECT @vegan_id, food_name, food_type, sort_order, NOW()
FROM diet_foods
WHERE diet_plan_id = @keto_id;

-- Copy diet_meal_plans
INSERT INTO diet_meal_plans (diet_plan_id, day_of_week, breakfast, lunch, dinner, created_at, updated_at)
SELECT @vegan_id, day_of_week, breakfast, lunch, dinner, NOW(), NOW()
FROM diet_meal_plans
WHERE diet_plan_id = @keto_id;

-- Copy diet_recipes
INSERT INTO diet_recipes (diet_plan_id, title, time_minutes, servings, image_name, ingredients, instructions, sort_order, created_at, updated_at)
SELECT @vegan_id, title, time_minutes, servings, image_name, ingredients, instructions, sort_order, NOW(), NOW()
FROM diet_recipes
WHERE diet_plan_id = @keto_id;

-- Copy diet_tips
INSERT INTO diet_tips (diet_plan_id, tip_text, sort_order, created_at)
SELECT @vegan_id, tip_text, sort_order, NOW()
FROM diet_tips
WHERE diet_plan_id = @keto_id;

-- Update Vegan Diet status to active
UPDATE diet_plans SET status = 'active' WHERE id = @vegan_id;

-- Show summary of copied data
SELECT 
    'Features' AS table_name,
    COUNT(*) AS copied_count
FROM diet_features
WHERE diet_plan_id = @vegan_id
UNION ALL
SELECT 
    'Foods',
    COUNT(*)
FROM diet_foods
WHERE diet_plan_id = @vegan_id
UNION ALL
SELECT 
    'Meal Plans',
    COUNT(*)
FROM diet_meal_plans
WHERE diet_plan_id = @vegan_id
UNION ALL
SELECT 
    'Recipes',
    COUNT(*)
FROM diet_recipes
WHERE diet_plan_id = @vegan_id
UNION ALL
SELECT 
    'Tips',
    COUNT(*)
FROM diet_tips
WHERE diet_plan_id = @vegan_id;

-- Final verification
SELECT 
    'Vegan Diet Status' AS info,
    status AS value
FROM diet_plans
WHERE id = @vegan_id;

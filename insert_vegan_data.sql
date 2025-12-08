-- ============================================================
-- Insert Complete Vegan Diet Data (ID: 2)
-- ============================================================

-- Update main diet plan info
UPDATE diet_plans SET
    hero_title = 'Vegan Diet',
    hero_subtitle = 'Embrace plant-based nutrition for optimal health, environmental sustainability, and ethical living',
    overview_title = 'About the Vegan Diet',
    overview_text = 'A vegan diet excludes all animal products including meat, dairy, eggs, and honey. This plant-based approach focuses on fruits, vegetables, whole grains, legumes, nuts, and seeds. Research shows that a well-planned vegan diet can provide all necessary nutrients while offering numerous health benefits such as lower cholesterol, reduced risk of heart disease, better weight management, and improved digestion. It also has a significantly lower environmental impact compared to animal-based diets.',
    status = 'active',
    updated_at = NOW()
WHERE id = 2;

-- Delete existing features and add new ones
DELETE FROM diet_features WHERE diet_plan_id = 2;
INSERT INTO diet_features (diet_plan_id, feature_text, sort_order) VALUES
(2, 'Lower cholesterol levels and improved heart health', 0),
(2, 'Reduced risk of heart disease and certain cancers', 1),
(2, 'Environmental sustainability and reduced carbon footprint', 2),
(2, 'Better weight management and digestion', 3),
(2, 'Rich in fiber, vitamins, and antioxidants', 4);

-- Delete existing foods and add new ones
DELETE FROM diet_foods WHERE diet_plan_id = 2;
-- Allowed foods
INSERT INTO diet_foods (diet_plan_id, food_name, food_type, sort_order) VALUES
(2, 'Fruits (all varieties)', 'allowed', 0),
(2, 'Vegetables (all varieties)', 'allowed', 1),
(2, 'Whole grains (quinoa, brown rice, oats)', 'allowed', 2),
(2, 'Legumes (beans, lentils, chickpeas)', 'allowed', 3),
(2, 'Nuts and seeds (almonds, walnuts, chia, flax)', 'allowed', 4),
(2, 'Plant-based proteins (tofu, tempeh, seitan)', 'allowed', 5),
(2, 'Plant milks (almond, soy, oat milk)', 'allowed', 6),
(2, 'Healthy fats (avocado, olive oil, coconut)', 'allowed', 7);
-- Avoid foods
INSERT INTO diet_foods (diet_plan_id, food_name, food_type, sort_order) VALUES
(2, 'All meat (beef, pork, chicken, fish)', 'avoid', 0),
(2, 'Dairy products (milk, cheese, yogurt)', 'avoid', 1),
(2, 'Eggs', 'avoid', 2),
(2, 'Honey and other bee products', 'avoid', 3),
(2, 'Gelatin and animal-derived additives', 'avoid', 4);

-- Delete existing meal plans and add new ones
DELETE FROM diet_meal_plans WHERE diet_plan_id = 2;
INSERT INTO diet_meal_plans (diet_plan_id, day_of_week, breakfast, lunch, dinner) VALUES
(2, 'monday', 'Overnight oats with berries and almond milk', 'Quinoa salad with chickpeas, vegetables, and tahini dressing', 'Lentil curry with brown rice and steamed vegetables'),
(2, 'tuesday', 'Smoothie bowl with banana, spinach, and plant-based protein', 'Hummus wrap with vegetables and sprouts', 'Tofu stir-fry with mixed vegetables and brown rice'),
(2, 'wednesday', 'Avocado toast on whole grain bread with tomatoes', 'Black bean burger with sweet potato fries', 'Pasta with marinara sauce, vegetables, and nutritional yeast'),
(2, 'thursday', 'Chia pudding with fruits and nuts', 'Mediterranean bowl with chickpeas, olives, and vegetables', 'Vegan chili with beans, vegetables, and cornbread'),
(2, 'friday', 'Pancakes made with plant milk and topped with fruits', 'Sushi rolls with avocado, cucumber, and tofu', 'Stuffed bell peppers with quinoa and black beans'),
(2, 'saturday', 'Tofu scramble with vegetables and toast', 'Falafel wrap with tahini sauce and vegetables', 'Mushroom risotto with vegetables and herbs'),
(2, 'sunday', 'Acai bowl with granola and fruits', 'Buddha bowl with roasted vegetables and tahini', 'Vegan pizza with vegetables and vegan cheese');

-- Delete existing recipes and add new ones
DELETE FROM diet_recipes WHERE diet_plan_id = 2;
INSERT INTO diet_recipes (diet_plan_id, title, time_minutes, servings, image_name, ingredients, instructions, sort_order) VALUES
(2, 'Vegan Buddha Bowl', 20, 2, '', '1 cup quinoa\n1 can chickpeas\n2 cups mixed vegetables (broccoli, carrots, bell peppers)\n2 tbsp tahini\n1 lemon\nSalt, pepper, garlic powder', '1. Cook quinoa according to package directions\n2. Roast chickpeas and vegetables with olive oil and seasonings\n3. Mix tahini with lemon juice and water for dressing\n4. Arrange quinoa, vegetables, and chickpeas in a bowl\n5. Drizzle with tahini dressing', 0),
(2, 'Lentil Curry', 30, 4, '', '1 cup red lentils\n1 can coconut milk\n1 onion, diced\n2 cloves garlic\n1 tbsp curry powder\n1 tsp turmeric\n2 cups vegetable broth\nSalt and pepper', '1. Sauté onion and garlic until fragrant\n2. Add curry powder and turmeric, cook for 1 minute\n3. Add lentils and vegetable broth, bring to boil\n4. Simmer for 20 minutes until lentils are tender\n5. Stir in coconut milk and season to taste', 1),
(2, 'Tofu Scramble', 15, 2, '', '1 block firm tofu\n1/2 onion, diced\n1 bell pepper, diced\n1 tsp turmeric\n1/2 tsp garlic powder\nSalt, pepper\n2 tbsp nutritional yeast', '1. Press and crumble tofu\n2. Sauté onion and bell pepper until soft\n3. Add crumbled tofu and seasonings\n4. Cook until golden brown\n5. Stir in nutritional yeast before serving', 2);

-- Delete existing tips and add new ones
DELETE FROM diet_tips WHERE diet_plan_id = 2;
INSERT INTO diet_tips (diet_plan_id, tip_text, sort_order) VALUES
(2, 'Ensure adequate protein intake by including legumes, tofu, tempeh, and quinoa in your meals', 0),
(2, 'Take vitamin B12 supplement as it is not naturally found in plant foods', 1),
(2, 'Include iron-rich foods like spinach, lentils, and beans, and pair with vitamin C for better absorption', 2),
(2, 'Plan meals to ensure you get all essential amino acids throughout the day', 3),
(2, 'Read labels carefully as many processed foods contain hidden animal products', 4),
(2, 'Experiment with different plant-based proteins to keep meals interesting and varied', 5);

-- Verification
SELECT 
    'Vegan Diet' as diet_name,
    (SELECT COUNT(*) FROM diet_features WHERE diet_plan_id = 2) as features_count,
    (SELECT COUNT(*) FROM diet_foods WHERE diet_plan_id = 2) as foods_count,
    (SELECT COUNT(*) FROM diet_meal_plans WHERE diet_plan_id = 2) as meals_count,
    (SELECT COUNT(*) FROM diet_recipes WHERE diet_plan_id = 2) as recipes_count,
    (SELECT COUNT(*) FROM diet_tips WHERE diet_plan_id = 2) as tips_count;

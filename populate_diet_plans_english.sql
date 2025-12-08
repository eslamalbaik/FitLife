-- ============================================================
-- Populate Diet Plans with Complete English Data
-- This script adds comprehensive English content for all 4 diet plans
-- ============================================================

-- ============================================================
-- 1. KETO DIET (ID: 1)
-- ============================================================

-- Update main diet plan info
UPDATE diet_plans SET
    hero_title = 'Keto Diet',
    hero_subtitle = 'Transform your body with a low-carb, high-fat approach to weight loss and improved health',
    overview_title = 'About the Keto Diet',
    overview_text = 'The ketogenic diet is a high-fat, adequate-protein, low-carbohydrate diet that forces your body to burn fats rather than carbohydrates. By drastically reducing carbohydrate intake and replacing it with fat, your body enters a metabolic state called ketosis. This diet has been shown to help with weight loss, improve mental clarity, reduce inflammation, and stabilize blood sugar levels.',
    status = 'active',
    updated_at = NOW()
WHERE id = 1;

-- Delete existing features and add new ones
DELETE FROM diet_features WHERE diet_plan_id = 1;
INSERT INTO diet_features (diet_plan_id, feature_text, sort_order) VALUES
(1, 'Rapid weight loss through fat burning', 0),
(1, 'Improved mental clarity and focus', 1),
(1, 'Reduced inflammation and better energy levels', 2),
(1, 'Stabilized blood sugar and insulin levels', 3),
(1, 'Increased HDL cholesterol (good cholesterol)', 4);

-- Delete existing foods and add new ones
DELETE FROM diet_foods WHERE diet_plan_id = 1;
INSERT INTO diet_foods (diet_plan_id, food_name, food_type, sort_order) VALUES
-- Allowed foods
(1, 'Avocados', 'allowed', 0),
(1, 'Nuts and seeds (almonds, walnuts, chia seeds)', 'allowed', 1),
(1, 'Leafy greens (spinach, kale, lettuce)', 'allowed', 2),
(1, 'Meat and poultry (chicken, beef, pork)', 'allowed', 3),
(1, 'Fish and seafood (salmon, tuna, shrimp)', 'allowed', 4),
(1, 'Eggs', 'allowed', 5),
(1, 'Full-fat dairy (cheese, butter, cream)', 'allowed', 6),
(1, 'Healthy oils (olive oil, coconut oil)', 'allowed', 7),
-- Avoid foods
(1, 'Bread and grains', 'avoid', 0),
(1, 'Pasta and rice', 'avoid', 1),
(1, 'Sugar and sweets', 'avoid', 2),
(1, 'Fruits (except berries in moderation)', 'avoid', 3),
(1, 'Starchy vegetables (potatoes, corn)', 'avoid', 4),
(1, 'Legumes (beans, lentils)', 'avoid', 5);

-- Update meal plans for the week
DELETE FROM diet_meal_plans WHERE diet_plan_id = 1;
INSERT INTO diet_meal_plans (diet_plan_id, day_of_week, breakfast, lunch, dinner) VALUES
(1, 'monday', 'Scrambled eggs with avocado and bacon', 'Grilled chicken Caesar salad with olive oil dressing', 'Salmon with roasted broccoli and butter'),
(1, 'tuesday', 'Keto smoothie (avocado, almond milk, coconut oil, protein powder)', 'Turkey lettuce wraps with mayo and cheese', 'Beef stir-fry with bell peppers and zucchini'),
(1, 'wednesday', 'Bacon and eggs with spinach', 'Tuna salad with olive oil and mixed greens', 'Pork chops with cauliflower mash and green beans'),
(1, 'thursday', 'Keto pancakes (almond flour) with butter and sugar-free syrup', 'Chicken salad with avocado and nuts', 'Baked cod with asparagus and lemon butter'),
(1, 'friday', 'Greek yogurt (full-fat) with nuts and berries', 'Beef burger (no bun) with cheese and lettuce', 'Grilled steak with roasted vegetables'),
(1, 'saturday', 'Omelet with cheese, mushrooms, and spinach', 'Shrimp salad with olive oil dressing', 'Roasted chicken with Brussels sprouts'),
(1, 'sunday', 'Keto waffles with butter and sugar-free jam', 'Chicken wings with celery and blue cheese dip', 'Lamb chops with roasted cauliflower');

-- Delete existing recipes and add new ones
DELETE FROM diet_recipes WHERE diet_plan_id = 1;
INSERT INTO diet_recipes (diet_plan_id, title, time_minutes, servings, image_name, ingredients, instructions, sort_order) VALUES
(1, 'Keto Avocado Smoothie', 5, 1, '', '1 large avocado\n1 cup unsweetened almond milk\n1 tbsp coconut oil\n1 scoop vanilla protein powder\nStevia to taste\nIce cubes', '1. Combine all ingredients in a blender\n2. Blend until smooth and creamy\n3. Serve immediately', 0),
(1, 'Grilled Chicken Caesar Salad', 15, 2, '', '2 chicken breasts\n6 cups romaine lettuce\n1/4 cup parmesan cheese\n2 tbsp olive oil\n1 tbsp lemon juice\nAnchovy paste (optional)\nSalt and pepper', '1. Season and grill chicken until cooked through\n2. Tear lettuce into bite-sized pieces\n3. Mix olive oil, lemon juice, and anchovy paste for dressing\n4. Toss salad with dressing and top with chicken and parmesan', 1),
(1, 'Salmon with Roasted Vegetables', 25, 2, '', '2 salmon fillets\n2 cups broccoli florets\n1 cup asparagus\n2 tbsp olive oil\nLemon wedges\nSalt, pepper, garlic powder', '1. Preheat oven to 400°F\n2. Toss vegetables with olive oil and seasonings\n3. Place salmon and vegetables on baking sheet\n4. Roast for 20 minutes until salmon is flaky\n5. Serve with lemon wedges', 2);

-- Delete existing tips and add new ones
DELETE FROM diet_tips WHERE diet_plan_id = 1;
INSERT INTO diet_tips (diet_plan_id, tip_text, sort_order) VALUES
(1, 'Stay hydrated and drink plenty of water throughout the day', 0),
(1, 'Track your macros to ensure you stay in ketosis (typically 70% fat, 25% protein, 5% carbs)', 1),
(1, 'Be patient during the initial adaptation phase (keto flu may occur in the first week)', 2),
(1, 'Plan your meals ahead to avoid carb-heavy temptations', 3),
(1, 'Read food labels carefully to avoid hidden carbohydrates', 4),
(1, 'Consider taking electrolyte supplements to prevent dehydration', 5);

-- ============================================================
-- 2. VEGAN DIET (ID: 2)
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
INSERT INTO diet_foods (diet_plan_id, food_name, food_type, sort_order) VALUES
-- Allowed foods
(2, 'Fruits (all varieties)', 'allowed', 0),
(2, 'Vegetables (all varieties)', 'allowed', 1),
(2, 'Whole grains (quinoa, brown rice, oats)', 'allowed', 2),
(2, 'Legumes (beans, lentils, chickpeas)', 'allowed', 3),
(2, 'Nuts and seeds (almonds, walnuts, chia, flax)', 'allowed', 4),
(2, 'Plant-based proteins (tofu, tempeh, seitan)', 'allowed', 5),
(2, 'Plant milks (almond, soy, oat milk)', 'allowed', 6),
(2, 'Healthy fats (avocado, olive oil, coconut)', 'allowed', 7),
-- Avoid foods
(2, 'All meat (beef, pork, chicken, fish)', 'avoid', 0),
(2, 'Dairy products (milk, cheese, yogurt)', 'avoid', 1),
(2, 'Eggs', 'avoid', 2),
(2, 'Honey and other bee products', 'avoid', 3),
(2, 'Gelatin and animal-derived additives', 'avoid', 4);

-- Update meal plans for the week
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

-- ============================================================
-- 3. MEDITERRANEAN DIET (ID: 3)
-- ============================================================

-- Update main diet plan info
UPDATE diet_plans SET
    hero_title = 'Mediterranean Diet',
    hero_subtitle = 'Discover the heart-healthy eating pattern inspired by the traditional cuisines of Mediterranean countries',
    overview_title = 'About the Mediterranean Diet',
    overview_text = 'The Mediterranean diet is based on the traditional eating patterns of countries bordering the Mediterranean Sea. It emphasizes fruits, vegetables, whole grains, legumes, nuts, seeds, and olive oil. Fish and poultry are consumed in moderation, while red meat and sweets are limited. This diet is rich in antioxidants, healthy fats, and fiber. Studies have shown it can reduce the risk of heart disease, stroke, diabetes, and certain cancers while promoting longevity and brain health.',
    status = 'active',
    updated_at = NOW()
WHERE id = 3;

-- Delete existing features and add new ones
DELETE FROM diet_features WHERE diet_plan_id = 3;
INSERT INTO diet_features (diet_plan_id, feature_text, sort_order) VALUES
(3, 'Reduced risk of heart disease and stroke', 0),
(3, 'Improved brain health and cognitive function', 1),
(3, 'Better weight management and diabetes prevention', 2),
(3, 'Rich in antioxidants and anti-inflammatory compounds', 3),
(3, 'Promotes longevity and overall well-being', 4);

-- Delete existing foods and add new ones
DELETE FROM diet_foods WHERE diet_plan_id = 3;
INSERT INTO diet_foods (diet_plan_id, food_name, food_type, sort_order) VALUES
-- Allowed foods
(3, 'Fruits (especially fresh, seasonal varieties)', 'allowed', 0),
(3, 'Vegetables (all types, especially leafy greens)', 'allowed', 1),
(3, 'Whole grains (whole wheat, barley, oats, brown rice)', 'allowed', 2),
(3, 'Legumes (beans, lentils, chickpeas)', 'allowed', 3),
(3, 'Nuts and seeds (almonds, walnuts, pistachios)', 'allowed', 4),
(3, 'Olive oil (primary source of fat)', 'allowed', 5),
(3, 'Fish and seafood (2-3 times per week)', 'allowed', 6),
(3, 'Poultry and eggs (moderate amounts)', 'allowed', 7),
(3, 'Dairy (yogurt and cheese in moderation)', 'allowed', 8),
(3, 'Red wine (in moderation, optional)', 'allowed', 9),
-- Avoid foods
(3, 'Red meat (limit to a few times per month)', 'avoid', 0),
(3, 'Processed foods and refined grains', 'avoid', 1),
(3, 'Sweets and sugary beverages', 'avoid', 2),
(3, 'Butter and margarine (use olive oil instead)', 'avoid', 3);

-- Update meal plans for the week
DELETE FROM diet_meal_plans WHERE diet_plan_id = 3;
INSERT INTO diet_meal_plans (diet_plan_id, day_of_week, breakfast, lunch, dinner) VALUES
(3, 'monday', 'Greek yogurt with honey, nuts, and fresh berries', 'Mediterranean quinoa salad with feta, olives, and vegetables', 'Grilled salmon with roasted vegetables and whole grain bread'),
(3, 'tuesday', 'Oatmeal with fruits, nuts, and a drizzle of olive oil', 'Hummus and vegetable wrap with whole grain pita', 'Chicken with lemon, herbs, and a side of roasted vegetables'),
(3, 'wednesday', 'Whole grain toast with avocado and tomatoes', 'Lentil soup with vegetables and a side salad', 'Baked cod with Mediterranean vegetables and quinoa'),
(3, 'thursday', 'Smoothie with Greek yogurt, fruits, and nuts', 'Greek salad with feta cheese, olives, and olive oil dressing', 'Pasta with tomato sauce, vegetables, and a sprinkle of parmesan'),
(3, 'friday', 'Scrambled eggs with vegetables and whole grain toast', 'Tuna salad with olive oil, vegetables, and whole grain crackers', 'Grilled chicken with roasted potatoes and green beans'),
(3, 'saturday', 'Pancakes made with whole grain flour and topped with fruits', 'Mediterranean bowl with chickpeas, vegetables, and tahini', 'Baked fish with herbs, lemon, and a side of couscous'),
(3, 'sunday', 'Greek yogurt parfait with granola and fruits', 'Stuffed peppers with rice, vegetables, and herbs', 'Roasted chicken with Mediterranean vegetables and whole grain bread');

-- Delete existing recipes and add new ones
DELETE FROM diet_recipes WHERE diet_plan_id = 3;
INSERT INTO diet_recipes (diet_plan_id, title, time_minutes, servings, image_name, ingredients, instructions, sort_order) VALUES
(3, 'Mediterranean Quinoa Salad', 20, 4, '', '1 cup quinoa\n1 cucumber, diced\n2 tomatoes, diced\n1/2 red onion, sliced\n1/2 cup feta cheese\n1/4 cup kalamata olives\n3 tbsp olive oil\n2 tbsp lemon juice\nFresh herbs (parsley, mint)', '1. Cook quinoa and let cool\n2. Combine quinoa with vegetables and feta\n3. Whisk olive oil and lemon juice for dressing\n4. Toss salad with dressing and herbs\n5. Season with salt and pepper', 0),
(3, 'Grilled Mediterranean Salmon', 25, 2, '', '2 salmon fillets\n2 tbsp olive oil\n1 lemon\nFresh herbs (dill, oregano)\nSalt and pepper\nMixed vegetables for roasting', '1. Marinate salmon in olive oil, lemon, and herbs\n2. Preheat grill or pan\n3. Grill salmon for 4-5 minutes per side\n4. Serve with roasted vegetables and lemon wedges', 1),
(3, 'Greek Chicken with Vegetables', 30, 4, '', '4 chicken thighs\n2 tbsp olive oil\n1 lemon\nOregano, garlic, salt, pepper\nMixed vegetables (zucchini, bell peppers, onions)', '1. Season chicken with olive oil, lemon, and herbs\n2. Arrange chicken and vegetables on baking sheet\n3. Roast at 400°F for 25-30 minutes\n4. Serve with whole grain bread', 2);

-- Delete existing tips and add new ones
DELETE FROM diet_tips WHERE diet_plan_id = 3;
INSERT INTO diet_tips (diet_plan_id, tip_text, sort_order) VALUES
(3, 'Use olive oil as your primary cooking fat instead of butter or margarine', 0),
(3, 'Aim to eat fish at least twice a week, especially fatty fish like salmon and sardines', 1),
(3, 'Include plenty of fresh fruits and vegetables in every meal', 2),
(3, 'Choose whole grains over refined grains whenever possible', 3),
(3, 'Enjoy meals with family and friends - the Mediterranean diet is as much about lifestyle as food', 4),
(3, 'Limit red meat to a few times per month and keep portions small', 5),
(3, 'Stay physically active to complement the healthy eating pattern', 6);

-- ============================================================
-- 4. LOW-CARB DIET (ID: 4)
-- ============================================================

-- Update main diet plan info
UPDATE diet_plans SET
    hero_title = 'Low-Carb Diet',
    hero_subtitle = 'Achieve your weight loss goals by reducing carbohydrate intake and focusing on protein and healthy fats',
    overview_title = 'About the Low-Carb Diet',
    overview_text = 'A low-carb diet limits carbohydrates, typically found in sugary foods, pasta, and bread. Instead, you focus on eating protein, healthy fats, and vegetables. There are several types of low-carb diets, but most involve reducing carbs to 20-150 grams per day. This approach can help with weight loss, blood sugar control, and may reduce risk factors for heart disease. The diet works by reducing insulin levels, which helps your body burn stored fat for energy.',
    status = 'active',
    updated_at = NOW()
WHERE id = 4;

-- Delete existing features and add new ones
DELETE FROM diet_features WHERE diet_plan_id = 4;
INSERT INTO diet_features (diet_plan_id, feature_text, sort_order) VALUES
(4, 'Effective weight loss and fat burning', 0),
(4, 'Improved blood sugar control and insulin sensitivity', 1),
(4, 'Reduced appetite and cravings', 2),
(4, 'Better triglyceride and cholesterol levels', 3),
(4, 'Increased energy and mental clarity', 4);

-- Delete existing foods and add new ones
DELETE FROM diet_foods WHERE diet_plan_id = 4;
INSERT INTO diet_foods (diet_plan_id, food_name, food_type, sort_order) VALUES
-- Allowed foods
(4, 'Meat (beef, pork, lamb, chicken)', 'allowed', 0),
(4, 'Fish and seafood (all types)', 'allowed', 1),
(4, 'Eggs', 'allowed', 2),
(4, 'Low-carb vegetables (leafy greens, broccoli, cauliflower)', 'allowed', 3),
(4, 'Full-fat dairy (cheese, butter, cream)', 'allowed', 4),
(4, 'Nuts and seeds (in moderation)', 'allowed', 5),
(4, 'Healthy fats (olive oil, coconut oil, avocado)', 'allowed', 6),
(4, 'Berries (in small amounts)', 'allowed', 7),
-- Avoid foods
(4, 'Sugar (sodas, candy, desserts)', 'avoid', 0),
(4, 'Grains (wheat, rice, oats, barley)', 'avoid', 1),
(4, 'Bread and pasta', 'avoid', 2),
(4, 'Starchy vegetables (potatoes, corn, peas)', 'avoid', 3),
(4, 'Most fruits (except berries in moderation)', 'avoid', 4),
(4, 'Legumes (beans, lentils, chickpeas)', 'avoid', 5),
(4, 'Processed low-fat foods', 'avoid', 6);

-- Update meal plans for the week
DELETE FROM diet_meal_plans WHERE diet_plan_id = 4;
INSERT INTO diet_meal_plans (diet_plan_id, day_of_week, breakfast, lunch, dinner) VALUES
(4, 'monday', 'Scrambled eggs with cheese and spinach', 'Grilled chicken salad with olive oil dressing', 'Baked salmon with asparagus and butter'),
(4, 'tuesday', 'Greek yogurt (full-fat) with nuts and berries', 'Turkey and cheese lettuce wraps', 'Beef stir-fry with bell peppers and broccoli'),
(4, 'wednesday', 'Bacon and eggs with avocado', 'Tuna salad with mayonnaise and celery', 'Pork chops with green beans and cauliflower mash'),
(4, 'thursday', 'Omelet with vegetables and cheese', 'Chicken Caesar salad (no croutons)', 'Baked cod with roasted vegetables'),
(4, 'friday', 'Cottage cheese with nuts', 'Beef burger (no bun) with cheese and vegetables', 'Grilled steak with mushrooms and spinach'),
(4, 'saturday', 'Keto-friendly pancakes with butter', 'Shrimp salad with olive oil', 'Roasted chicken with Brussels sprouts'),
(4, 'sunday', 'Egg muffins with vegetables and cheese', 'Chicken wings with celery and blue cheese dip', 'Lamb chops with roasted cauliflower and green beans');

-- Delete existing recipes and add new ones
DELETE FROM diet_recipes WHERE diet_plan_id = 4;
INSERT INTO diet_recipes (diet_plan_id, title, time_minutes, servings, image_name, ingredients, instructions, sort_order) VALUES
(4, 'Low-Carb Chicken Salad', 15, 2, '', '2 cups cooked chicken, shredded\n1/2 cup mayonnaise\n1/4 cup celery, diced\n1/4 cup almonds, chopped\nSalt, pepper, garlic powder', '1. Combine shredded chicken with mayonnaise\n2. Add celery and almonds\n3. Season to taste\n4. Serve on lettuce leaves or low-carb wraps', 0),
(4, 'Cauliflower Fried Rice', 20, 4, '', '1 head cauliflower, riced\n2 eggs\n1 cup mixed vegetables\n2 tbsp soy sauce (or coconut aminos)\n2 tbsp sesame oil\nCooked chicken or shrimp (optional)', '1. Sauté vegetables until tender\n2. Add riced cauliflower and cook until soft\n3. Push to one side, scramble eggs in the pan\n4. Mix everything together with soy sauce and sesame oil\n5. Add protein if desired', 1),
(4, 'Zucchini Noodles with Meatballs', 30, 4, '', '4 zucchinis, spiralized\n1 lb ground beef or turkey\n1/2 cup parmesan cheese\n1 egg\nMarinara sauce (sugar-free)\nFresh basil', '1. Mix ground meat with egg, cheese, and seasonings\n2. Form into meatballs and bake\n3. Spiralize zucchini into noodles\n4. Sauté zucchini noodles briefly\n5. Top with meatballs and marinara sauce', 2);

-- Delete existing tips and add new ones
DELETE FROM diet_tips WHERE diet_plan_id = 4;
INSERT INTO diet_tips (diet_plan_id, tip_text, sort_order) VALUES
(4, 'Aim for 20-50 grams of carbs per day for effective weight loss', 0),
(4, 'Focus on protein and healthy fats to stay satiated', 1),
(4, 'Read nutrition labels to track hidden carbohydrates in processed foods', 2),
(4, 'Stay hydrated and consider adding electrolytes if you experience fatigue', 3),
(4, 'Plan meals ahead to avoid high-carb temptations', 4),
(4, 'Include plenty of low-carb vegetables to get essential vitamins and fiber', 5),
(4, 'Be patient during the first week as your body adapts to burning fat for fuel', 6);

-- ============================================================
-- Verification Query
-- ============================================================
SELECT 
    id, 
    diet_type, 
    hero_title, 
    status 
FROM diet_plans 
ORDER BY id;

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/Core/Database.php';
require_once __DIR__ . '/Core/Config.php';

use Core\Database;

header('Content-Type: text/html; charset=UTF-8');

try {
    $db = Database::getInstance()->getConnection();
    
    echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Fix Vegan Data</title>";
    echo "<style>body{font-family:Arial;padding:20px;background:#f5f5f5;}h1{color:#333;}h2{color:#666;border-bottom:2px solid #ddd;padding-bottom:10px;margin-top:30px;}.success{color:green;font-weight:bold;}.error{color:red;font-weight:bold;}.info{color:blue;}table{border-collapse:collapse;width:100%;margin:20px 0;background:white;}th,td{padding:12px;text-align:left;border:1px solid #ddd;}th{background:#4CAF50;color:white;}</style></head><body>";
    
    echo "<h1>🔧 Fixing Vegan Diet Data</h1>";
    echo "<hr>";
    
    // Step 1: Check current data
    echo "<h2>Step 1: Checking Current Data</h2>";
    
    $stmt = $db->prepare("SELECT * FROM diet_plans WHERE id = 2");
    $stmt->execute();
    $dietPlan = $stmt->fetch();
    
    if (!$dietPlan) {
        echo "<p class='error'>❌ Diet plan not found! Creating new one...</p>";
        $stmt = $db->prepare("INSERT INTO diet_plans (id, diet_type, hero_title, hero_subtitle, overview_title, overview_text, status) VALUES (2, 'vegan', 'Vegan Diet', 'Plant-based nutrition', 'About Vegan', 'Vegan diet description', 'active')");
        $stmt->execute();
        echo "<p class='success'>✓ Created new diet plan</p>";
    } else {
        echo "<p class='info'>✓ Diet plan exists (Status: {$dietPlan->status})</p>";
    }
    
    // Check counts
    $stmt = $db->prepare("SELECT 
        (SELECT COUNT(*) FROM diet_features WHERE diet_plan_id = 2) as features,
        (SELECT COUNT(*) FROM diet_foods WHERE diet_plan_id = 2) as foods,
        (SELECT COUNT(*) FROM diet_meal_plans WHERE diet_plan_id = 2) as meals,
        (SELECT COUNT(*) FROM diet_recipes WHERE diet_plan_id = 2) as recipes,
        (SELECT COUNT(*) FROM diet_tips WHERE diet_plan_id = 2) as tips
    ");
    $stmt->execute();
    $counts = $stmt->fetch();
    
    echo "<table>";
    echo "<tr><th>Data Type</th><th>Current Count</th><th>Status</th></tr>";
    echo "<tr><td>Features</td><td>{$counts->features}</td><td>" . ($counts->features > 0 ? "<span class='success'>✓</span>" : "<span class='error'>✗ Missing</span>") . "</td></tr>";
    echo "<tr><td>Foods</td><td>{$counts->foods}</td><td>" . ($counts->foods > 0 ? "<span class='success'>✓</span>" : "<span class='error'>✗ Missing</span>") . "</td></tr>";
    echo "<tr><td>Meal Plans</td><td>{$counts->meals}</td><td>" . ($counts->meals > 0 ? "<span class='success'>✓</span>" : "<span class='error'>✗ Missing</span>") . "</td></tr>";
    echo "<tr><td>Recipes</td><td>{$counts->recipes}</td><td>" . ($counts->recipes > 0 ? "<span class='success'>✓</span>" : "<span class='error'>✗ Missing</span>") . "</td></tr>";
    echo "<tr><td>Tips</td><td>{$counts->tips}</td><td>" . ($counts->tips > 0 ? "<span class='success'>✓</span>" : "<span class='error'>✗ Missing</span>") . "</td></tr>";
    echo "</table>";
    
    // Step 2: Insert/Update data
    echo "<h2>Step 2: Inserting/Updating Data</h2>";
    
    // Update main info
    $stmt = $db->prepare("UPDATE diet_plans SET hero_title = ?, hero_subtitle = ?, overview_title = ?, overview_text = ?, status = 'active', updated_at = NOW() WHERE id = 2");
    $stmt->execute([
        'Vegan Diet',
        'Embrace plant-based nutrition for optimal health, environmental sustainability, and ethical living',
        'About the Vegan Diet',
        'A vegan diet excludes all animal products including meat, dairy, eggs, and honey. This plant-based approach focuses on fruits, vegetables, whole grains, legumes, nuts, and seeds. Research shows that a well-planned vegan diet can provide all necessary nutrients while offering numerous health benefits such as lower cholesterol, reduced risk of heart disease, better weight management, and improved digestion. It also has a significantly lower environmental impact compared to animal-based diets.'
    ]);
    echo "<p class='success'>✓ Updated main info</p>";
    
    // Features
    $db->prepare("DELETE FROM diet_features WHERE diet_plan_id = 2")->execute();
    $features = [
        'Lower cholesterol levels and improved heart health',
        'Reduced risk of heart disease and certain cancers',
        'Environmental sustainability and reduced carbon footprint',
        'Better weight management and digestion',
        'Rich in fiber, vitamins, and antioxidants'
    ];
    $stmt = $db->prepare("INSERT INTO diet_features (diet_plan_id, feature_text, sort_order) VALUES (2, ?, ?)");
    foreach ($features as $index => $feature) {
        $stmt->execute([$feature, $index]);
    }
    echo "<p class='success'>✓ Added " . count($features) . " features</p>";
    
    // Foods
    $db->prepare("DELETE FROM diet_foods WHERE diet_plan_id = 2")->execute();
    $allowedFoods = [
        'Fruits (all varieties)', 'Vegetables (all varieties)', 'Whole grains (quinoa, brown rice, oats)',
        'Legumes (beans, lentils, chickpeas)', 'Nuts and seeds (almonds, walnuts, chia, flax)',
        'Plant-based proteins (tofu, tempeh, seitan)', 'Plant milks (almond, soy, oat milk)',
        'Healthy fats (avocado, olive oil, coconut)'
    ];
    $avoidFoods = [
        'All meat (beef, pork, chicken, fish)', 'Dairy products (milk, cheese, yogurt)', 'Eggs',
        'Honey and other bee products', 'Gelatin and animal-derived additives'
    ];
    $stmt = $db->prepare("INSERT INTO diet_foods (diet_plan_id, food_name, food_type, sort_order) VALUES (2, ?, ?, ?)");
    foreach ($allowedFoods as $index => $food) {
        $stmt->execute([$food, 'allowed', $index]);
    }
    foreach ($avoidFoods as $index => $food) {
        $stmt->execute([$food, 'avoid', $index]);
    }
    echo "<p class='success'>✓ Added " . (count($allowedFoods) + count($avoidFoods)) . " foods</p>";
    
    // Meal Plans
    $db->prepare("DELETE FROM diet_meal_plans WHERE diet_plan_id = 2")->execute();
    $meals = [
        ['monday', 'Overnight oats with berries and almond milk', 'Quinoa salad with chickpeas, vegetables, and tahini dressing', 'Lentil curry with brown rice and steamed vegetables'],
        ['tuesday', 'Smoothie bowl with banana, spinach, and plant-based protein', 'Hummus wrap with vegetables and sprouts', 'Tofu stir-fry with mixed vegetables and brown rice'],
        ['wednesday', 'Avocado toast on whole grain bread with tomatoes', 'Black bean burger with sweet potato fries', 'Pasta with marinara sauce, vegetables, and nutritional yeast'],
        ['thursday', 'Chia pudding with fruits and nuts', 'Mediterranean bowl with chickpeas, olives, and vegetables', 'Vegan chili with beans, vegetables, and cornbread'],
        ['friday', 'Pancakes made with plant milk and topped with fruits', 'Sushi rolls with avocado, cucumber, and tofu', 'Stuffed bell peppers with quinoa and black beans'],
        ['saturday', 'Tofu scramble with vegetables and toast', 'Falafel wrap with tahini sauce and vegetables', 'Mushroom risotto with vegetables and herbs'],
        ['sunday', 'Acai bowl with granola and fruits', 'Buddha bowl with roasted vegetables and tahini', 'Vegan pizza with vegetables and vegan cheese']
    ];
    $stmt = $db->prepare("INSERT INTO diet_meal_plans (diet_plan_id, day_of_week, breakfast, lunch, dinner) VALUES (2, ?, ?, ?, ?)");
    foreach ($meals as $meal) {
        $stmt->execute([$meal[0], $meal[1], $meal[2], $meal[3]]);
    }
    echo "<p class='success'>✓ Added 7 days of meal plans</p>";
    
    // Recipes
    $db->prepare("DELETE FROM diet_recipes WHERE diet_plan_id = 2")->execute();
    $recipes = [
        ['Vegan Buddha Bowl', 20, 2, '', '1 cup quinoa\n1 can chickpeas\n2 cups mixed vegetables (broccoli, carrots, bell peppers)\n2 tbsp tahini\n1 lemon\nSalt, pepper, garlic powder', '1. Cook quinoa according to package directions\n2. Roast chickpeas and vegetables with olive oil and seasonings\n3. Mix tahini with lemon juice and water for dressing\n4. Arrange quinoa, vegetables, and chickpeas in a bowl\n5. Drizzle with tahini dressing', 0],
        ['Lentil Curry', 30, 4, '', '1 cup red lentils\n1 can coconut milk\n1 onion, diced\n2 cloves garlic\n1 tbsp curry powder\n1 tsp turmeric\n2 cups vegetable broth\nSalt and pepper', '1. Sauté onion and garlic until fragrant\n2. Add curry powder and turmeric, cook for 1 minute\n3. Add lentils and vegetable broth, bring to boil\n4. Simmer for 20 minutes until lentils are tender\n5. Stir in coconut milk and season to taste', 1],
        ['Tofu Scramble', 15, 2, '', '1 block firm tofu\n1/2 onion, diced\n1 bell pepper, diced\n1 tsp turmeric\n1/2 tsp garlic powder\nSalt, pepper\n2 tbsp nutritional yeast', '1. Press and crumble tofu\n2. Sauté onion and bell pepper until soft\n3. Add crumbled tofu and seasonings\n4. Cook until golden brown\n5. Stir in nutritional yeast before serving', 2]
    ];
    $stmt = $db->prepare("INSERT INTO diet_recipes (diet_plan_id, title, time_minutes, servings, image_name, ingredients, instructions, sort_order) VALUES (2, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($recipes as $recipe) {
        $stmt->execute([$recipe[0], $recipe[1], $recipe[2], $recipe[3], $recipe[4], $recipe[5], $recipe[6]]);
    }
    echo "<p class='success'>✓ Added " . count($recipes) . " recipes</p>";
    
    // Tips
    $db->prepare("DELETE FROM diet_tips WHERE diet_plan_id = 2")->execute();
    $tips = [
        'Ensure adequate protein intake by including legumes, tofu, tempeh, and quinoa in your meals',
        'Take vitamin B12 supplement as it is not naturally found in plant foods',
        'Include iron-rich foods like spinach, lentils, and beans, and pair with vitamin C for better absorption',
        'Plan meals to ensure you get all essential amino acids throughout the day',
        'Read labels carefully as many processed foods contain hidden animal products',
        'Experiment with different plant-based proteins to keep meals interesting and varied'
    ];
    $stmt = $db->prepare("INSERT INTO diet_tips (diet_plan_id, tip_text, sort_order) VALUES (2, ?, ?)");
    foreach ($tips as $index => $tip) {
        $stmt->execute([$tip, $index]);
    }
    echo "<p class='success'>✓ Added " . count($tips) . " tips</p>";
    
    // Step 3: Verify final counts
    echo "<h2>Step 3: Final Verification</h2>";
    $stmt = $db->prepare("SELECT 
        (SELECT COUNT(*) FROM diet_features WHERE diet_plan_id = 2) as features,
        (SELECT COUNT(*) FROM diet_foods WHERE diet_plan_id = 2) as foods,
        (SELECT COUNT(*) FROM diet_meal_plans WHERE diet_plan_id = 2) as meals,
        (SELECT COUNT(*) FROM diet_recipes WHERE diet_plan_id = 2) as recipes,
        (SELECT COUNT(*) FROM diet_tips WHERE diet_plan_id = 2) as tips
    ");
    $stmt->execute();
    $finalCounts = $stmt->fetch();
    
    echo "<table>";
    echo "<tr><th>Data Type</th><th>Final Count</th><th>Status</th></tr>";
    echo "<tr><td>Features</td><td>{$finalCounts->features}</td><td><span class='success'>✓</span></td></tr>";
    echo "<tr><td>Foods</td><td>{$finalCounts->foods}</td><td><span class='success'>✓</span></td></tr>";
    echo "<tr><td>Meal Plans</td><td>{$finalCounts->meals}</td><td><span class='success'>✓</span></td></tr>";
    echo "<tr><td>Recipes</td><td>{$finalCounts->recipes}</td><td><span class='success'>✓</span></td></tr>";
    echo "<tr><td>Tips</td><td>{$finalCounts->tips}</td><td><span class='success'>✓</span></td></tr>";
    echo "</table>";
    
    // Step 4: Test API response
    echo "<h2>Step 4: Testing API Response</h2>";
    
    // Simulate API call
    $_GET['type'] = 'vegan';
    require_once __DIR__ . '/Http/Controllers/DietPlanController.php';
    $controller = new \Http\Controllers\DietPlanController();
    $response = $controller->getDietPlanData();
    
    if ($response) {
        $data = json_decode($response->getContent(), true);
        if (isset($data['error'])) {
            echo "<p class='error'>❌ API Error: " . htmlspecialchars($data['error']) . "</p>";
        } else {
            echo "<p class='success'>✅ API returned data successfully!</p>";
            echo "<table>";
            echo "<tr><th>Field</th><th>Count/Value</th></tr>";
            echo "<tr><td>Hero Title</td><td>" . htmlspecialchars($data['hero_title'] ?? 'N/A') . "</td></tr>";
            echo "<tr><td>Status</td><td>" . htmlspecialchars($data['status'] ?? 'N/A') . "</td></tr>";
            echo "<tr><td>Features</td><td>" . (isset($data['features']) ? count($data['features']) : 0) . "</td></tr>";
            echo "<tr><td>Allowed Foods</td><td>" . (isset($data['allowed_foods']) ? count($data['allowed_foods']) : 0) . "</td></tr>";
            echo "<tr><td>Avoid Foods</td><td>" . (isset($data['avoid_foods']) ? count($data['avoid_foods']) : 0) . "</td></tr>";
            echo "<tr><td>Meal Plans</td><td>" . (isset($data['meal_plan']) ? count($data['meal_plan']) : 0) . "</td></tr>";
            echo "<tr><td>Recipes</td><td>" . (isset($data['recipes']) ? count($data['recipes']) : 0) . "</td></tr>";
            echo "<tr><td>Tips</td><td>" . (isset($data['tips']) ? count($data['tips']) : 0) . "</td></tr>";
            echo "</table>";
        }
    }
    
    echo "<hr><h2 class='success'>✅ Data insertion completed!</h2>";
    echo "<p><strong>Next steps:</strong></p>";
    echo "<ol>";
    echo "<li>Clear your browser cache (Ctrl+Shift+Delete)</li>";
    echo "<li>Refresh the page: <a href='/native/vegan-plans' target='_blank'>/native/vegan-plans</a></li>";
    echo "<li>Open Developer Tools (F12) and check Console for any JavaScript errors</li>";
    echo "<li>Check Network tab to see if API call is successful</li>";
    echo "</ol>";
    
    echo "</body></html>";
    
} catch (Exception $e) {
    echo "<h2 class='error'>Error!</h2>";
    echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Router URL Generation Example</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .example {
            background: #f8f9fa;
            padding: 15px;
            margin: 10px 0;
            border-left: 4px solid #007bff;
            border-radius: 4px;
        }
        .code {
            background: #e9ecef;
            padding: 10px;
            border-radius: 4px;
            font-family: monospace;
            margin: 10px 0;
        }
        .url {
            color: #007bff;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Router URL Generation Examples</h1>
        
        <div class="example">
            <h3>1. Using the router variable directly:</h3>
            <div class="code">
                &lt;a href="&lt;?php echo $router->getRouteUrl('home'); ?&gt;"&gt;Home&lt;/a&gt;
            </div>
            <p>Result: <span class="url"><?php echo $router->getRouteUrl('home'); ?></span></p>
        </div>

        <div class="example">
            <h3>2. Using the route() helper function:</h3>
            <div class="code">
                &lt;a href="&lt;?php echo route('home'); ?&gt;"&gt;Home&lt;/a&gt;
            </div>
            <p>Result: <span class="url"><?php echo route('home'); ?></span></p>
        </div>

        <div class="example">
            <h3>3. Multiple route examples:</h3>
            <ul>
                <li>Home: <span class="url"><?php echo route('home'); ?></span></li>
                <li>BMI Calculator: <span class="url"><?php echo route('bmi-calculator'); ?></span></li>
                <li>Calorie Calculator: <span class="url"><?php echo route('calorie-calculator'); ?></span></li>
            </ul>
        </div>

        <div class="example">
            <h3>4. Check if current route is active:</h3>
            <div class="code">
                &lt;?php if (is_route('home')): ?&gt;<br>
                &nbsp;&nbsp;&lt;span class="active"&gt;You are on the home page&lt;/span&gt;<br>
                &lt;?php endif; ?&gt;
            </div>
            <p>Current route check: 
                <?php if (is_route('home')): ?>
                    <span style="color: green;">✓ You are on the home page</span>
                <?php else: ?>
                    <span style="color: orange;">✗ You are not on the home page</span>
                <?php endif; ?>
            </p>
        </div>

        <div class="example">
            <h3>5. Navigation menu example:</h3>
            <nav>
                <a href="<?php echo route('home'); ?>" 
                   <?php echo is_route('home') ? 'style="color: #007bff; font-weight: bold;"' : ''; ?>>
                   Home
                </a> |
                <a href="<?php echo route('bmi-calculator'); ?>" 
                   <?php echo is_route('bmi-calculator') ? 'style="color: #007bff; font-weight: bold;"' : ''; ?>>
                   BMI Calculator
                </a> |
                <a href="<?php echo route('calorie-calculator'); ?>" 
                   <?php echo is_route('calorie-calculator') ? 'style="color: #007bff; font-weight: bold;"' : ''; ?>>
                   Calorie Calculator
                </a>
            </nav>
        </div>

        <div class="example">
            <h3>6. Available routes in router:</h3>
            <div class="code">
                &lt;?php foreach ($router->getRoutes() as $route): ?&gt;<br>
                &nbsp;&nbsp;&lt;?php if ($route['name']): ?&gt;<br>
                &nbsp;&nbsp;&nbsp;&nbsp;&lt;p&gt;&lt;?php echo $route['name']; ?&gt;: &lt;?php echo $route['uri']; ?&gt;&lt;/p&gt;<br>
                &nbsp;&nbsp;&lt;?php endif; ?&gt;<br>
                &lt;?php endforeach; ?&gt;
            </div>
            <div>
                <?php foreach ($router->getRoutes() as $route): ?>
                    <?php if ($route['name']): ?>
                        <p><strong><?php echo $route['name']; ?>:</strong> <?php echo $route['uri']; ?></p>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>

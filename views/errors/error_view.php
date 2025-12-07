<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error <?php echo $code; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
        }

        .error-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 3rem;
            text-align: center;
            max-width: 500px;
            width: 90%;
        }

        .error-code {
            font-size: 8rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .error-title {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: #333;
        }

        .error-message {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .error-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .btn-home {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 500;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .error-details {
            margin-top: 2rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
            font-size: 0.9rem;
            color: #666;
        }

        @media (max-width: 600px) {
            .error-container {
                padding: 2rem;
            }
            
            .error-code {
                font-size: 6rem;
            }
            
            .error-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="error-container">
        <?php
        $errorMessages = [
            401 => [
                'title' => 'Unauthorized Access',
                'message' => 'You need to be logged in to access this page.',
                'icon' => '🔒'
            ],
            403 => [
                'title' => 'Access Forbidden',
                'message' => 'You don\'t have permission to access this resource.',
                'icon' => '🚫'
            ],
            404 => [
                'title' => 'Page Not Found',
                'message' => 'The page you\'re looking for doesn\'t exist or has been moved.',
                'icon' => '🔍'
            ],
            500 => [
                'title' => 'Server Error',
                'message' => 'Something went wrong on our end. Please try again later.',
                'icon' => '⚠️'
            ]
        ];

        $error = $errorMessages[$code] ?? [
            'title' => 'Unknown Error',
            'message' => 'An unexpected error occurred.',
            'icon' => '❓'
        ];
        ?>

        <div class="error-icon"><?php echo $error['icon']; ?></div>
        <div class="error-code"><?php echo $code; ?></div>
        <h1 class="error-title"><?php echo $error['title']; ?></h1>
        <p class="error-message"><?php echo $error['message']; ?></p>
        
        <a href="/" class="btn-home">Go Home</a>
        
        <div class="error-details">
            <strong>Error Code:</strong> <?php echo $code; ?><br>
            <strong>Timestamp:</strong> <?php echo date('Y-m-d H:i:s'); ?><br>
            <strong>Request URI:</strong> <?php echo $_SERVER['REQUEST_URI'] ?? 'N/A'; ?>
        </div>
    </div>
</body>
</html>

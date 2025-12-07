<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Google Fonts Link -->
     <link rel="preconnect" href="https://fonts.googleapis.com">
     <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
     <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Manrope:wght@200..800&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
    <!-- Bootstrap Link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- Global css file for navbar -->
    <link rel="stylesheet" href="css/navbarStyla.css">
    <!-- custom css file for diet plans -->
    <link rel="stylesheet" href="css/diet-plans.css">
    <title>Mediterranean Diet - FitLife</title>
</head>
<body>
<!-- start Navbar -->
<?php

use Core\Session;

 require_once 'navbar.php'; ?>
<!-- end Navbar -->

    <?php
        if (Session::has("success")):
            echo "<div class='alert alert-success'>" . Session::get("success") . "</div>";
        endif;
        // if (Session::has("error")):
        //     echo "<div class='alert alert-danger'>" . Session::get("error") . "</div>";
        // endif;
    ?>
   
    <?php require_once 'inc/diet-nav.php'; ?>

    <!-- Hero Section -->
    <section class="diet-hero">
        <div class="container text-center">
            <h1 class="pacifico-regular" id="dietTitle">Loading...</h1>
            <p id="dietSubtitle">Please wait while we load the diet information...</p>
        </div>
    </section>

    <!-- Diet Overview -->
    <section class="diet-info-section">
        <div class="container">
            <h2 class="section-title" id="overviewTitle">About the Diet</h2>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="tip-card">
                        <h4 id="overviewCardTitle">Diet Overview</h4>
                        <p id="overviewText">Loading diet information...</p>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4" id="featuresContainer">
                <!-- Features will be loaded dynamically here -->
            </div>
        </div>
    </section>

    <!-- Food Categories -->
    <section class="diet-info-section">
        <div class="container">
            <h2 class="section-title">Foods to Eat and Avoid</h2>
            <div class="food-categories">
                <!-- Allowed Foods -->
                <div class="food-category allowed">
                    <h3>Foods to Eat</h3>
                    <ul class="food-list" id="allowedFoodsList">
                        <!-- Allowed foods will be loaded dynamically here -->
                    </ul>
                </div>

                <!-- Restricted Foods -->
                <div class="food-category restricted">
                    <h3>Foods to Avoid</h3>
                    <ul class="food-list" id="avoidFoodsList">
                        <!-- Avoid foods will be loaded dynamically here -->
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Weekly Meal Plan -->
    <section class="diet-info-section">
        <div class="container">
            <h2 class="section-title">Weekly Meal Plan</h2>
            <div class="meal-plan">
                <p class="text-center mb-4" style="color: var(--text-light); font-size: 1.1rem;" id="mealPlanDescription">Here's a balanced and diverse weekly meal plan</p>
                
                <div class="meal-plan-grid" id="mealPlanGrid">
                    <!-- Meal plan will be loaded dynamically here -->
                </div>
            </div>
        </div>
    </section>

    <!-- Recipes Section -->
    <section class="diet-info-section">
        <div class="container">
            <h2 class="section-title">Healthy Recipes</h2>
            <div class="recipe-grid" id="recipesContainer">
                <!-- Recipes will be loaded dynamically here -->
            </div>
        </div>
    </section>

    <!-- Tips Section -->
    <section class="diet-info-section">
        <div class="container">
            <h2 class="section-title">Tips for Success</h2>
            <div class="tips-grid" id="tipsContainer">
                <!-- Tips will be loaded dynamically here -->
            </div>
        </div>
    </section>

    <!-- Back to Home Button -->
    <a href="<?= route("home") ?>" class="back-to-home" title="Back to Home">
        🏠
    </a>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <!-- Error Handler (suppresses Chrome extension errors) -->
    <script src="js/error-handler.js"></script>
    <!-- Custom JS -->
    <script src="js/diet-plans.js"></script>
    <script src="js/diet-plan-loader.js"></script>
</body>
</html>
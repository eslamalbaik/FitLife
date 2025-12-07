<?php

global $router;

// ============================== Auth ==============================
$router->get("/register", "AuthController@registerView", name: "register")->only("guest-only");
$router->get("/login", "AuthController@loginView", name: "login");

$router->post("/register", "AuthController@register", name: "register")->only("guest-only");
$router->post("/login", "AuthController@login", name: "new-login")->only("guest-only");
$router->get("/logout", "AuthController@logout", name: "logout")->only("auth");

// Google OAuth routes
$router->get("/google-login", "AuthController@googleLogin", name: "google-login")->only("guest-only");
$router->get("/google-callback", "AuthController@googleCallback", name: "google-callback")->only("guest-only");

// ============================== Profile ==============================
$router->get("/profile", "ProfileController@profileView", name: "profile")->only("auth");
$router->post("/edit_profile", "ProfileController@editProfile", "edit_profile")->only("auth");


// ============================== Admin ==============================
$router->get("/admin-control", "AdminController@adminView", name: "admin-control")->only("auth");
$router->get("/admin/diet-management", "AdminController@dietManagement", name: "admin-diet-management")->only("auth");
$router->get("/admin/exercise-management", "AdminController@exerciseManagement", name: "admin-exercise-management")->only("auth");
$router->get("/admin/user-management", "AdminController@userManagement", name: "admin-user-management")->only("auth");

// Admin API endpoints
$router->get("/api/admin/diet", "AdminController@getDietData")->only("auth");
$router->get("/api/admin/diets/table", "AdminController@getAllDietsForTable")->only("auth");
$router->post("/api/admin/diet/create", "AdminController@createDiet")->only("auth");
$router->post("/api/admin/diet/update", "AdminController@updateDiet")->only("auth");
$router->delete("/api/admin/diet", "AdminController@deleteDiet")->only("auth");
$router->get("/api/admin/exercise", "AdminController@getExerciseData")->only("auth");
$router->get("/api/admin/exercises", "AdminController@getAllExercises")->only("auth");
$router->get("/api/admin/exercises/table", "AdminController@getAllExercisesForTable")->only("auth");
$router->post("/api/admin/exercise/create", "AdminController@createExercise")->only("auth");
$router->post("/api/admin/exercise/update", "AdminController@updateExercise")->only("auth");
$router->delete("/api/admin/exercise", "AdminController@deleteExercise")->only("auth");
$router->get("/api/admin/users", "AdminController@getUsers")->only("auth");
$router->post("/api/admin/users/save", "AdminController@saveUser")->only("auth");
$router->delete("/api/admin/users", "AdminController@deleteUser")->only("auth");


// ============================== Diet Plans ==============================
$router->get("/vegan-plans", "DietPlanController@veganPlansView", name: "vegan-plans")->only("auth");
$router->get("/keto-plans", "DietPlanController@ketoPlansView", name: "keto-plans")->only("auth");
$router->get("/mediterranean-plans", "DietPlanController@mediterraneanPlansView", name: "mediterranean-plans")->only("auth");
$router->get("/low-carb-plans", "DietPlanController@lowCarbPlansView", name: "low-carb-plans")->only("auth");

// Diet Plan API endpoints
$router->get("/api/diet-plan", "DietPlanController@getDietPlanData")->only("auth");

// ============================== Exercises ==============================
$router->get("/exercises", "ExerciseController@exercisesView", name: "exercises")->only("auth");
$router->get("/calculators", "CalculatorController@calculatorsView", name: "calculators")->only("auth");
$router->get("/exercise-detail", "ExerciseController@exerciseDetailView", name: "exercise-detail")->only("auth");

// Exercise API endpoints
$router->get("/api/exercises", "ExerciseController@getExercises")->only("auth");
$router->get("/api/exercise/detail", "ExerciseController@getExerciseDetail")->only("auth");

// ============================== Home ==============================
$router->get("/", "HomeController@index", name: "home");
$router->get("/bmi-calculator", "CalculatorController@bmiCalculator", name: "bmi-calculator")->only("auth");
$router->get("/calorie-calculator", "CalculatorController@calorieCalculator", name: "calorie-calculator")->only("auth");


return $router->getRoutes();
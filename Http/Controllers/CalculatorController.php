<?php

namespace Http\Controllers;

class CalculatorController {
    public function bmiCalculator() {
        return view("bmi_calculator.php");
    }

    public function calorieCalculator() {
        return view("calorie_calculator.php");
    }
    
    public function calculateCalories($_DATA) {
        if(empty($_DATA)){
            return "No data submitted";
        }
        try {
            $age = $_DATA['age'];
            $height = $_DATA['height'];
            $weight = $_DATA['weight'];
        }
        
        catch(\Exception $e){
            return $e->getMessage();
        }
    }
}
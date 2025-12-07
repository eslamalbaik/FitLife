<?php

namespace Http\Controllers;

use Core\Database;
use Core\Response;

class ExerciseController {
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Build proper image path based on whether it's uploaded or asset
     * This function normalizes paths to prevent duplication of /native/public/
     */
    private function buildImagePath($imageName)
    {
        if (empty($imageName)) {
            // Use existing image as default placeholder
            return '/native/public/assets/images/athletic-middle-age-man-doing-stomach-workouts-home.jpg';
        }
        
        // Step 1: Remove ALL occurrences of duplicate /native/public/ segments
        // This handles cases where the path might already contain duplicates
        $normalized = $imageName;
        while (strpos($normalized, '/native/public/native/public/') !== false) {
            $normalized = str_replace('/native/public/native/public/', '/native/public/', $normalized);
        }
        
        // Step 2: Remove duplicate at the start using regex
        $normalized = preg_replace('#^(/native/public/)+#', '/native/public/', $normalized);
        
        // Step 3: If path already starts with '/native/public/', return it as-is
        if (strpos($normalized, '/native/public/') === 0) {
            return $normalized;
        }
        
        // Step 4: Build the correct path based on the input format
        // If image starts with 'uploads/', it's an uploaded file
        if (strpos($normalized, 'uploads/') === 0) {
            return '/native/public/' . $normalized;
        }
        
        // If image already starts with '/', it's a full path but not /native/public/
        // Don't add /native/public/ to absolute paths that don't need it
        if (strpos($normalized, '/') === 0) {
            // If it's an absolute path that doesn't start with /native/public/, add it
            return '/native/public' . $normalized;
        }
        
        // Otherwise, it's an asset file (just filename)
        return '/native/public/assets/images/' . $normalized;
    }

    public function exercisesView() {
        return view("exercises.php");
    }

    public function exerciseDetailView() {
        return view("exercise-detail.php");
    }

    /**
     * Get exercises by category (optional filter)
     */
    public function getExercises()
    {
        try {
            $category = $_GET['category'] ?? '';
        
            // Build base query
            $sql = "SELECT e.* FROM exercises e WHERE e.status = 'active'";
            $params = [];
            
            // Add category filter if provided
            if (!empty($category)) {
                $sql .= " AND e.category = ?";
                $params[] = $category;
            }
            
            $sql .= " ORDER BY e.category, e.hero_title";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            $exercises = $stmt->fetchAll();
            
            // Build exercise objects with related data
            $result = [];
            foreach ($exercises as $exercise) {
                $exerciseId = $exercise->id;
                
                // Get muscles
                $musclesSql = "SELECT muscle_name FROM exercise_muscles WHERE exercise_id = ? ORDER BY sort_order";
                $stmt = $this->db->prepare($musclesSql);
                $stmt->execute([$exerciseId]);
                $muscles = $stmt->fetchAll();
                
                // Get equipment
                $equipmentSql = "SELECT equipment_name FROM exercise_equipment WHERE exercise_id = ? AND equipment_type = 'required' ORDER BY sort_order";
                $stmt = $this->db->prepare($equipmentSql);
                $stmt->execute([$exerciseId]);
                $equipment = $stmt->fetchAll();
                
                // Get default reps and sets based on exercise type and difficulty
                $reps = $this->getDefaultReps($exercise->category, $exercise->difficulty);
                $sets = $this->getDefaultSets($exercise->category, $exercise->difficulty);
                
                // Build exercise object matching JavaScript structure
                $exerciseObj = [
                    'id' => $exercise->id,
                    'name' => $exercise->hero_title,
                    'category' => $exercise->category,
                    'difficulty' => $exercise->difficulty,
                    'duration' => $exercise->duration_minutes . ' minutes',
                    'equipment' => !empty($equipment) ? strtolower(str_replace(' ', '-', $equipment[0]->equipment_name)) : 'bodyweight',
                    'muscles' => array_column($muscles, 'muscle_name'),
                    'description' => $exercise->overview_text,
                    'image' => $this->buildImagePath($exercise->image_name),
                    'instructions' => [], // Will be populated in detail view
                    'reps' => $reps,
                    'sets' => $sets,
                    'video_url' => $exercise->video_url
                ];
                
                $result[] = $exerciseObj;
            }
            
            return Response::json($result);
        } catch (\Exception $e) {
            return Response::json(['error' => 'Failed to fetch exercises'], 500);
        }
    }

    /**
     * Get single exercise detail by ID
     */
    public function getExerciseDetail()
    {
        try {
            $exerciseId = $_GET['id'] ?? '';
            
            if (empty($exerciseId)) {
                return Response::json(['error' => 'Exercise ID parameter is required'], 400);
            }
            
            // Get main exercise data
            $sql = "SELECT * FROM exercises WHERE id = ? AND status = 'active'";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$exerciseId]);
            $exercise = $stmt->fetch();
            
            if (!$exercise) {
                return Response::json(['error' => 'Exercise not found'], 404);
            }
            
            // Get muscles
            $musclesSql = "SELECT muscle_name FROM exercise_muscles WHERE exercise_id = ? ORDER BY sort_order";
            $stmt = $this->db->prepare($musclesSql);
            $stmt->execute([$exerciseId]);
            $muscles = $stmt->fetchAll();
            
            // Get equipment
            $equipmentSql = "SELECT equipment_name FROM exercise_equipment WHERE exercise_id = ?";
            $stmt = $this->db->prepare($equipmentSql);
            $stmt->execute([$exerciseId]);
            $equipment = $stmt->fetchAll();
            
            // Get steps/instructions with complete information
            $stepsSql = "SELECT title, description, duration_seconds, repetitions, image_name FROM exercise_steps WHERE exercise_id = ? ORDER BY sort_order";
            $stmt = $this->db->prepare($stepsSql);
            $stmt->execute([$exerciseId]);
            $steps = $stmt->fetchAll();
            
            // Get benefits
            $benefitsSql = "SELECT benefit_text FROM exercise_benefits WHERE exercise_id = ? ORDER BY sort_order";
            $stmt = $this->db->prepare($benefitsSql);
            $stmt->execute([$exerciseId]);
            $benefits = $stmt->fetchAll();
            
            // Get tips
            $tipsSql = "SELECT tip_text FROM exercise_tips WHERE exercise_id = ? ORDER BY sort_order";
            $stmt = $this->db->prepare($tipsSql);
            $stmt->execute([$exerciseId]);
            $tips = $stmt->fetchAll();
            
            // Get default reps and sets based on exercise type and difficulty
            $reps = $this->getDefaultReps($exercise->category, $exercise->difficulty);
            $sets = $this->getDefaultSets($exercise->category, $exercise->difficulty);
            
            // Process steps with complete information
            $processedSteps = [];
            foreach ($steps as $step) {
                $processedSteps[] = [
                    'title' => $step->title,
                    'description' => $step->description,
                    'duration_seconds' => $step->duration_seconds,
                    'repetitions' => $step->repetitions,
                    'image_name' => $step->image_name,
                    'image_path' => $this->buildImagePath($step->image_name)
                ];
            }
            
            // Build complete exercise object
            $exerciseObj = [
                'id' => $exercise->id,
                'name' => $exercise->hero_title,
                'category' => $exercise->category,
                'difficulty' => $exercise->difficulty,
                'duration' => $exercise->duration_minutes . ' minutes',
                'equipment' => !empty($equipment) ? $equipment : 'none',
                'muscles' => array_column($muscles, 'muscle_name'),
                'description' => $exercise->overview_text,
                'image' => $this->buildImagePath($exercise->image_name),
                'instructions' => array_column($steps, 'description'), // Keep for backward compatibility
                'steps' => $processedSteps, // New complete steps data
                'sets' => $exercise->sets ?? '3-4 sets',
                'rest_time_seconds' => $exercise->rest_time_seconds ?? 45,
                'rest_time_formatted' => $this->formatRestTime($exercise->rest_time_seconds ?? 45),
                'frequency_per_week' => $exercise->frequency_per_week ?? '2-3 times per week',
                'videoUrl' => $exercise->video_url,
                'benefits' => array_column($benefits, 'benefit_text'),
                'tips' => array_column($tips, 'tip_text')
            ];
            
            return Response::json($exerciseObj);
        } catch (\Exception $e) {
            return Response::json(['error' => 'Failed to fetch exercise detail'], 500);
        }
    }

    /**
     * Format rest time from seconds to human-readable format
     */
    private function formatRestTime($seconds)
    {
        if ($seconds < 60) {
            return $seconds . ' seconds';
        } else {
            $minutes = floor($seconds / 60);
            $remainingSeconds = $seconds % 60;
            if ($remainingSeconds === 0) {
                return $minutes . ($minutes === 1 ? ' minute' : ' minutes');
            } else {
                return $minutes . ($minutes === 1 ? ' minute' : ' minutes') . ' ' . $remainingSeconds . ' seconds';
            }
        }
    }

    /**
     * Get default reps based on exercise category and difficulty
     */
    private function getDefaultReps($category, $difficulty)
    {
        $repsMap = [
            'cardio' => [
                'beginner' => '10-15 minutes continuous',
                'intermediate' => '5-10 minutes',
                'advanced' => '5-10 minutes'
            ],
            'strength' => [
                'beginner' => '8-15 reps',
                'intermediate' => '6-12 reps',
                'advanced' => '5-8 reps'
            ],
            'flexibility' => [
                'beginner' => '30 seconds',
                'intermediate' => '45 seconds',
                'advanced' => '60 seconds'
            ],
            'core' => [
                'beginner' => '15-25 reps',
                'intermediate' => '30-60 seconds',
                'advanced' => '60-90 seconds'
            ],
            'upper-body' => [
                'beginner' => '8-12 reps',
                'intermediate' => '6-10 reps',
                'advanced' => '5-8 reps'
            ],
            'lower-body' => [
                'beginner' => '12-20 reps',
                'intermediate' => '10-15 reps',
                'advanced' => '8-12 reps'
            ]
        ];

        return $repsMap[$category][$difficulty] ?? '10-15 reps';
    }

    /**
     * Get default sets based on exercise category and difficulty
     */
    private function getDefaultSets($category, $difficulty)
    {
        $setsMap = [
            'cardio' => [
                'beginner' => '1-2 sets',
                'intermediate' => '2-3 sets',
                'advanced' => '3-4 sets'
            ],
            'strength' => [
                'beginner' => '3-4 sets',
                'intermediate' => '3-4 sets',
                'advanced' => '3-5 sets'
            ],
            'flexibility' => [
                'beginner' => '2-3 sets',
                'intermediate' => '3-4 sets',
                'advanced' => '3-5 sets'
            ],
            'core' => [
                'beginner' => '3-4 sets',
                'intermediate' => '3-4 sets',
                'advanced' => '4-5 sets'
            ],
            'upper-body' => [
                'beginner' => '3-4 sets',
                'intermediate' => '3-4 sets',
                'advanced' => '3-5 sets'
            ],
            'lower-body' => [
                'beginner' => '3-4 sets',
                'intermediate' => '3-4 sets',
                'advanced' => '3-5 sets'
            ]
        ];

        return $setsMap[$category][$difficulty] ?? '3-4 sets';
    }
}
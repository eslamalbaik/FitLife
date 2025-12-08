-- Update all steps for Pull-ups exercise (exercise_id = 12) to use the specified image
-- This will update all 5 steps: Grip Position, Hanging Position, Pull Up, Lower Slowly, Body Position

UPDATE exercise_steps 
SET image_name = 'back-view-woman-performing-pull-ups.jpg',
    updated_at = NOW()
WHERE exercise_id = 12;

-- Verify the update
SELECT id, title, image_name 
FROM exercise_steps 
WHERE exercise_id = 12 
ORDER BY sort_order;

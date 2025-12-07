-- Fix diet plans status to 'active'
-- Run this in phpMyAdmin if diet plans are not loading

UPDATE `diet_plans` SET `status` = 'active' WHERE `diet_type` IN ('vegan', 'keto', 'mediterranean', 'low-carb');

-- Verify the update
SELECT `diet_type`, `hero_title`, `status` FROM `diet_plans`;


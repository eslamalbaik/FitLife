// Exercise Detail Page JavaScript

// Helper function to fix image paths (remove duplicate /native/public/)
// This function normalizes paths to prevent duplication
function fixImagePath(path) {
    if (!path || !path.trim()) {
        return '/native/public/assets/images/athletic-middle-age-man-doing-stomach-workouts-home.jpg';
    }
    
    // Convert to string and trim
    let fixedPath = String(path).trim();
    
    // Step 1: Remove ALL occurrences of duplicate /native/public/ segments (anywhere in path)
    // Use while loop to handle multiple nested duplicates
    let previousPath = '';
    let iterations = 0;
    while (fixedPath !== previousPath && iterations < 10) {
        previousPath = fixedPath;
        iterations++;
        // Remove duplicate in the middle: /native/public/native/public/
        fixedPath = fixedPath.replace(/\/native\/public\/native\/public\//g, '/native/public/');
        // Remove duplicate at the start: /native/public/native/public/...
        fixedPath = fixedPath.replace(/^(\/native\/public\/)+/g, '/native/public/');
    }
    
    // Step 2: If path already starts with '/native/public/', return it as-is (no modification needed)
    if (fixedPath.startsWith('/native/public/')) {
        return fixedPath;
    }
    
    // Step 3: Only if path doesn't start with '/native/public/', build the correct path
    if (fixedPath.startsWith('/')) {
        // Path starts with / but not /native/public/
        // Add /native/public/ prefix
        fixedPath = '/native/public' + fixedPath;
    } else if (fixedPath.startsWith('uploads/')) {
        // It's an uploaded file
        fixedPath = '/native/public/' + fixedPath;
    } else {
        // It's an asset file (just filename)
        fixedPath = '/native/public/assets/images/' + fixedPath;
    }
    
    // Step 4: Final cleanup - ensure no duplicate was introduced
    fixedPath = fixedPath.replace(/\/native\/public\/native\/public\//g, '/native/public/');
    fixedPath = fixedPath.replace(/^(\/native\/public\/)+/g, '/native/public/');
    
    return fixedPath;
}

// Fetch exercise detail from API
async function fetchExerciseDetail(exerciseId) {
    try {
        console.log('Fetching exercise detail for ID:', exerciseId);
        const response = await fetch(`/native/api/exercise/detail?id=${exerciseId}`);
        
        console.log('API Response status:', response.status);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const exercise = await response.json();
        console.log('Exercise data received:', exercise);
        return exercise;
    } catch (error) {
        console.error('Error fetching exercise detail:', error);
        return null;
    }
}

// Fetch exercises by category for related exercises
async function fetchExercisesByCategory(category = '') {
    try {
        const url = category ? `/native/api/exercises?category=${category}` : '/native/api/exercises';
        const response = await fetch(url);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const exercises = await response.json();
        return exercises;
    } catch (error) {
        console.error('Error fetching exercises:', error);
        return [];
    }
}

// Get exercise data from URL parameter or API
async function getExerciseData() {
    const urlParams = new URLSearchParams(window.location.search);
    const exerciseId = urlParams.get('id');
    
    if (!exerciseId) {
        return null;
    }
    
    // Try to get from sessionStorage first (for faster loading)
    // const storedExercise = sessionStorage.getItem('selectedExercise');
    // if (storedExercise) {
    //     const parsedExercise = JSON.parse(storedExercise);
    //     if (parsedExercise.id == exerciseId) {
    //         return parsedExercise;
    //     }
    // }
    
    // If not in sessionStorage or ID doesn't match, fetch from API
    const exercise = await fetchExerciseDetail(exerciseId);

    if (exercise) {
        // Store in sessionStorage for faster subsequent loads
        sessionStorage.setItem('selectedExercise', JSON.stringify(exercise));
    }
    
    return exercise;
}

// Load exercise data and populate the page
async function loadExerciseDetail() {
    console.log('Loading exercise detail...');
    
    // Show loading state
    document.getElementById('exerciseTitle').textContent = 'Loading...';
    document.getElementById('exerciseDescription').textContent = 'Please wait while we load the exercise details.';
    
    const exercise = await getExerciseData();
    console.log('Exercise data:', exercise);
    
    if (!exercise) {
        console.log('No exercise data found, redirecting to exercises page');
        // Redirect to exercises page if no exercise data
        window.location.href = '/native/exercises';
        return;
    }
    
    // Populate exercise information
    document.getElementById('exerciseTitle').textContent = exercise.name;
    document.getElementById('exerciseDescription').textContent = exercise.description;
    document.getElementById('exerciseDuration').textContent = exercise.duration || '10-15 minutes';
    document.getElementById('exerciseDifficulty').textContent = getDifficultyText(exercise.difficulty);
    document.getElementById('exerciseEquipment').textContent = exercise.equipment.map(equipment => getEquipmentText(equipment.equipment_name)).join(', ');
    
    // Set exercise image if it exists
    const exerciseImage = document.getElementById('exerciseImage');
    if (exerciseImage && exercise.image) {
        let imageSrc = fixImagePath(exercise.image);
        exerciseImage.src = imageSrc;
        exerciseImage.alt = exercise.name;
        exerciseImage.onerror = function() {
            console.error('Exercise image failed to load:', this.src);
            this.src = '/native/public/assets/images/athletic-middle-age-man-doing-stomach-workouts-home.jpg';
            this.onerror = null;
        };
    } else if (exerciseImage) {
        // Set default image if no image provided
        exerciseImage.src = '/native/public/assets/images/athletic-middle-age-man-doing-stomach-workouts-home.jpg';
        exerciseImage.alt = exercise.name;
    }
    
    // Populate step cards
    populateExerciseSteps(exercise.steps);
    
    // Populate legacy instructions (for backward compatibility)
    const instructionsList = document.getElementById('exerciseInstructions');
    instructionsList.innerHTML = '';
    
    exercise.instructions.forEach((instruction) => {
        const li = document.createElement('li');
        li.textContent = instruction;
        instructionsList.appendChild(li);
    });
    
    // Populate muscles
    const musclesList = document.getElementById('exerciseMuscles');
    musclesList.innerHTML = '';
    
    exercise.muscles.forEach(muscle => {
        const muscleItem = document.createElement('span');
        muscleItem.className = 'muscle-item';
        muscleItem.textContent = muscle;
        musclesList.appendChild(muscleItem);
    });
    
    // Populate equipment
    const equipmentList = document.getElementById('exerciseEquipmentList');
    equipmentList.innerHTML = '';
    
    // Loop through the equipment and create a list item for each
    console.log("exercise.equipment", exercise.equipment);

    exercise.equipment.forEach(equipment => {
        const equipmentItem = document.createElement('li');
        equipmentItem.innerHTML = `
            <span class="equipment-icon">🏋️</span>
            <span>${getEquipmentText(equipment.equipment_name)}</span>
        `;

        equipmentList.appendChild(equipmentItem);
    });
    
    // Populate tips
    populateExerciseTips(exercise.tips);
    
    // Populate video
    populateExerciseVideo(exercise.videoUrl);
    
    console.log("exercise", exercise);
    // Populate exercise details
    document.getElementById('detailSets').textContent = exercise.sets || '3-4 sets';
    document.getElementById('detailRestTime').textContent = exercise.rest_time_formatted || '45 seconds';
    document.getElementById('detailFrequency').textContent = exercise.frequency_per_week || '2-3 times per week';
    
    // Load related exercises
    loadRelatedExercises(exercise);
}

// Get difficulty text in English
function getDifficultyText(difficulty) {
    const difficultyMap = {
        'beginner': 'Beginner',
        'intermediate': 'Intermediate',
        'advanced': 'Advanced'
    };
    return difficultyMap[difficulty] || difficulty;
}

// Get equipment text in English
function getEquipmentText(equipment) {
    console.log("equipment", equipment);
    const equipmentMap = {
        'bodyweight': 'Bodyweight',
        'none (bodyweight)': 'Bodyweight',
        'dumbbells': 'Dumbbells',
        'barbell': 'Barbell',
        'resistance-band': 'Resistance Band',
        'kettlebell': 'Kettlebell',
        'jump-rope': 'Jump Rope',
        'jump rope': 'Jump Rope',
        'pull-up-bar': 'Pull-up Bar',
        'pull-up bar': 'Pull-up Bar',
        'pull up bar': 'Pull-up Bar'
    };
    
    if (!equipment) return 'Bodyweight';
    
    const normalizedEquipment = equipment.toLowerCase().trim();
    return equipmentMap[normalizedEquipment] || equipment;
}

// Populate exercise steps dynamically
function populateExerciseSteps(steps) {
    const stepsContainer = document.getElementById('exerciseStepsContainer');
    if (!stepsContainer) return;
    
    // Clear existing steps
    stepsContainer.innerHTML = '';
    
    if (!steps || steps.length === 0) {
        // Show legacy instructions if no step data
        document.getElementById('legacyInstructions').style.display = 'block';
        return;
    }
    
    // Hide legacy instructions
    document.getElementById('legacyInstructions').style.display = 'none';
    
    // Get current exercise ID for completion tracking
    const urlParams = new URLSearchParams(window.location.search);
    const exerciseId = urlParams.get('id');
    
    // Initialize progress bar with exercise data
    stepTimer.initializeProgressBar(exerciseId, steps);
    
    // Create step cards for each step
    steps.forEach((step, index) => {
        const stepCard = document.createElement('div');
        stepCard.className = 'col-12 col-lg-6 col-xl-4 mb-4';
        
        const stepNumber = index + 1;
        const duration = step.duration_seconds ? formatDuration(step.duration_seconds) : '';
        const repetitions = step.repetitions ? `${step.repetitions} reps` : '';
        
        // Check if step is completed
        const isCompleted = stepTimer.isStepCompleted(exerciseId, index);
        const completedClass = isCompleted ? 'completed' : '';
        
        // Build image path - use image_path if available, otherwise use default
        // Special case: If step title is "Starting Position", use the default image
        let imageSrc = '/native/public/assets/images/athletic-middle-age-man-doing-stomach-workouts-home.jpg';
        if (step.title && step.title.toLowerCase() === 'starting position') {
            // Always use the default image for "Starting Position" steps
            imageSrc = '/native/public/assets/images/athletic-middle-age-man-doing-stomach-workouts-home.jpg';
        } else if (step.image_path) {
            imageSrc = fixImagePath(step.image_path);
        } else if (step.image_name) {
            imageSrc = fixImagePath(step.image_name);
        }
        
        console.log(`Step ${stepNumber} image:`, { image_path: step.image_path, image_name: step.image_name, final: imageSrc });
        
        stepCard.innerHTML = `
            <div class="step-card ${completedClass}">
                <div class="step-header">
                    <div class="step-number">${stepNumber}</div>
                    <h4 class="step-title">${step.title || `Step ${stepNumber}`}</h4>
                </div>
                
                <div class="step-image-container">
                    <img src="${imageSrc}" 
                         alt="${step.title || `Step ${stepNumber}`}" 
                         class="step-image" 
                         onerror="console.error('Image failed to load:', this.src); this.src='/native/public/assets/images/athletic-middle-age-man-doing-stomach-workouts-home.jpg'; this.onerror=null;">
                </div>
                
                <div class="step-content">
                    <p class="step-description">${step.description || ''}</p>
                    
                    <div class="step-meta">
                        ${duration ? `
                            <div class="step-meta-item duration-badge" data-step-index="${index}" data-exercise-id="${exerciseId}">
                                <i class="fas fa-stopwatch"></i>
                                <span>⏰ ${duration}</span>
                            </div>
                        ` : ''}
                        
                        ${repetitions ? `
                            <div class="step-meta-item repetitions-badge">
                                <i class="fas fa-sync-alt"></i>
                                <span>${repetitions}</span>
                            </div>
                        ` : ''}
                    </div>
                </div>
                
                ${isCompleted ? '<div class="completion-badge">✓</div>' : ''}
            </div>
        `;
        
        stepsContainer.appendChild(stepCard);
        
        // Add click event listener to duration badge
        if (duration) {
            const durationBadge = stepCard.querySelector('.duration-badge');
            if (durationBadge) {
                durationBadge.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Open timer with step data
                    stepTimer.openTimer(step, exerciseId, index);
                });
                
                // Add cursor pointer style
                durationBadge.style.cursor = 'pointer';
            }
        }
    });
}

// Format duration from seconds to readable format
function formatDuration(seconds) {
    if (!seconds || seconds <= 0) return '';
    
    if (seconds < 60) {
        return `${seconds}s`;
    } else {
        const minutes = Math.floor(seconds / 60);
        const remainingSeconds = seconds % 60;
        if (remainingSeconds === 0) {
            return `${minutes}m`;
        } else {
            return `${minutes}m ${remainingSeconds}s`;
        }
    }
}

// Populate exercise tips dynamically
function populateExerciseTips(tips) {
    const tipsContainer = document.getElementById('exerciseTipsContainer');
    if (!tipsContainer) return;
    
    // Clear existing tips
    tipsContainer.innerHTML = '';
    
    if (!tips || tips.length === 0) {
        tipsContainer.innerHTML = '<div class="col-12 text-center text-muted">No tips available for this exercise.</div>';
        return;
    }
    
    // Create tip cards for each tip
    tips.forEach((tip, index) => {
        const tipCard = document.createElement('div');
        tipCard.className = 'tip-card';
        
        // Create a generic title based on tip content or use a default pattern
        const tipTitle = getTipTitle(tip, index);
        
        tipCard.innerHTML = `
            <h4>${tipTitle}</h4>
            <p>${tip}</p>
        `;
        
        tipsContainer.appendChild(tipCard);
    });
}

// Populate exercise video dynamically
function populateExerciseVideo(videoUrl) {
    const videoContainer = document.querySelector('.video-placeholder');
    if (!videoContainer) return;
    
    // Clear existing content
    videoContainer.innerHTML = '';
    
    if (!videoUrl || videoUrl.trim() === '') {
        // Show placeholder if no video
        videoContainer.innerHTML = `
            <div>
                <i class="fas fa-play-circle" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <p>Exercise demonstration video</p>
                <small class="text-muted">Video will be added soon</small>
            </div>
        `;
        return;
    }
    
    // Determine if it's a YouTube URL, Vimeo URL, or direct video file
    let videoElement = '';

    console.log("videoUrl", videoUrl);
    if (videoUrl.includes('youtube.com') || videoUrl.includes('youtu.be')) {
        // Handle YouTube URLs
        let videoId = '';
        if (videoUrl.includes('youtu.be/')) {
            videoId = videoUrl.split('youtu.be/')[1].split('?')[0];
        } else if (videoUrl.includes('youtube.com/watch?v=')) {
            videoId = videoUrl.split('v=')[1].split('&')[0];
        } else if (videoUrl.includes('youtube.com/embed/')) {
            videoId = videoUrl.split('embed/')[1].split('?')[0];
        }
        
        videoElement = `
                <div class="video-wrapper">
                    <iframe 
                        width="100%" 
                        height="315" 
                        src="${videoUrl}" 
                        title="Exercise Video" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                </div>
            `;

        if (videoId) {
            videoElement = `
                <div class="video-wrapper">
                    <iframe 
                        width="100%" 
                        height="315" 
                        src="https://www.youtube.com/embed/${videoId}" 
                        title="Exercise Video" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                </div>
            `;
        }
    } else if (videoUrl.includes('vimeo.com')) {
        // Handle Vimeo URLs
        const videoId = videoUrl.split('vimeo.com/')[1].split('?')[0];
        if (videoId) {
            videoElement = `
                <div class="video-wrapper">
                    <iframe 
                        width="100%" 
                        height="315" 
                        src="https://player.vimeo.com/video/${videoId}" 
                        title="Exercise Video" 
                        frameborder="0" 
                        allow="autoplay; fullscreen; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                </div>
            `;
        }
    } else if (videoUrl.match(/\.(mp4|webm|ogg|avi|mov)$/i)) {
        // Handle direct video files
        videoElement = `
            <div class="video-wrapper">
                <video 
                    width="100%" 
                    height="315" 
                    controls 
                    preload="metadata"
                    poster="">
                    <source src="${videoUrl}" type="video/mp4">
                    <source src="${videoUrl}" type="video/webm">
                    <source src="${videoUrl}" type="video/ogg">
                    Your browser does not support the video tag.
                </video>
            </div>
        `;
    } else {
        // Fallback for other video URLs
        videoElement = `
            <div class="video-wrapper">
                <a href="${videoUrl}" target="_blank" class="btn btn-primary">
                    <i class="fas fa-play"></i> Watch Video
                </a>
            </div>
        `;
    }
    
    videoContainer.innerHTML = videoElement;
}

// Generate appropriate title for tip based on content
function getTipTitle(tip, index) {
    const tipLower = tip.toLowerCase();
    
    // Common tip patterns and their titles
    if (tipLower.includes('form') || tipLower.includes('posture') || tipLower.includes('technique')) {
        return 'Proper Form';
    } else if (tipLower.includes('breath') || tipLower.includes('inhale') || tipLower.includes('exhale')) {
        return 'Breathing';
    } else if (tipLower.includes('progression') || tipLower.includes('increase') || tipLower.includes('gradually')) {
        return 'Progression';
    } else if (tipLower.includes('safety') || tipLower.includes('pain') || tipLower.includes('stop')) {
        return 'Safety';
    } else if (tipLower.includes('warm') || tipLower.includes('prepare')) {
        return 'Warm-up';
    } else if (tipLower.includes('cool') || tipLower.includes('stretch') || tipLower.includes('recover')) {
        return 'Cool-down';
    } else if (tipLower.includes('rest') || tipLower.includes('recovery')) {
        return 'Rest & Recovery';
    } else if (tipLower.includes('frequency') || tipLower.includes('times') || tipLower.includes('week')) {
        return 'Frequency';
    } else {
        // Default titles for generic tips
        const defaultTitles = ['Exercise Tip', 'Important Note', 'Key Point', 'Helpful Hint', 'Pro Tip'];
        return defaultTitles[index % defaultTitles.length];
    }
}

// Load related exercises (same category, different difficulty)
async function loadRelatedExercises(currentExercise) {
    try {
        // Get related exercises from the same category
        const allExercises = await fetchExercisesByCategory(currentExercise.category);
        const relatedExercises = allExercises.filter(ex => 
            ex.id != currentExercise.id
        ).slice(0, 3);

        console.log("relatedExercises", relatedExercises);
        
        const relatedContainer = document.getElementById('relatedExercises');
        relatedContainer.innerHTML = '';
        
        if (relatedExercises.length === 0) {
            relatedContainer.innerHTML = '<div class="col-12 text-center text-muted">No related exercises found.</div>';
            return;
        }
        
        relatedExercises.forEach(exercise => {
            console.log("Image", exercise.image)
            const col = document.createElement('div');
            col.className = 'col-12 col-md-6 col-lg-4';
            
            const difficultyClass = `difficulty-${exercise.difficulty}`;
            const difficultyText = getDifficultyText(exercise.difficulty);
            
            // Handle image path - use exercise.image directly as it's already built by the API
            let imageSrc = fixImagePath(exercise.image);
            
            col.innerHTML = `
                <div class="exercise-card" onclick="viewRelatedExercise(${exercise.id})">
                    <img src="${imageSrc}" alt="${exercise.name}" class="exercise-image" onerror="console.error('Related exercise image failed:', this.src); this.src='/native/public/assets/images/athletic-middle-age-man-doing-stomach-workouts-home.jpg'; this.onerror=null;">
                    <div class="exercise-content">
                        <h3 class="exercise-title">${exercise.name}</h3>
                        <p class="exercise-description">${exercise.description}</p>
                        <div class="exercise-meta">
                            <span class="exercise-difficulty ${difficultyClass}">${difficultyText}</span>
                            <span class="exercise-duration">${exercise.duration}</span>
                        </div>
                        <div class="exercise-muscles">
                            ${exercise.muscles.map(muscle => `<span class="muscle-tag">${muscle}</span>`).join('')}
                        </div>
                        <div class="exercise-footer">
                            <span class="exercise-equipment">${getEquipmentText(exercise.equipment)}</span>
                            <a href="#" class="view-exercise-btn" onclick="event.stopPropagation(); viewRelatedExercise(${exercise.id})">View Details</a>
                        </div>
                    </div>
                </div>
            `;
            
            relatedContainer.appendChild(col);
        });
    } catch (error) {
        console.error('Error loading related exercises:', error);
        const relatedContainer = document.getElementById('relatedExercises');
        relatedContainer.innerHTML = '<div class="col-12 text-center text-danger">Error loading related exercises.</div>';
    }
}

// View related exercise
function viewRelatedExercise(exerciseId) {
    // Navigate to the exercise detail page
    window.location.href = `/native/exercise-detail?id=${exerciseId}`;
}

// Share exercise
function shareExercise() {
    if (navigator.share) {
        navigator.share({
            title: document.getElementById('exerciseTitle').textContent,
            text: document.getElementById('exerciseDescription').textContent,
            url: window.location.href
        });
    } else {
        // Fallback: copy to clipboard
        navigator.clipboard.writeText(window.location.href).then(() => {
            alert('Exercise link copied to clipboard');
        });
    }
}

// Add to favorites
async function addToFavorites() {
    const exercise = await getExerciseData();
    if (!exercise) return;
    
    let favorites = JSON.parse(localStorage.getItem('favoriteExercises') || '[]');
    
    if (!favorites.find(fav => fav.id === exercise.id)) {
        favorites.push(exercise);
        localStorage.setItem('favoriteExercises', JSON.stringify(favorites));
        alert('Exercise added to favorites');
    } else {
        alert('Exercise is already in favorites');
    }
}

// Print exercise
function printExercise() {
    window.print();
}

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
    loadExerciseDetail();
    
    // Add event listeners for additional functionality
    setupEventListeners();
});

// Setup event listeners
function setupEventListeners() {
    // Add keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            // Check if timer modal is open first
            const timerOverlay = document.getElementById('timerOverlay');
            if (timerOverlay && timerOverlay.style.display !== 'none') {
                // Timer modal is open, let the timer handle the escape key
                return;
            }
            // Timer modal is not open, redirect to exercises page
            // window.location.href = '/native/exercises';
        }
    });
    
    // Add scroll to top functionality
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        if (scrollTop > 300) {
            // Show back to top button if needed
        }
    });
}

// Exercise timer functionality
class ExerciseTimer {
    constructor() {
        this.isRunning = false;
        this.timeElapsed = 0;
        this.interval = null;
    }
    
    start() {
        if (!this.isRunning) {
            this.isRunning = true;
            this.interval = setInterval(() => {
                this.timeElapsed++;
                this.updateDisplay();
            }, 1000);
        }
    }
    
    pause() {
        if (this.isRunning) {
            this.isRunning = false;
            clearInterval(this.interval);
        }
    }
    
    reset() {
        this.isRunning = false;
        this.timeElapsed = 0;
        clearInterval(this.interval);
        this.updateDisplay();
    }
    
    updateDisplay() {
        const minutes = Math.floor(this.timeElapsed / 60);
        const seconds = this.timeElapsed % 60;
        const display = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        
        // Update timer display if element exists
        const timerElement = document.getElementById('exerciseTimer');
        if (timerElement) {
            timerElement.textContent = display;
        }
    }
    
    getFormattedTime() {
        const minutes = Math.floor(this.timeElapsed / 60);
        const seconds = this.timeElapsed % 60;
        return `${minutes}:${seconds.toString().padStart(2, '0')}`;
    }
}

// Global timer instance
const exerciseTimer = new ExerciseTimer();

// Timer controls
function startTimer() {
    exerciseTimer.start();
}

function pauseTimer() {
    exerciseTimer.pause();
}

function resetTimer() {
    exerciseTimer.reset();
}

// Step Timer Class for individual exercise steps
class StepTimer {
    constructor() {
        this.isRunning = false;
        this.timeRemaining = 0;
        this.totalTime = 0;
        this.interval = null;
        this.currentStep = null;
        this.exerciseId = null;
        this.stepIndex = null;
        this.audio = null;
        
        this.initializeAudio();
        this.setupEventListeners();
    }
    
    initializeAudio() {
        this.audio = document.getElementById('timerCompleteSound');
        if (!this.audio) {
            // Fallback: create audio element programmatically
            this.audio = new Audio();
            this.audio.preload = 'auto';
        }
    }
    
    setupEventListeners() {
        // Close timer overlay
        document.getElementById('closeTimerBtn').addEventListener('click', () => {
            this.closeTimer();
        });
        
        // Play/Pause button
        document.getElementById('playPauseBtn').addEventListener('click', () => {
            this.toggleTimer();
        });
        
        // Reset button
        document.getElementById('resetTimerBtn').addEventListener('click', () => {
            this.resetTimer();
        });
        
        // Close on overlay click (outside modal)
        document.getElementById('timerOverlay').addEventListener('click', (e) => {
            if (e.target === e.currentTarget) {
                this.closeTimer();
            }
        });
        
        // Keyboard shortcuts
        document.addEventListener('keydown', (e) => {
            if (document.getElementById('timerOverlay').style.display !== 'none') {
                switch(e.key) {
                    case 'Escape':
                        this.closeTimer();
                        break;
                    case ' ':
                        e.preventDefault();
                        this.toggleTimer();
                        break;
                    case 'r':
                        if (e.ctrlKey || e.metaKey) {
                            e.preventDefault();
                            this.resetTimer();
                        }
                        break;
                }
            }
        });
    }
    
    openTimer(stepData, exerciseId, stepIndex) {
        // Close any existing timer
        if (this.isRunning) {
            this.pauseTimer();
        }
        
        this.currentStep = stepData;
        this.exerciseId = exerciseId;
        this.stepIndex = stepIndex;
        this.currentStepTime = stepData.duration_seconds || 30;
        this.timeRemaining = this.currentStepTime;
        
        // Calculate total time for all remaining steps
        this.calculateTotalRemainingTime();
        
        // Update UI
        document.getElementById('timerStepTitle').textContent = stepData.title || `Step ${stepIndex + 1}`;
        
        // Build image path for timer overlay
        // Special case: If step title is "Starting Position", use the default image
        let stepImageSrc = '/native/public/assets/images/athletic-middle-age-man-doing-stomach-workouts-home.jpg';
        if (stepData.title && stepData.title.toLowerCase() === 'starting position') {
            // Always use the default image for "Starting Position" steps
            stepImageSrc = '/native/public/assets/images/athletic-middle-age-man-doing-stomach-workouts-home.jpg';
        } else if (stepData.image_path) {
            stepImageSrc = fixImagePath(stepData.image_path);
        } else if (stepData.image_name) {
            stepImageSrc = fixImagePath(stepData.image_name);
        }
        
        const timerStepImage = document.getElementById('timerStepImage');
        if (timerStepImage) {
            timerStepImage.src = stepImageSrc;
            timerStepImage.alt = stepData.title || `Step ${stepIndex + 1}`;
            timerStepImage.onerror = function() {
                console.error('Timer image failed to load:', this.src);
                this.src = '/native/public/assets/images/athletic-middle-age-man-doing-stomach-workouts-home.jpg';
                this.onerror = null;
            };
        }
        
        // Reset timer state
        this.updateDisplay();
        this.updateMainProgressBar();
        this.updatePlayButton(false);
        
        // Update progress bar display
        this.updateProgressBarDisplay();
        
        // Show overlay
        const overlay = document.getElementById('timerOverlay');
        overlay.style.display = 'flex';
        setTimeout(() => {
            overlay.classList.add('show');
        }, 10);
    }
    
    closeTimer() {
        if (this.isRunning) {
            this.pauseTimer();
        }
        
        // Update progress bar display
        this.updateProgressBarDisplay();
        
        const overlay = document.getElementById('timerOverlay');
        overlay.classList.remove('show');
        setTimeout(() => {
            overlay.style.display = 'none';
        }, 300);
    }
    
    toggleTimer() {
        if (this.isRunning) {
            this.pauseTimer();
        } else {
            this.startTimer();
        }
    }
    
    startTimer() {
        if (this.timeRemaining <= 0) {
            this.resetTimer();
        }
        
        this.isRunning = true;
        this.updatePlayButton(true);
        
        this.interval = setInterval(() => {
            this.timeRemaining--;
            this.updateDisplay();
            this.updateMainProgressBar();
            
            // Check for completion
            if (this.timeRemaining <= 0) {
                this.completeTimer();
            }
        }, 1000);
    }
    
    pauseTimer() {
        this.isRunning = false;
        clearInterval(this.interval);
        this.updatePlayButton(false);
    }
    
    resetTimer() {
        this.pauseTimer();
        this.timeRemaining = this.currentStepTime;
        this.updateDisplay();
        this.updateMainProgressBar();
        this.updatePlayButton(false);
    }
    
    completeTimer() {
        this.pauseTimer();
        this.timeRemaining = 0;
        this.updateDisplay();
        this.updateMainProgressBar();
        
        // Play completion sound
        this.playCompletionSound();
        
        // Mark step as completed
        this.markStepCompleted();
        
        // Show completion message
        this.showCompletionMessage();
        
        // Update play button to show completion
        this.updatePlayButton(false, true);
    }
    
    updateDisplay() {
        const minutes = Math.floor(this.timeRemaining / 60);
        const seconds = this.timeRemaining % 60;
        const display = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        
        const timerDisplay = document.getElementById('timerDisplay');
        timerDisplay.textContent = display;
        
        // Add warning/danger classes based on time remaining
        timerDisplay.classList.remove('warning', 'danger');
        if (this.timeRemaining <= 10 && this.timeRemaining > 5) {
            timerDisplay.classList.add('warning');
        } else if (this.timeRemaining <= 5) {
            timerDisplay.classList.add('danger');
        }
    }
    
    calculateTotalRemainingTime() {
        // Get all steps for this exercise
        const stepCards = document.querySelectorAll('.step-card');
        let totalTime = 0;
        let completedSteps = 0;
        
        stepCards.forEach((card, index) => {
            const durationBadge = card.querySelector('.duration-badge');
            if (durationBadge) {
                const durationText = durationBadge.textContent;
                // Extract duration from text like "⏰ 30s" or "⏰ 1m 30s"
                const durationMatch = durationText.match(/(\d+)m?\s*(\d+)?s?/);
                if (durationMatch) {
                    let stepDuration = 0;
                    if (durationMatch[1]) {
                        stepDuration += parseInt(durationMatch[1]) * 60; // minutes to seconds
                    }
                    if (durationMatch[2]) {
                        stepDuration += parseInt(durationMatch[2]); // seconds
                    }
                    
                    // Only count steps that haven't been completed yet
                    const isCompleted = stepTimer.isStepCompleted(this.exerciseId, index);
                    if (!isCompleted) {
                        totalTime += stepDuration;
                    } else {
                        completedSteps++;
                    }
                }
            }
        });
        
        this.totalRemainingTime = totalTime;
        this.totalSteps = stepCards.length;
        this.completedSteps = completedSteps;
        this.currentStepProgress = this.currentStepTime;
    }
    
    updateMainProgressBar() {
        const progressBar = document.getElementById('mainProgressBar');
        const timeRemaining = document.getElementById('timerTimeRemaining');
        const totalTimeRemaining = document.getElementById('totalTimeRemaining');
        const stepProgress = document.getElementById('stepProgress');
        
        // Calculate progress based on total remaining time
        const currentStepElapsed = this.currentStepTime - this.timeRemaining;
        const totalElapsed = currentStepElapsed;
        const percentage = (totalElapsed / this.totalRemainingTime) * 100;
        
        if (progressBar) {
            progressBar.style.width = `${Math.max(0, Math.min(100, percentage))}%`;
        }
        
        if (timeRemaining) {
            const minutes = Math.floor(this.timeRemaining / 60);
            const seconds = this.timeRemaining % 60;
            const display = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            timeRemaining.textContent = display;
        }
        
        if (totalTimeRemaining) {
            const totalMinutes = Math.floor(this.totalRemainingTime / 60);
            const totalSeconds = this.totalRemainingTime % 60;
            const totalDisplay = `${totalMinutes.toString().padStart(2, '0')}:${totalSeconds.toString().padStart(2, '0')}`;
            totalTimeRemaining.textContent = `Total: ${totalDisplay}`;
        }
        
        if (stepProgress) {
            stepProgress.textContent = `Step ${this.stepIndex + 1} of ${this.totalSteps}`;
        }
    }
    
    initializeProgressBar(exerciseId, steps) {
        this.exerciseId = exerciseId;
        this.allSteps = steps;
        
        // Calculate total time for all steps
        let totalTime = 0;
        let completedSteps = 0;
        
        steps.forEach((step, index) => {
            const duration = step.duration_seconds || 30;
            const isCompleted = this.isStepCompleted(exerciseId, index);
            
            if (!isCompleted) {
                totalTime += duration;
            } else {
                completedSteps++;
            }
        });
        
        this.totalRemainingTime = totalTime;
        this.totalSteps = steps.length;
        this.completedSteps = completedSteps;
        
        // Update the progress bar display
        this.updateProgressBarDisplay();
    }
    
    updateProgressBarDisplay() {
        const currentStepName = document.getElementById('currentStepName');
        const stepProgress = document.getElementById('stepProgress');
        const totalTimeRemaining = document.getElementById('totalTimeRemaining');
        const progressBar = document.getElementById('mainProgressBar');
        
        if (currentStepName) {
            if (this.isRunning && this.currentStep) {
                currentStepName.textContent = this.currentStep.title || `Step ${this.stepIndex + 1}`;
            } else {
                currentStepName.textContent = 'Exercise Progress';
            }
        }
        
        if (stepProgress) {
            if (this.isRunning) {
                stepProgress.textContent = `Step ${this.stepIndex + 1} of ${this.totalSteps}`;
            } else {
                stepProgress.textContent = `${this.completedSteps} of ${this.totalSteps} steps completed`;
            }
        }
        
        if (totalTimeRemaining) {
            const totalMinutes = Math.floor(this.totalRemainingTime / 60);
            const totalSeconds = this.totalRemainingTime % 60;
            const totalDisplay = `${totalMinutes.toString().padStart(2, '0')}:${totalSeconds.toString().padStart(2, '0')}`;
            totalTimeRemaining.textContent = `Total: ${totalDisplay}`;
        }
        
        if (progressBar) {
            const completionPercentage = (this.completedSteps / this.totalSteps) * 100;
            progressBar.style.width = `${completionPercentage}%`;
        }
    }
    
    // Debug function to test progress bar (can be called from console)
    testProgressBar() {
        console.log('Testing progress bar...');
        const testStep = {
            title: 'Test Step',
            duration_seconds: 10,
            image_path: '/native/public/assets/images/default-step.jpg'
        };
        
        this.openTimer(testStep, 'test', 0);
        this.startTimer();
        
        console.log('Progress bar should now be visible with 10-second countdown');
    }
    
    updatePlayButton(isRunning, isCompleted = false) {
        const playBtn = document.getElementById('playPauseBtn');
        const icon = playBtn.querySelector('i');
        
        if (isCompleted) {
            icon.className = 'fas fa-check';
            playBtn.classList.add('completed');
        } else if (isRunning) {
            icon.className = 'fas fa-pause';
            playBtn.classList.add('paused');
        } else {
            icon.className = 'fas fa-play';
            playBtn.classList.remove('paused', 'completed');
        }
    }
    
    playCompletionSound() {
        try {
            this.audio.currentTime = 0;
            this.audio.play().catch(e => {
                console.log('Audio playback failed:', e);
                // Fallback: use Web Audio API for a simple beep
                this.playBeepSound();
            });
        } catch (e) {
            console.log('Audio not available:', e);
            this.playBeepSound();
        }
    }
    
    playBeepSound() {
        try {
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
            oscillator.type = 'sine';
            
            gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
            
            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.5);
        } catch (e) {
            console.log('Web Audio API not available:', e);
        }
    }
    
    markStepCompleted() {
        if (this.exerciseId && this.stepIndex !== null) {
            const completionKey = `${this.exerciseId}-step-${this.stepIndex}`;
            localStorage.setItem(completionKey, 'completed');
            
            // Update the step card to show completion immediately
            this.updateStepCardCompletion();
            
            // Update progress bar display
            this.updateProgressBarDisplay();
        }
    }
    
    updateStepCardCompletion() {
        // Find the step card for this step
        const stepCards = document.querySelectorAll('.step-card');
        if (stepCards[this.stepIndex]) {
            const stepCard = stepCards[this.stepIndex];
            
            // Add completed class
            stepCard.classList.add('completed');
            
            // Add completion badge if it doesn't exist
            if (!stepCard.querySelector('.completion-badge')) {
                const completionBadge = document.createElement('div');
                completionBadge.className = 'completion-badge';
                completionBadge.textContent = '✓';
                stepCard.appendChild(completionBadge);
            }
        }
    }
    
    showCompletionMessage() {
        const instruction = document.querySelector('.timer-instruction');
        instruction.textContent = 'Step completed! Great job!';
        instruction.style.color = '#4caf50';
        instruction.style.fontWeight = 'bold';
        
        // Reset message after 3 seconds
        setTimeout(() => {
            instruction.textContent = 'Click play to start the timer for this step';
            instruction.style.color = '#666';
            instruction.style.fontWeight = 'normal';
        }, 3000);
    }
    
    isStepCompleted(exerciseId, stepIndex) {
        const completionKey = `${exerciseId}-step-${stepIndex}`;
        return localStorage.getItem(completionKey) === 'completed';
    }
}

// Global step timer instance
const stepTimer = new StepTimer();
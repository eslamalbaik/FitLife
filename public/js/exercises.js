// Exercise API functions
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

async function fetchExerciseDetail(exerciseId) {
    try {
        const response = await fetch(`/native/api/exercise/detail?id=${exerciseId}`);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const exercise = await response.json();
        return exercise;
    } catch (error) {
        console.error('Error fetching exercise detail:', error);
        return null;
    }
}

// DOM Elements
const exerciseNavItems = document.querySelectorAll('.exercise-nav-item');
const exerciseCategories = document.querySelectorAll('.exercise-category');

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
    displayExercisesByCategory();
    setupEventListeners();
});

// Display exercises by category
async function displayExercisesByCategory() {
    const categories = ['cardio', 'strength', 'flexibility', 'core', 'upper-body', 'lower-body'];
    
    // Show loading state
    categories.forEach(category => {
        const categoryContainer = document.getElementById(`${category}-exercises`);
        if (categoryContainer) {
            categoryContainer.innerHTML = '<div class="text-center"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>';
        }
    });
    
    // Fetch exercises for each category
    for (const category of categories) {
        try {
            const categoryExercises = await fetchExercisesByCategory(category);
            const categoryContainer = document.getElementById(`${category}-exercises`);
            
            if (categoryContainer) {
                categoryContainer.innerHTML = '';
                
                if (categoryExercises.length === 0) {
                    categoryContainer.innerHTML = '<div class="text-center text-muted">No exercises found for this category.</div>';
                } else {
            categoryExercises.forEach(exercise => {
                const exerciseCard = createExerciseCard(exercise);
                categoryContainer.appendChild(exerciseCard);
            });
        }
            }
        } catch (error) {
            console.error(`Error loading ${category} exercises:`, error);
            const categoryContainer = document.getElementById(`${category}-exercises`);
            if (categoryContainer) {
                categoryContainer.innerHTML = '<div class="text-center text-danger">Error loading exercises. Please try again.</div>';
            }
        }
    }
}

// Create exercise card element
function createExerciseCard(exercise) {
    const card = document.createElement('div');
    card.className = 'exercise-card';
    card.onclick = () => viewExerciseDetail(exercise.id);
    
    const difficultyClass = `difficulty-${exercise.difficulty}`;
    const difficultyText = getDifficultyText(exercise.difficulty);
    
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
    
    // Handle image path - use exercise.image directly as it's already built by the API
    let imageSrc = fixImagePath(exercise.image);
    
    card.innerHTML = `
        <img src="${imageSrc}" alt="${exercise.name}" class="exercise-image" onerror="console.error('Exercise image failed:', this.src); this.src='/native/public/assets/images/athletic-middle-age-man-doing-stomach-workouts-home.jpg'; this.onerror=null;">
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
                <a href="/native/exercise-detail?id=${exercise.id}" class="view-exercise-btn" onclick="event.stopPropagation(); viewExerciseDetail(${exercise.id})">View Details</a>
            </div>
        </div>
    `;
    
    return card;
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
    const equipmentMap = {
        'bodyweight': 'Bodyweight',
        'dumbbells': 'Dumbbells',
        'barbell': 'Barbell',
        'resistance-band': 'Resistance Band',
        'kettlebell': 'Kettlebell',
        'jump-rope': 'Jump Rope',
        'pull-up-bar': 'Pull-up Bar'
    };
    return equipmentMap[equipment] || equipment;
}

// Setup event listeners
function setupEventListeners() {
    // Exercise navigation items
    exerciseNavItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all items
            exerciseNavItems.forEach(navItem => navItem.classList.remove('active'));
            
            // Add active class to clicked item
            this.classList.add('active');
            
            // Scroll to category if it's a category link
            const category = this.dataset.category;
            if (category) {
                const targetSection = document.getElementById(category);
                if (targetSection) {
                    targetSection.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });
}

// Smooth scroll to sections
function scrollToSection(sectionId) {
    const section = document.getElementById(sectionId);
    if (section) {
        section.scrollIntoView({ behavior: 'smooth' });
    }
}

// View exercise detail
async function viewExerciseDetail(exerciseId) {
    try {
        // Fetch exercise detail from API
        const exercise = await fetchExerciseDetail(exerciseId);
    if (exercise) {
        // Store exercise data in sessionStorage for the detail page
        sessionStorage.setItem('selectedExercise', JSON.stringify(exercise));
        // Navigate to exercise detail page
        window.location.href = `/native/exercise-detail?id=${exerciseId}`;
        } else {
            console.error('Exercise not found');
            alert('Exercise not found. Please try again.');
        }
    } catch (error) {
        console.error('Error fetching exercise detail:', error);
        alert('Error loading exercise details. Please try again.');
    }
}

// Search functionality
async function searchExercises(searchTerm) {
    try {
        // Fetch all exercises and filter client-side
        const allExercises = await fetchExercisesByCategory();
        const filteredExercises = allExercises.filter(exercise => 
        exercise.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
        exercise.description.toLowerCase().includes(searchTerm.toLowerCase()) ||
        exercise.muscles.some(muscle => muscle.toLowerCase().includes(searchTerm.toLowerCase()))
    );
    
    // Display search results in a temporary container
    // This would need to be implemented based on your search UI
    console.log('Search results:', filteredExercises);
        return filteredExercises;
    } catch (error) {
        console.error('Error searching exercises:', error);
        return [];
    }
}

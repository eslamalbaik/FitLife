// Diet Plan Loader - Dynamic content loading for diet plan pages

// Get diet type from URL path
function getDietTypeFromUrl() {
    const path = window.location.pathname;
    if (path.includes('vegan-plans')) return 'vegan';
    if (path.includes('keto-plans')) return 'keto';
    if (path.includes('mediterranean-plans')) return 'mediterranean';
    if (path.includes('low-carb-plans')) return 'low-carb';
    return 'vegan'; // default fallback
}

// Fetch diet plan data from API
async function fetchDietPlanData(dietType) {
    try {
        const apiUrl = `/native/api/diet-plan?type=${encodeURIComponent(dietType)}`;
        console.log('Fetching diet plan data from:', apiUrl);
        
        const response = await fetch(apiUrl);
        
        if (!response.ok) {
            const errorData = await response.json().catch(() => ({}));
            const errorMessage = errorData.error || `HTTP error! status: ${response.status}`;
            console.error('API Error:', errorMessage);
            throw new Error(errorMessage);
        }
        
        const data = await response.json();
        console.log('Diet plan data received:', data);
        console.log('Data keys:', Object.keys(data));
        console.log('Diet Type:', data.diet_type);
        console.log('Allowed foods count:', data.allowed_foods?.length || 0, data.allowed_foods);
        console.log('Avoid foods count:', data.avoid_foods?.length || 0, data.avoid_foods);
        console.log('Meal plan count:', data.meal_plan?.length || 0);
        console.log('Recipes count:', data.recipes?.length || 0);
        console.log('Tips count:', data.tips?.length || 0);
        
        // Check if response contains error
        if (data.error) {
            console.error('API returned error:', data.error);
            throw new Error(data.error);
        }
        
        // Validate that we have at least basic data
        if (!data.id || !data.diet_type) {
            console.warn('Diet plan data missing required fields:', data);
        }
        
        return data;
    } catch (error) {
        console.error('Error fetching diet plan data:', error);
        console.error('Error details:', {
            message: error.message,
            stack: error.stack
        });
        return null;
    }
}

// Populate hero section
function populateHeroSection(dietData) {
    const titleElement = document.getElementById('dietTitle');
    const subtitleElement = document.getElementById('dietSubtitle');
    
    if (titleElement) {
        titleElement.textContent = dietData.hero_title || 'Diet Plan';
    }
    
    if (subtitleElement) {
        subtitleElement.textContent = dietData.hero_subtitle || 'A healthy and balanced diet plan';
    }
}

// Populate overview section
function populateOverviewSection(dietData) {
    const overviewTitleElement = document.getElementById('overviewTitle');
    const overviewCardTitleElement = document.getElementById('overviewCardTitle');
    const overviewTextElement = document.getElementById('overviewText');
    
    if (overviewTitleElement) {
        overviewTitleElement.textContent = dietData.overview_title || 'About the Diet';
    }
    
    if (overviewCardTitleElement) {
        overviewCardTitleElement.textContent = dietData.overview_title || 'Diet Overview';
    }
    
    if (overviewTextElement) {
        overviewTextElement.textContent = dietData.overview_text || 'Diet information will be loaded here.';
    }
}

// Populate features section
function populateFeaturesSection(dietData) {
    const featuresContainer = document.getElementById('featuresContainer');
    if (!featuresContainer) return;
    
    featuresContainer.innerHTML = '';
    
    if (!dietData.features || dietData.features.length === 0) {
        featuresContainer.innerHTML = '<div class="col-12 text-center text-muted">No features available for this diet.</div>';
        return;
    }
    
    // Default feature icons
    const featureIcons = [
        'assets/images/eco-friendly-sign.jpg',
        'assets/images/heart-cardiac-career-billboard-rate.jpg',
        'assets/images/weight-scale_10895924.png',
        'assets/images/chalkboard-drawing-head-arrows.jpg'
    ];
    
    dietData.features.forEach((feature, index) => {
        const col = document.createElement('div');
        col.className = 'col-lg-3 col-md-6 mb-4';
        
        const iconIndex = index % featureIcons.length;
        const iconSrc = featureIcons[iconIndex];
        
        col.innerHTML = `
            <div class="tip-card text-center">
                <div class="tip-icon">
                    <img src="${iconSrc}" alt="Feature" width="50" height="50">
                </div>
                <h4>${feature}</h4>
                <p>Benefit of this diet plan</p>
            </div>
        `;
        
        featuresContainer.appendChild(col);
    });
}

// Populate foods section
function populateFoodsSection(dietData) {
    console.log('Populating foods section...', {
        allowed_foods: dietData.allowed_foods,
        avoid_foods: dietData.avoid_foods
    });
    
    const allowedFoodsList = document.getElementById('allowedFoodsList');
    const avoidFoodsList = document.getElementById('avoidFoodsList');
    
    if (allowedFoodsList) {
        allowedFoodsList.innerHTML = '';
        if (dietData.allowed_foods && dietData.allowed_foods.length > 0) {
            console.log('Adding', dietData.allowed_foods.length, 'allowed foods');
            dietData.allowed_foods.forEach(food => {
                const li = document.createElement('li');
                li.textContent = food;
                allowedFoodsList.appendChild(li);
            });
        } else {
            console.warn('No allowed foods found');
            allowedFoodsList.innerHTML = '<li>No specific foods listed</li>';
        }
    } else {
        console.error('allowedFoodsList element not found');
    }
    
    if (avoidFoodsList) {
        avoidFoodsList.innerHTML = '';
        if (dietData.avoid_foods && dietData.avoid_foods.length > 0) {
            console.log('Adding', dietData.avoid_foods.length, 'avoid foods');
            dietData.avoid_foods.forEach(food => {
                const li = document.createElement('li');
                li.textContent = food;
                avoidFoodsList.appendChild(li);
            });
        } else {
            console.warn('No avoid foods found');
            avoidFoodsList.innerHTML = '<li>No specific restrictions listed</li>';
        }
    } else {
        console.error('avoidFoodsList element not found');
    }
}

// Populate meal plan section
function populateMealPlanSection(dietData) {
    console.log('Populating meal plan section...', dietData.meal_plan);
    
    const mealPlanGrid = document.getElementById('mealPlanGrid');
    if (!mealPlanGrid) {
        console.error('mealPlanGrid element not found');
        return;
    }
    
    mealPlanGrid.innerHTML = '';
    
    if (!dietData.meal_plan || dietData.meal_plan.length === 0) {
        console.warn('No meal plan data found');
        mealPlanGrid.innerHTML = '<div class="col-12 text-center text-muted">No meal plan available for this diet.</div>';
        return;
    }
    
    console.log('Adding', dietData.meal_plan.length, 'days of meal plans');
    dietData.meal_plan.forEach(day => {
        const dayDiv = document.createElement('div');
        dayDiv.className = 'meal-day';
        
        const dayName = day.day_of_week.charAt(0).toUpperCase() + day.day_of_week.slice(1);
        
        dayDiv.innerHTML = `
            <h4>${dayName}</h4>
            <div class="meal-time">
                <h5>Breakfast</h5>
                <p>${day.breakfast || 'Not specified'}</p>
            </div>
            <div class="meal-time">
                <h5>Lunch</h5>
                <p>${day.lunch || 'Not specified'}</p>
            </div>
            <div class="meal-time">
                <h5>Dinner</h5>
                <p>${day.dinner || 'Not specified'}</p>
            </div>
        `;
        
        mealPlanGrid.appendChild(dayDiv);
    });
}

// Populate recipes section
function populateRecipesSection(dietData) {
    console.log('Populating recipes section...', dietData.recipes);
    
    const recipesContainer = document.getElementById('recipesContainer');
    if (!recipesContainer) {
        console.error('recipesContainer element not found');
        return;
    }
    
    recipesContainer.innerHTML = '';
    
    if (!dietData.recipes || dietData.recipes.length === 0) {
        console.warn('No recipes data found');
        recipesContainer.innerHTML = '<div class="col-12 text-center text-muted">No recipes available for this diet.</div>';
        return;
    }
    
    console.log('Adding', dietData.recipes.length, 'recipes');
    dietData.recipes.forEach(recipe => {
        const recipeCard = document.createElement('div');
        recipeCard.className = 'recipe-card';
        
        let imageSrc = "";
         
        imageSrc = recipe.image_name ? 
            (recipe.image_name.startsWith('uploads/') ? `/${recipe.image_name}` : `assets/images/${recipe.image_name}`) :
            'assets/images/default-recipe.jpg';
        
        const ingredients = recipe.ingredients ? recipe.ingredients.split('\n').filter(Boolean) : [];
        
        recipeCard.innerHTML = `
            <img src="/native/public${imageSrc}" alt="${recipe.title}" class="recipe-image">
            <div class="recipe-content">
                <h3>${recipe.title || 'Untitled Recipe'}</h3>
                <div class="recipe-meta">
                    <span>${recipe.time_minutes || 15} minutes</span>
                    <span>${recipe.servings || 2} people</span>
                </div>
                <p class="recipe-description">A healthy and nutritious recipe</p>
                <div class="recipe-ingredients">
                    <h5>Ingredients:</h5>
                    <ul>
                        ${ingredients.map(ingredient => `<li>${ingredient}</li>`).join('')}
                    </ul>
                </div>
            </div>
        `;
        
        recipesContainer.appendChild(recipeCard);
    });
}

// Populate tips section
function populateTipsSection(dietData) {
    console.log('Populating tips section...', dietData.tips);
    
    const tipsContainer = document.getElementById('tipsContainer');
    if (!tipsContainer) {
        console.error('tipsContainer element not found');
        return;
    }
    
    tipsContainer.innerHTML = '';
    
    if (!dietData.tips || dietData.tips.length === 0) {
        console.warn('No tips data found');
        tipsContainer.innerHTML = '<div class="col-12 text-center text-muted">No tips available for this diet.</div>';
        return;
    }
    
    console.log('Adding', dietData.tips.length, 'tips');
    dietData.tips.forEach(tip => {
        const tipCard = document.createElement('div');
        tipCard.className = 'tip-card';
        
        // Generate a title based on tip content
        const tipTitle = getTipTitle(tip);
        
        tipCard.innerHTML = `
            <h4>${tipTitle}</h4>
            <p>${tip}</p>
        `;
        
        tipsContainer.appendChild(tipCard);
    });
}

// Generate appropriate title for tip based on content
function getTipTitle(tip) {
    const tipLower = tip.toLowerCase();
    
    // Common tip patterns and their titles
    if (tipLower.includes('water') || tipLower.includes('hydrat')) {
        return 'Stay Hydrated';
    } else if (tipLower.includes('nut') || tipLower.includes('seed')) {
        return 'Nuts and Seeds';
    } else if (tipLower.includes('track') || tipLower.includes('monitor')) {
        return 'Track Nutrients';
    } else if (tipLower.includes('plan') || tipLower.includes('prep')) {
        return 'Meal Planning';
    } else if (tipLower.includes('doctor') || tipLower.includes('consult')) {
        return 'Consult a Doctor';
    } else if (tipLower.includes('exercise') || tipLower.includes('workout')) {
        return 'Exercise';
    } else if (tipLower.includes('sleep') || tipLower.includes('rest')) {
        return 'Rest & Sleep';
    } else {
        // Default titles for generic tips
        const defaultTitles = ['Diet Tip', 'Important Note', 'Key Point', 'Helpful Hint', 'Pro Tip'];
        return defaultTitles[Math.floor(Math.random() * defaultTitles.length)];
    }
}

// Main function to load and populate diet plan data
async function loadDietPlanData() {
    console.log('Loading diet plan data...');
    
    const dietType = getDietTypeFromUrl();
    console.log('Diet type:', dietType);
    
    const dietData = await fetchDietPlanData(dietType);
    
    if (!dietData) {
        console.error('Failed to load diet plan data');
        // Show error message
        const titleElement = document.getElementById('dietTitle');
        const subtitleElement = document.getElementById('dietSubtitle');
        
        if (titleElement) titleElement.textContent = 'Error Loading Diet Plan';
        if (subtitleElement) subtitleElement.textContent = 'Unable to load diet information. Please try again later.';
        return;
    }
    
    // Debug: Log data structure
    console.log('Diet plan data structure:', {
        features: dietData.features?.length || 0,
        allowed_foods: dietData.allowed_foods?.length || 0,
        avoid_foods: dietData.avoid_foods?.length || 0,
        meal_plan: dietData.meal_plan?.length || 0,
        recipes: dietData.recipes?.length || 0,
        tips: dietData.tips?.length || 0
    });
    
    // Populate all sections
    populateHeroSection(dietData);
    populateOverviewSection(dietData);
    populateFeaturesSection(dietData);
    populateFoodsSection(dietData);
    populateMealPlanSection(dietData);
    populateRecipesSection(dietData);
    populateTipsSection(dietData);
    
    console.log('Diet plan data loaded successfully');
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    loadDietPlanData();
});

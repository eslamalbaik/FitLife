/**
 * AdminDashboard.js - Organized admin functionality module
 * Handles diet management, exercise management, and user management
 */

// Utility functions
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

const DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

function splitLines(v) { 
return (v || '').split(/\r?\n/).map(x => x.trim()).filter(Boolean); 
}

function show(message, type = 'success') {
const el = document.createElement('div'); 
el.className = `alert alert-${type}`; 
el.style.position = 'fixed'; 
el.style.left = '16px'; 
el.style.bottom = '16px'; 
el.style.zIndex = '9999'; 
el.textContent = message; 
document.body.appendChild(el); 
setTimeout(() => el.remove(), 2200);
}

function handleStepImageChange(input) {
    const card = input.closest('[data-step]');
    if (!card) return;
    
    const file = input.files && input.files[0];
    if (!file) {
        // Remove preview if file is cleared
        const preview = card.querySelector('.current-image-preview');
        if (preview) {
            preview.remove();
        }
        // Update label
        const label = input.previousElementSibling;
        if (label && label.tagName === 'LABEL') {
            label.textContent = 'Image File (Optional - will use Media image if empty)';
        }
        return;
    }
    
    const reader = new FileReader();
    reader.onload = function(e) {
        // Remove old preview if exists
        let previewDiv = card.querySelector('.current-image-preview');
        if (!previewDiv) {
            previewDiv = document.createElement('div');
            previewDiv.className = 'col-12 current-image-preview';
            const imageInputContainer = input.parentElement;
            imageInputContainer.insertBefore(previewDiv, input);
        }
        
        previewDiv.innerHTML = `
            <label class="form-label">Current Image</label>
            <div class="text-center">
                <img src="${e.target.result}" alt="Step image" style="max-width: 100%; max-height: 100px; object-fit: cover; border-radius: 4px;">
            </div>
        `;
        
        // Update label
        const label = input.previousElementSibling;
        if (label && label.tagName === 'LABEL') {
            label.textContent = 'Replace Image';
        }
        
        // Update data attribute
        card.setAttribute('data-existing-image', file.name);
    };
    reader.readAsDataURL(file);
}

// API Helper
class AdminAPI {
static async request(url, options = {}) {
    try {
        console.log(`API Request: /native/api/admin/${url}`);
        const response = await fetch(`/native/api/admin/${url}`, {
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            },
            credentials: 'same-origin',
            ...options
        });
        
        console.log(`API Response status: ${response.status}`);
        
        if (!response.ok) {
            const errorText = await response.text();
            console.error('API Error Response:', errorText);
            throw new Error(`HTTP error! status: ${response.status}, message: ${errorText}`);
        }
        
        const data = await response.json();
        console.log("API Response data:", data);
        
        // Check if response contains error
        if (data && data.error) {
            throw new Error(data.error);
        }
        
        return data;
    } catch (error) {
        console.error('API request failed:', error);
        console.error('Request URL:', `/native/api/admin/${url}`);
        throw error;
    }
}

static async getDietData(dietType) {
    return this.request(`diet?type=${encodeURIComponent(dietType)}`);
}

static async getAllDietsForTable() {
    return await this.request('diets/table');
}

static async createDiet(data, files = {}) {
    if (Object.keys(files).length > 0) {
        // Use FormData for file uploads
        const formData = new FormData();
        
        // Add JSON data as form field
        formData.append('data', JSON.stringify(data));
        
        // Add files
        Object.keys(files).forEach(key => {
            if (files[key]) {
                formData.append(key, files[key]);
            }
        });
        
        return await this.request('diet/create', {
            method: 'POST',
            body: formData,
            headers: {} // Remove Content-Type header to let browser set it for FormData
        });
    } else {
        // Use JSON for non-file requests
        return await this.request('diet/create', {
            method: 'POST',
            body: JSON.stringify(data)
        });
    }
}

static async updateDiet(data, files = {}) {
    if (Object.keys(files).length > 0) {
        // Use FormData for file uploads
        const formData = new FormData();
        
        // Add JSON data as form field
        formData.append('data', JSON.stringify(data));
        
        // Add files
        Object.keys(files).forEach(key => {
            if (files[key]) {
                formData.append(key, files[key]);
            }
        });
        
        return this.request('diet/update', {
            method: 'POST',
            body: formData,
            headers: {} // Remove Content-Type header to let browser set it for FormData
        });
    } else {
        // Use JSON for non-file requests
        return this.request('diet/update', {
            method: 'POST',
            body: JSON.stringify(data)
        });
    }
}

static async getExerciseData(exerciseType) {
    return this.request(`exercise?type=${encodeURIComponent(exerciseType)}`);
}

static async getAllExercises() {
    return await this.request('exercises');
}

static async getAllExercisesForTable() {
    return await this.request('exercises/table');
}

static async createExercise(data, files = {}) {
    if (Object.keys(files).length > 0) {
        // Use FormData for file uploads
        const formData = new FormData();
        
        // Add JSON data as form field
        formData.append('data', JSON.stringify(data));
        
        // Add files
        Object.keys(files).forEach(key => {
            if (files[key]) {
                formData.append(key, files[key]);
            }
        });
        
        return await this.request('exercise/create', {
            method: 'POST',
            body: formData,
            headers: {} // Remove Content-Type header to let browser set it for FormData
        });
    } else {
        // Use JSON for non-file requests
        return await this.request('exercise/create', {
            method: 'POST',
            body: JSON.stringify(data)
        });
    }
}

static async updateExercise(data, files = {}) {
    if (Object.keys(files).length > 0) {
        // Use FormData for file uploads
        const formData = new FormData();
        
        // Add JSON data as form field
        formData.append('data', JSON.stringify(data));
        
        // Add files
        Object.keys(files).forEach(key => {
            if (files[key]) {
                formData.append(key, files[key]);
            }
        });
        
        return await this.request('exercise/update', {
            method: 'POST',
            body: formData,
            headers: {} // Remove Content-Type header to let browser set it for FormData
        });
    } else {
        // Use JSON for non-file requests
        return await this.request('exercise/update', {
            method: 'POST',
            body: JSON.stringify(data)
        });
    }
}

static async getUsers() {
    return this.request('users');
}

static async saveUser(data) {
    console.log("Data", data);
    return this.request('users/save', {
        method: 'POST',
        body: JSON.stringify(data)
    });
}

static async deleteUser(id) {
    return this.request(`users?id=${encodeURIComponent(id)}`, {
        method: 'DELETE'
    });
}

static async deleteExercise(exerciseType) {
    return this.request(`exercise?type=${encodeURIComponent(exerciseType)}`, {
        method: 'DELETE'
    });
}

static async deleteDiet(dietType) {
    return this.request(`diet?type=${encodeURIComponent(dietType)}`, {
        method: 'DELETE'
    });
}
}

// Diet Management Module
class DietManager {
constructor() {
    this.currentDiet = null;
    this.init();
}

init() {
    this.buildWeekPlanUI();
    this.attachEventListeners();
    this.loadDietsTable();
    this.loadDietData();
}

buildWeekPlanUI() {
    const container = $('#week-plan');
    if (!container) return;
    
    container.innerHTML = DAYS.map(day => `
        <div class="col-12 col-md-6 col-lg-4">
            <div class="border rounded p-2 h-100">
                <h6 class="mb-2">${day}</h6>
                <label class="form-label">Breakfast</label>
                <input type="text" class="form-control mb-2" data-day="${day}" data-meal="breakfast">
                <label class="form-label">Lunch</label>
                <input type="text" class="form-control mb-2" data-day="${day}" data-meal="lunch">
                <label class="form-label">Dinner</label>
                <input type="text" class="form-control" data-day="${day}" data-meal="dinner">
            </div>
        </div>
    `).join('');
}

attachEventListeners() {
    // Diet selector change
    $('#diet-select')?.addEventListener('change', (e) => {
        this.loadDietData(e.target.value);
    });

    // Add new diet button
    $('#btn-add-new-diet')?.addEventListener('click', () => {
        this.showNewDietForm();
    });

    // Update diet button
    $('#btn-update-diet')?.addEventListener('click', () => {
        this.updateDiet();
    });

    // Create diet button (when in create mode)
    $('#btn-create-diet')?.addEventListener('click', () => {
        this.createDiet();
    });

    // Dynamic list buttons
    $('#btn-add-feature')?.addEventListener('click', () => this.addListItem('features-list', 'Feature'));
    $('#btn-add-allowed')?.addEventListener('click', () => this.addListItem('allowed-list', 'Food'));
    $('#btn-add-avoid')?.addEventListener('click', () => this.addListItem('avoid-list', 'Food'));
    $('#btn-add-tip')?.addEventListener('click', () => this.addListItem('tips-list', 'Tip'));
    $('#btn-add-recipe')?.addEventListener('click', () => this.addRecipeCard());

    // Remove buttons
    document.addEventListener('click', (e) => {
        if (e.target.matches('[data-action="remove"]')) {
            const row = e.target.closest('[data-item-id]');
            if (row) row.remove();
        }
    });

    $('#recipes-list')?.addEventListener('click', (e) => {
        if (e.target.matches('[data-action="remove"]')) {
            e.target.closest('[data-recipe]').remove();
        }
    });
}

async loadDietData(dietType = null) {
    try {
        const selectedDiet = dietType || $('#diet-select')?.value;
        if (!selectedDiet) return;

        const data = await AdminAPI.getDietData(selectedDiet);
        this.populateDietForm(data);
        this.currentDiet = selectedDiet;
    } catch (error) {
        console.error('Failed to load diet data:', error);
        show('Failed to load diet data', 'danger');
    }
}

populateDietForm(data) {
    if (!data) return;

    // Hero section
    $('#hero-title').value = data.hero_title || '';
    $('#hero-subtitle').value = data.hero_subtitle || '';

    // Overview section
    $('#overview-title').value = data.overview_title || '';
    $('#overview-text').value = data.overview_text || '';

    // Features
    this.populateList('features-list', JSON.parse(data.overview_features || '[]'));

    // Foods
    this.populateList('allowed-list', JSON.parse(data.allowed_foods || '[]'));
    this.populateList('avoid-list', JSON.parse(data.avoid_foods || '[]'));

    // Weekly plan
    const weekPlan = JSON.parse(data.weekly_plan || '{}');
    DAYS.forEach(day => {
        const dayData = weekPlan[day.toLowerCase()] || {};
        $(`[data-day="${day}"][data-meal="breakfast"]`).value = dayData.breakfast || '';
        $(`[data-day="${day}"][data-meal="lunch"]`).value = dayData.lunch || '';
        $(`[data-day="${day}"][data-meal="dinner"]`).value = dayData.dinner || '';
    });

    // Recipes
    this.populateRecipes(JSON.parse(data.recipes || '[]'));

    // Tips
    this.populateList('tips-list', JSON.parse(data.tips || '[]'));
}

populateList(containerId, items) {
    const container = document.getElementById(containerId);
    if (!container) return;

    container.innerHTML = '';
    items.forEach(item => {
        this.addListItem(containerId, '', item);
    });
}

populateRecipes(recipes) {
    const container = $('#recipes-list');
    if (!container) return;

    container.innerHTML = '';
    recipes.forEach(recipe => {
        // Handle both array and object formats for ingredients
        const ingredients = recipe.ingredients ? 
            (Array.isArray(recipe.ingredients) ? recipe.ingredients : recipe.ingredients.split('\n').filter(Boolean)) : 
            [];
        
        this.addRecipeCard({
            title: recipe.title || '',
            time: recipe.time_minutes || 15,
            servings: recipe.servings || 2,
            image_name: recipe.image_name || '',
            ingredients: ingredients
        });
    });
}

addListItem(containerId, placeholder = 'Item', value = '') {
    const id = Date.now().toString(36) + Math.random().toString(36).slice(2);
    const container = document.getElementById(containerId);
    if (!container) return;

    const wrapper = document.createElement('div');
    wrapper.className = 'input-group';
    wrapper.setAttribute('data-item-id', id);
    wrapper.innerHTML = `
        <span class="input-group-text">${placeholder}</span>
        <input type="text" class="form-control" value="${value}" />
        <button class="btn btn-outline-danger" type="button" data-action="remove">Remove</button>
    `;
    container.appendChild(wrapper);
}

addRecipeCard(recipe = {}) {
    const i = Date.now().toString(36);
    const container = $('#recipes-list');
    if (!container) return;

    const existingImageName = recipe.image_name || '';
    const existingImageSrc = existingImageName ? 
        (existingImageName.startsWith('uploads/') ? `/native/public/${existingImageName}` : `/native/public/assets/images/${existingImageName}`) : 
        '';

    container.insertAdjacentHTML('beforeend', `
        <div class="col-12 col-lg-4" data-recipe="${i}" data-existing-image="${existingImageName}">
            <div class="card h-100">
                <div class="card-body">
                    <label class="form-label">Title</label>
                    <input class="form-control mb-2" data-field="title" value="${recipe.title || ''}">
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label">Time (min)</label>
                            <input type="number" class="form-control" data-field="time" value="${recipe.time || 15}">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Servings</label>
                            <input type="number" class="form-control" data-field="servings" value="${recipe.servings || 2}">
                        </div>
                    </div>
                    ${existingImageSrc ? `
                        <div class="mb-2">
                            <label class="form-label">Current Image</label>
                            <div class="text-center">
                                <img src="${existingImageSrc}" alt="Current recipe image" style="max-width: 100%; max-height: 100px; object-fit: cover; border-radius: 4px;">
                            </div>
                        </div>
                    ` : ''}
                    <label class="form-label mt-2">${existingImageSrc ? 'Replace Image' : 'Image File'}</label>
                    <input type="file" accept="image/*" class="form-control mb-2" data-field="imageFile">
                    <label class="form-label">Ingredients (one per line)</label>
                    <textarea class="form-control mb-2" rows="3" data-field="ingredients">${recipe.ingredients ? (Array.isArray(recipe.ingredients) ? recipe.ingredients.join('\n') : recipe.ingredients) : ''}</textarea>
                    <button class="btn btn-sm btn-outline-danger" data-action="remove">Remove</button>
                </div>
            </div>
        </div>
    `);
}

collectList(containerId) {
    const container = document.getElementById(containerId);
    if (!container) {
        console.warn(`Container ${containerId} not found`);
        return [];
    }
    const inputs = container.querySelectorAll('input');
    const values = Array.from(inputs)
        .map(i => i.value.trim())
        .filter(Boolean);
    console.log(`Collected ${values.length} items from ${containerId}:`, values);
    return values;
}

collectRecipes() {
    const recipeCards = $$('#recipes-list [data-recipe]');
    console.log(`Found ${recipeCards.length} recipe cards`);
    
    const recipes = recipeCards.map((card, index) => {
        const get = f => card.querySelector(`[data-field="${f}"]`);
        const fileInput = get('imageFile');
        const file = fileInput && fileInput.files && fileInput.files[0] ? fileInput.files[0] : null;
        const existingImageName = card.getAttribute('data-existing-image') || '';

        const recipe = {
            title: get('title')?.value.trim() || '',
            time: Number(get('time')?.value || 0),
            servings: Number(get('servings')?.value || 0),
            imageName: file ? file.name : existingImageName,
            ingredients: splitLines(get('ingredients')?.value || '')
        };
        
        console.log(`Recipe ${index}:`, recipe);
        return recipe;
    });
    
    console.log(`Collected ${recipes.length} recipes total`);
    return recipes;
}

collectRecipeFiles() {
    const files = {};
    $$('#recipes-list [data-recipe]').forEach((card, index) => {
        const fileInput = card.querySelector('[data-field="imageFile"]');
        if (fileInput && fileInput.files && fileInput.files[0]) {
            console.log("fileInput", fileInput.files[0]);
            files[`recipe_image_${index}`] = fileInput.files[0];
        }
    });
    return files;
}

buildPayload(diet) {
    const week = {};
    DAYS.forEach(day => {
        week[day.toLowerCase()] = {
            breakfast: $(`[data-day="${day}"][data-meal="breakfast"]`)?.value.trim() || '',
            lunch: $(`[data-day="${day}"][data-meal="lunch"]`)?.value.trim() || '',
            dinner: $(`[data-day="${day}"][data-meal="dinner"]`)?.value.trim() || ''
        };
    });

    const payload = {
        diet: diet,
        hero: {
            title: $('#hero-title')?.value.trim() || '',
            subtitle: $('#hero-subtitle')?.value.trim() || ''
        },
        overview: {
            title: $('#overview-title')?.value.trim() || '',
            text: $('#overview-text')?.value.trim() || '',
            features: this.collectList('features-list')
        },
        foods: {
            allowed: this.collectList('allowed-list'),
            avoid: this.collectList('avoid-list')
        },
        week,
        recipes: this.collectRecipes(),
        tips: this.collectList('tips-list')
    };
    
    console.log('Built payload for diet:', diet, payload);
    return payload;
}

async updateDiet() {
    try {
        const diet = $('#diet-select')?.value;
        if (!diet) {
            show('Please select a diet', 'warning');
            return;
        }

        const payload = this.buildPayload(diet);
        // Client-side guards
        if (!payload.hero.title || payload.hero.title.length < 3) {
            show('Hero title is required (min 3 chars)', 'danger');
            return;
        }
        if (!payload.overview.title || payload.overview.title.length < 3) {
            show('Overview title is required (min 3 chars)', 'danger');
            return;
        }
        // Validate recipes
        for (const r of payload.recipes) {
            if (!r.title || r.title.length < 1) {
                show('Each recipe must have a title', 'danger');
                return;
            }
            if (isNaN(r.time) || r.time < 1) {
                show('Recipe time must be >= 1 minute', 'danger');
                return;
            }
            if (isNaN(r.servings) || r.servings < 1) {
                show('Recipe servings must be >= 1', 'danger');
                return;
            }
        }
        const files = this.collectRecipeFiles();
        await AdminAPI.updateDiet(payload, files);
        show('Diet updated successfully');
        this.loadDietsTable();
    } catch (error) {
        console.error('Failed to update diet:', error);
        show('Failed to update diet', 'danger');
    }
}

async loadDietsTable() {
    const tbody = $('#diets-table-body');
    if (!tbody) {
        console.error('diets-table-body element not found');
        return;
    }

    try {
        console.log('Loading diets table...');
        const diets = await AdminAPI.getAllDietsForTable();
        console.log('Diets loaded:', diets);

        if (!diets || diets.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No diet plans found</td></tr>';
            return;
        }

        tbody.innerHTML = diets.map(diet => {
            // Escape diet_type for onclick handler
            const dietType = (diet.diet_type || '').replace(/'/g, "\\'");
            const dietTypeDisplay = (diet.diet_type || '').charAt(0).toUpperCase() + (diet.diet_type || '').slice(1).replace('-', ' ');
            return `
            <tr>
                <td>${diet.id || 'N/A'}</td>
                <td><span class="badge bg-primary">${dietTypeDisplay}</span></td>
                <td>${diet.hero_title || 'N/A'}</td>
                <td><span class="badge ${diet.status === 'active' ? 'bg-success' : 'bg-secondary'}">${diet.status || 'inactive'}</span></td>
                <td>
                    <button class="btn btn-sm btn-primary me-1" onclick="if(window.dietManager) window.dietManager.editDiet('${dietType}')">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="if(window.dietManager) window.dietManager.deleteDiet('${dietType}')">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </td>
            </tr>
        `;
        }).join('');
    } catch (error) {
        console.error('Failed to load diets table:', error);
        tbody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Error loading diet plans: ${error.message || 'Unknown error'}
                </td>
            </tr>
        `;
        show('Failed to load diet plans: ' + (error.message || 'Unknown error'), 'danger');
    }
}

showNewDietForm() {
    // Clear form
    this.clearDietForm();
    
    // Show diet type selector
    const dietSelect = $('#diet-select');
    if (dietSelect) {
        dietSelect.style.display = 'block';
    }
    
    // Change button text
    const updateBtn = $('#btn-update-diet');
    if (updateBtn) {
        updateBtn.innerHTML = '<i class="bi bi-plus-circle me-1"></i>Create Diet Plan';
        updateBtn.id = 'btn-create-diet';
        updateBtn.onclick = () => this.createDiet();
    }

    // Scroll to form
    document.querySelector('.admin-content-card')?.scrollIntoView({ behavior: 'smooth' });
}

clearDietForm() {
    // Clear all form fields
    $('#hero-title').value = '';
    $('#hero-subtitle').value = '';
    $('#overview-title').value = '';
    $('#overview-text').value = '';
    
    // Clear lists
    $('#features-list').innerHTML = '';
    $('#allowed-list').innerHTML = '';
    $('#avoid-list').innerHTML = '';
    $('#tips-list').innerHTML = '';
    $('#recipes-list').innerHTML = '';
    
    // Clear weekly meal plan
    $$('#week-plan input').forEach(input => {
        input.value = '';
    });
}

editDiet(dietType) {
    if (!dietType) {
        show('Diet type is required', 'warning');
        return;
    }

    // Set selector value
    const select = $('#diet-select');
    if (select) {
        select.value = dietType;
        select.style.display = 'block';
        // Trigger change event
        select.dispatchEvent(new Event('change'));
    }

    // Change button back to update
    const createBtn = $('#btn-create-diet');
    if (createBtn) {
        createBtn.innerHTML = '<i class="bi bi-save me-1"></i>Save Changes';
        createBtn.id = 'btn-update-diet';
        createBtn.onclick = () => this.updateDiet();
    }

    // Ensure update button exists
    const updateBtn = $('#btn-update-diet');
    if (updateBtn) {
        updateBtn.innerHTML = '<i class="bi bi-save me-1"></i>Save Changes';
        updateBtn.style.display = 'block';
    }

    // Scroll to form
    const firstCard = document.querySelector('#diets-table-section')?.nextElementSibling;
    if (firstCard) {
        firstCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

async createDiet() {
    try {
        const dietType = $('#diet-select')?.value;
        if (!dietType) {
            show('Please select a diet type', 'warning');
            return;
        }

        const payload = this.buildPayload(dietType);
        
        // Client-side guards
        if (!payload.hero.title || payload.hero.title.length < 3) {
            show('Hero title is required (min 3 chars)', 'danger');
            return;
        }
        if (!payload.overview.title || payload.overview.title.length < 3) {
            show('Overview title is required (min 3 chars)', 'danger');
            return;
        }
        
        // Validate recipes
        for (const r of payload.recipes) {
            if (!r.title || r.title.length < 1) {
                show('Each recipe must have a title', 'danger');
                return;
            }
            if (isNaN(r.time) || r.time < 1) {
                show('Recipe time must be >= 1 minute', 'danger');
                return;
            }
            if (isNaN(r.servings) || r.servings < 1) {
                show('Recipe servings must be >= 1', 'danger');
                return;
            }
        }
        
        const files = this.collectRecipeFiles();
        
        // Log payload for debugging
        console.log('Creating diet plan with payload:', {
            diet: payload.diet,
            hero: payload.hero,
            overview: payload.overview,
            foods: {
                allowed: payload.foods.allowed,
                avoid: payload.foods.avoid
            },
            week: payload.week,
            recipes: payload.recipes,
            tips: payload.tips
        });
        console.log('Files to upload:', Object.keys(files));
        
        const result = await AdminAPI.createDiet(payload, files);
        console.log('Create diet result:', result);
        
        if (result.summary) {
            console.log('Data saved:', result.summary);
        }
        
        show('Diet plan created successfully');
        
        // Reload table
        this.loadDietsTable();
        
        // Reset form
        this.clearDietForm();
        
        // Change button back to update
        const createBtn = $('#btn-create-diet');
        if (createBtn) {
            createBtn.innerHTML = '<i class="bi bi-save me-1"></i>Save Changes';
            createBtn.id = 'btn-update-diet';
            createBtn.onclick = () => this.updateDiet();
        }
    } catch (error) {
        console.error('Failed to create diet:', error);
        show('Failed to create diet plan: ' + (error.message || 'Unknown error'), 'danger');
    }
}

async deleteDiet(dietType) {
    if (!confirm('Are you sure you want to delete this diet plan? This action cannot be undone.')) {
        return;
    }

    try {
        await AdminAPI.deleteDiet(dietType);
        show('Diet plan deleted successfully');
        this.loadDietsTable();
        
        // Clear form if deleted diet was selected
        if (this.currentDiet === dietType) {
            this.clearDietForm();
            const select = $('#diet-select');
            if (select) select.value = '';
        }
    } catch (error) {
        console.error('Failed to delete diet:', error);
        show('Failed to delete diet plan: ' + (error.message || 'Unknown error'), 'danger');
    }
}
}

// Exercise Management Module
class ExerciseManager {
constructor() {
    this.currentExercise = null;
    this.init();
}

init() {
    this.attachEventListeners();
    this.populateExerciseDropdown();
    this.loadExercisesTable();
    // Don't load exercise data on init - wait for user to select an exercise
    // this.loadExerciseData();
}

attachEventListeners() {
    // Exercise selector change
    $('#exercise-select')?.addEventListener('change', (e) => {
        this.loadExerciseData(e.target.value);
    });

    // Add new exercise button
    $('#btn-add-new-exercise')?.addEventListener('click', () => {
        this.showNewExerciseForm();
    });

    // Update exercise button
    $('#btn-update-exercise')?.addEventListener('click', () => {
        this.updateExercise();
    });

    // Create exercise button (when in create mode)
    $('#btn-create-exercise')?.addEventListener('click', () => {
        this.createExercise();
    });

    // Dynamic list buttons
    $('#btn-add-benefit')?.addEventListener('click', () => this.addListItem('benefits-list', 'Benefit'));
    $('#btn-add-equipment')?.addEventListener('click', () => this.addListItem('equipment-list', 'Equipment'));
    $('#btn-add-optional-equipment')?.addEventListener('click', () => this.addListItem('optional-equipment-list', 'Equipment'));
    $('#btn-add-exercise-tip')?.addEventListener('click', () => this.addListItem('exercise-tips-list', 'Tip'));
    $('#btn-add-step')?.addEventListener('click', () => this.addExerciseStepCard());

    // Remove buttons
    $('#steps-list')?.addEventListener('click', (e) => {
        if (e.target.matches('[data-action="remove"]')) {
            e.target.closest('[data-step]').remove();
        }
    });

    // Apply Media image to all steps when Media image changes (only if new file, not old)
    const exerciseImageInput = document.getElementById('exercise-image');
    if (exerciseImageInput) {
        exerciseImageInput.addEventListener('change', () => {
            // Remove old image flag when new file is selected
            if (exerciseImageInput.files && exerciseImageInput.files[0]) {
                exerciseImageInput.removeAttribute('data-is-old-image');
            }
            this.applyMediaImageToAllSteps();
        });
    }
}

async populateExerciseDropdown() {
    try {
        const exercises = await AdminAPI.getAllExercises();
        const select = $('#exercise-select');
        if (!select) return;

        // Clear existing options
        select.innerHTML = '';
        
        // Add default option
        select.innerHTML = '<option value="">Select an exercise...</option>';
        
        console.log("exercises", exercises);
        // Add exercise options
        exercises.forEach(exercise => {
            const option = document.createElement('option');
            option.value = exercise.exercise_type;
            option.textContent = exercise.hero_title;
            select.appendChild(option);
        });
    } catch (error) {
        console.error('Failed to populate exercise dropdown:', error);
        show('Failed to load exercises', 'danger');
    }
}

async loadExerciseData(exerciseType = null) {
    try {
        const selectedExercise = exerciseType || $('#exercise-select')?.value;
        if (!selectedExercise) {
            console.warn('No exercise selected');
            return;
        }

        console.log('Fetching exercise data for:', selectedExercise);
        const data = await AdminAPI.getExerciseData(selectedExercise);
        console.log('Exercise data received:', data);
        
        if (!data) {
            show('Exercise data not found', 'warning');
            return;
        }

        this.populateExerciseForm(data);
        this.currentExercise = selectedExercise;
        
        console.log('Exercise form populated successfully');
    } catch (error) {
        console.error('Failed to load exercise data:', error);
        show('Failed to load exercise data: ' + (error.message || 'Unknown error'), 'danger');
    }
}

populateExerciseForm(data) {
    if (!data) {
        console.error('No data provided to populateExerciseForm');
        return;
    }

    console.log('Populating form with data:', data);

    // Hero section
    const heroTitle = $('#exercise-hero-title');
    if (heroTitle) {
        heroTitle.value = data.hero_title || '';
        console.log('Set hero_title:', data.hero_title);
    } else {
        console.error('exercise-hero-title element not found');
    }

    const heroSubtitle = $('#exercise-hero-subtitle');
    if (heroSubtitle) {
        heroSubtitle.value = data.hero_subtitle || '';
    }

    // Overview section
    const overviewTitle = $('#exercise-overview-title');
    if (overviewTitle) {
        overviewTitle.value = data.overview_title || '';
        console.log('Set overview_title:', data.overview_title);
    } else {
        console.error('exercise-overview-title element not found');
    }

    const overviewText = $('#exercise-overview-text');
    if (overviewText) {
        overviewText.value = data.overview_text || '';
    }

    const difficulty = $('#exercise-difficulty');
    if (difficulty) {
        difficulty.value = data.difficulty || 'beginner';
    }

    const duration = $('#exercise-duration');
    if (duration) {
        duration.value = data.duration_minutes || data.duration || '';
        console.log('Set duration:', data.duration_minutes || data.duration);
    }

    const category = $('#exercise-category');
    if (category) {
        category.value = data.category || 'cardio';
    }

    const sets = $('#exercise-sets');
    if (sets) {
        sets.value = data.sets || '3-4 sets';
    }

    const restTime = $('#exercise-rest-time');
    if (restTime) {
        restTime.value = data.rest_time_seconds || 45;
    }

    const frequency = $('#exercise-frequency');
    if (frequency) {
        frequency.value = data.frequency_per_week || '2-3 times per week';
    }

    // Benefits
    try {
        const benefits = JSON.parse(data.benefits || '[]');
        this.populateList('benefits-list', benefits);
    } catch (e) {
        console.error('Error parsing benefits:', e);
        this.populateList('benefits-list', []);
    }

    // Target muscles
    try {
        const muscles = JSON.parse(data.target_muscles || '[]');
        const musclesInput = $('#exercise-muscles');
        if (musclesInput) {
            musclesInput.value = muscles.join('\n');
        }
    } catch (e) {
        console.error('Error parsing target_muscles:', e);
        const musclesInput = $('#exercise-muscles');
        if (musclesInput) {
            musclesInput.value = '';
        }
    }

    // Steps
    try {
        const steps = JSON.parse(data.steps || '[]');
        this.populateSteps(steps);
    } catch (e) {
        console.error('Error parsing steps:', e);
        this.populateSteps([]);
    }

    // Equipment
    try {
        const requiredEquipment = JSON.parse(data.required_equipment || '[]');
        this.populateList('equipment-list', requiredEquipment);
    } catch (e) {
        console.error('Error parsing required_equipment:', e);
        this.populateList('equipment-list', []);
    }

    try {
        const optionalEquipment = JSON.parse(data.optional_equipment || '[]');
        this.populateList('optional-equipment-list', optionalEquipment);
    } catch (e) {
        console.error('Error parsing optional_equipment:', e);
        this.populateList('optional-equipment-list', []);
    }

    // Media - Set existing image data (but don't use it as default for steps)
    const exerciseImageInput = document.getElementById('exercise-image');
    if (exerciseImageInput && data.image_name) {
        // Store existing image for display only, but mark it so it won't be used as default for steps
        exerciseImageInput.setAttribute('data-existing-image', data.image_name);
        exerciseImageInput.setAttribute('data-is-old-image', 'true'); // Mark as old image from DB
        
        // Show current image if it exists
        const existingImageSrc = data.image_name.startsWith('uploads/') ? 
            `/native/public/${data.image_name}` : 
            `/native/public/assets/images/${data.image_name}`;
        
        // Add image preview if not already present
        if (!exerciseImageInput.parentNode.querySelector('.current-image-preview')) {
            const previewDiv = document.createElement('div');
            previewDiv.className = 'current-image-preview mb-2';
            previewDiv.innerHTML = `
                <label class="form-label">Current Image</label>
                <div class="text-center">
                    <img src="${existingImageSrc}" alt="Current exercise image" style="max-width: 100%; max-height: 150px; object-fit: cover; border-radius: 4px;">
                </div>
            `;
            exerciseImageInput.parentNode.insertBefore(previewDiv, exerciseImageInput);
        }
    }
    
    // Clear old image flag when user selects a new file
    if (exerciseImageInput) {
        exerciseImageInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                this.removeAttribute('data-is-old-image'); // New file selected, not old image
            }
        });
    }
    
    $('#exercise-video').value = data.video_url || '';

    // Tips
    try {
        const tips = JSON.parse(data.tips || '[]');
        this.populateList('exercise-tips-list', tips);
    } catch (e) {
        console.error('Error parsing tips:', e);
        this.populateList('exercise-tips-list', []);
    }

    console.log('Form populated successfully');
}

populateList(containerId, items) {
    const container = document.getElementById(containerId);
    if (!container) return;

    container.innerHTML = '';
    items.forEach(item => {
        this.addListItem(containerId, '', item);
    });
}

populateSteps(steps) {
    const container = $('#steps-list');
    if (!container) return;

    container.innerHTML = '';
    steps.forEach(step => {
        this.addExerciseStepCard({
            title: step.title || '',
            description: step.description || '',
            duration_seconds: step.duration_seconds || 30,
            repetitions: step.repetitions || 10,
            image_name: step.image_name || ''
        });
    });
}

addListItem(containerId, placeholder = 'Item', value = '') {
    const id = Date.now().toString(36) + Math.random().toString(36).slice(2);
    const container = document.getElementById(containerId);
    if (!container) return;

    const wrapper = document.createElement('div');
    wrapper.className = 'input-group';
    wrapper.setAttribute('data-item-id', id);
    wrapper.innerHTML = `
        <span class="input-group-text">${placeholder}</span>
        <input type="text" class="form-control" value="${value}" />
        <button class="btn btn-outline-danger" type="button" data-action="remove">Remove</button>
    `;
    container.appendChild(wrapper);
}

addExerciseStepCard(step = {}) {
    const i = Date.now().toString(36);
    const container = $('#steps-list');
    if (!container) return;

    console.log("Step", step);

    const existingImageName = step.image_name || '';
    const existingImageSrc = existingImageName ? 
        (existingImageName.startsWith('uploads/') ? `/native/public/${existingImageName}` : `/native/public/assets/images/${existingImageName}`) : 
        '';

    // Get Media image as default if step doesn't have its own image
    // Only use Media image if a NEW file is selected (not existing image from DB)
    const exerciseImageInput = document.getElementById('exercise-image');
    const hasMediaImage = exerciseImageInput && exerciseImageInput.files && exerciseImageInput.files[0];
    const isOldMediaImage = exerciseImageInput ? exerciseImageInput.getAttribute('data-is-old-image') === 'true' : false;
    // Don't use existing image from DB as default - only use if new file is selected
    const useMediaAsDefault = !existingImageName && hasMediaImage && !isOldMediaImage;

    container.insertAdjacentHTML('beforeend', `
        <div class="card" data-step="${i}" data-existing-image="${existingImageName || (useMediaAsDefault ? 'MEDIA_IMAGE' : '')}">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Step Title</label>
                        <input class="form-control" data-field="title" placeholder="Step title" value="${step.title || ''}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Step Description</label>
                        <textarea class="form-control" rows="3" data-field="description" placeholder="Detailed step description">${step.description || ''}</textarea>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Duration (seconds)</label>
                        <input type="number" class="form-control" data-field="duration" placeholder="30" value="${step.duration_seconds || ''}">
                    </div>
                    <div class="col-6">
                        <label class="form-label">Repetitions</label>
                        <input type="number" class="form-control" data-field="reps" placeholder="10" value="${step.repetitions || ''}">
                    </div>
                    ${existingImageSrc ? `
                        <div class="col-12">
                            <label class="form-label">Current Image</label>
                            <div class="text-center">
                                <img src="${existingImageSrc}" alt="Current step image" style="max-width: 100%; max-height: 100px; object-fit: cover; border-radius: 4px;">
                            </div>
                        </div>
                    ` : useMediaAsDefault ? `
                        <div class="col-12">
                            <label class="form-label">Image (Using Media Image)</label>
                            <div class="alert alert-info mb-2" style="font-size: 0.875rem;">
                                <i class="bi bi-info-circle"></i> This step will use the Media image as default. You can upload a different image if needed.
                            </div>
                        </div>
                    ` : ''}
                    <div class="col-12">
                        <label class="form-label">${existingImageSrc ? 'Replace Image' : 'Image File (Optional - will use Media image if empty)'}</label>
                        <input type="file" accept="image/*" class="form-control" data-field="imageFile" onchange="handleStepImageChange(this)">
                    </div>
                    <div class="col-12">
                        <button class="btn btn-sm btn-outline-danger" data-action="remove">Remove Step</button>
                    </div>
                </div>
            </div>
        </div>
    `);

    // If Media image is selected, apply it to this new step and show preview
    if (useMediaAsDefault && hasMediaImage) {
        const newCard = container.querySelector(`[data-step="${i}"]`);
        const fileInput = newCard.querySelector('[data-field="imageFile"]');
        if (fileInput) {
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(exerciseImageInput.files[0]);
            fileInput.files = dataTransfer.files;
            
            // Show preview for Media image
            const reader = new FileReader();
            reader.onload = function(e) {
                let previewDiv = newCard.querySelector('.current-image-preview');
                if (!previewDiv) {
                    previewDiv = document.createElement('div');
                    previewDiv.className = 'col-12 current-image-preview';
                    const imageInputContainer = fileInput.parentElement;
                    imageInputContainer.insertBefore(previewDiv, fileInput);
                }
                
                previewDiv.innerHTML = `
                    <label class="form-label">Current Image (Media)</label>
                    <div class="text-center">
                        <img src="${e.target.result}" alt="Step image from Media" style="max-width: 100%; max-height: 100px; object-fit: cover; border-radius: 4px;">
                    </div>
                `;
                
                // Update label
                const label = fileInput.previousElementSibling;
                if (label && label.tagName === 'LABEL') {
                    label.textContent = 'Replace Image';
                }
            };
            reader.readAsDataURL(exerciseImageInput.files[0]);
        }
    }
}

collectList(containerId) {
    return Array.from(document.getElementById(containerId)?.querySelectorAll('input') || [])
        .map(i => i.value.trim()).filter(Boolean);
}

collectExerciseSteps() {
    const exerciseImageInput = document.getElementById('exercise-image');
    // Only use Media image if a NEW file is selected (not existing image from DB)
    const mediaImageFile = exerciseImageInput && exerciseImageInput.files && exerciseImageInput.files[0] ? exerciseImageInput.files[0] : null;
    const isOldMediaImage = exerciseImageInput ? exerciseImageInput.getAttribute('data-is-old-image') === 'true' : false;
    
    return $$('#steps-list [data-step]').map(card => {
        const get = f => card.querySelector(`[data-field="${f}"]`);
        const fileInput = get('imageFile');
        const file = fileInput && fileInput.files && fileInput.files[0] ? fileInput.files[0] : null;
        const existingImageName = card.getAttribute('data-existing-image') || '';
        
        // Priority: 1. Step's own image file, 2. Media image (if new file selected), 3. Step's existing image from DB
        let imageName = '';
        if (file) {
            // Step has its own image file (highest priority)
            imageName = file.name;
        } else if (mediaImageFile && !isOldMediaImage) {
            // Use Media image if a NEW file is selected (not old image from DB)
            // This will override existing images from DB
            imageName = mediaImageFile.name;
        } else if (existingImageName && existingImageName !== 'MEDIA_IMAGE') {
            // Step has existing image from database (keep it only if no Media image)
            imageName = existingImageName;
        }
        // If none of the above, imageName stays empty (no image for this step)
        
        return {
            title: get('title').value.trim(),
            description: get('description').value.trim(),
            duration: Number(get('duration').value || 0),
            reps: Number(get('reps').value || 0),
            imageName: imageName
        };
    });
}

applyMediaImageToAllSteps() {
    const exerciseImageInput = document.getElementById('exercise-image');
    if (!exerciseImageInput) return;

    // Only apply if a NEW file is selected (not existing image from DB)
    const hasFile = exerciseImageInput.files && exerciseImageInput.files[0];
    const isOldImage = exerciseImageInput.getAttribute('data-is-old-image') === 'true';
    
    if (!hasFile || isOldImage) return; // Don't apply old images

    // Apply Media image to ALL steps that don't have a file selected in their input
    // This includes steps with existing images from DB - we'll replace them with Media image
    $$('#steps-list [data-step]').forEach((card, index) => {
        const fileInput = card.querySelector('[data-field="imageFile"]');
        if (!fileInput) return;
        
        const hasStepFile = fileInput.files && fileInput.files.length > 0 && fileInput.files[0];
        const existingImage = card.getAttribute('data-existing-image') || '';
        const isUsingMediaImage = card.getAttribute('data-using-media-image') === 'true';
        
        // Apply Media image if:
        // 1. Step doesn't have a file selected, OR
        // 2. Step is already using Media image (to refresh it), OR
        // 3. Step has existing image from DB but no file selected (override it)
        const shouldApplyMedia = !hasStepFile || isUsingMediaImage || (existingImage && existingImage !== 'MEDIA_IMAGE' && !hasStepFile);
        
        if (shouldApplyMedia) {
            console.log(`Applying Media image to step ${index}`);
            
            // Create a new FileList with the Media image
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(exerciseImageInput.files[0]);
            fileInput.files = dataTransfer.files;
            
            // Mark step as using Media image
            card.setAttribute('data-existing-image', 'MEDIA_IMAGE');
            card.setAttribute('data-using-media-image', 'true');
            
            // Trigger change event to ensure the file is recognized
            fileInput.dispatchEvent(new Event('change', { bubbles: true }));
            
            // Remove old preview if it exists
            const existingPreview = card.querySelector('.current-image-preview');
            if (existingPreview) {
                existingPreview.remove();
            }
            
            // Create preview for Media image
            const reader = new FileReader();
            reader.onload = function(e) {
                // Check if preview already exists (avoid duplicates)
                let previewDiv = card.querySelector('.current-image-preview');
                if (!previewDiv) {
                    previewDiv = document.createElement('div');
                    previewDiv.className = 'col-12 current-image-preview';
                    const imageInputContainer = fileInput.parentElement;
                    imageInputContainer.insertBefore(previewDiv, fileInput);
                }
                
                previewDiv.innerHTML = `
                    <label class="form-label">Current Image (Media)</label>
                    <div class="text-center">
                        <img src="${e.target.result}" alt="Step image from Media" style="max-width: 100%; max-height: 100px; object-fit: cover; border-radius: 4px;">
                    </div>
                `;
                
                // Update label
                const label = fileInput.previousElementSibling;
                if (label && label.tagName === 'LABEL') {
                    label.textContent = 'Replace Image';
                }
            };
            reader.readAsDataURL(exerciseImageInput.files[0]);
        }
    });
}

collectExerciseFiles() {
    const files = {};
    
    // Collect exercise main image
    const exerciseImageInput = document.getElementById('exercise-image');
    // Only use Media image if a NEW file is selected (not existing image from DB)
    const mediaImageFile = exerciseImageInput && exerciseImageInput.files && exerciseImageInput.files[0] ? exerciseImageInput.files[0] : null;
    const isOldMediaImage = exerciseImageInput ? exerciseImageInput.getAttribute('data-is-old-image') === 'true' : false;
    
    // Only send Media image if it's a new file (not old image from DB)
    if (mediaImageFile && !isOldMediaImage) {
        files['exercise_image'] = mediaImageFile;
    }
    
    // Collect step images - use Media image as default ONLY if a new file is selected
    $$('#steps-list [data-step]').forEach((card, index) => {
        const fileInput = card.querySelector('[data-field="imageFile"]');
        if (!fileInput) return;
        
        const existingImage = card.getAttribute('data-existing-image') || '';
        const usingMediaImage = card.getAttribute('data-using-media-image') === 'true';
        const hasStepFile = fileInput.files && fileInput.files.length > 0 && fileInput.files[0];
        
        // Check if file is actually available (sometimes DataTransfer doesn't work immediately)
        let actualFile = null;
        if (hasStepFile) {
            actualFile = fileInput.files[0];
        }
        
        console.log(`Step ${index} file collection:`, {
            hasStepFile: !!actualFile,
            usingMediaImage,
            existingImage,
            hasMediaFile: !!mediaImageFile,
            isOldMediaImage
        });
        
        if (actualFile) {
            // Step has its own image file (highest priority)
            files[`step_image_${index}`] = actualFile;
            console.log(`Step ${index}: Using step's own file`);
        } else if (mediaImageFile && !isOldMediaImage) {
            // Use Media image for ALL steps that don't have their own file
            // This includes steps with existing images from DB - Media image will override them
            files[`step_image_${index}`] = mediaImageFile;
            console.log(`Step ${index}: Using Media image`);
        }
        // If no Media file and no step file, don't send file
        // The existing image name will be used from collectExerciseSteps (if any)
    });
    
    console.log('Collected files for steps:', Object.keys(files).filter(k => k.startsWith('step_image_')));
    
    return files;
}

buildExercisePayload(exercise) {
    const fileInput = document.getElementById('exercise-image');
    const file = fileInput && fileInput.files && fileInput.files[0] ? fileInput.files[0] : null;
    const existingImageName = fileInput ? fileInput.getAttribute('data-existing-image') || '' : '';

    return {
        exercise: exercise,
        hero: {
            title: $('#exercise-hero-title')?.value.trim() || '',
            subtitle: $('#exercise-hero-subtitle')?.value.trim() || ''
        },
        overview: {
            title: $('#exercise-overview-title')?.value.trim() || '',
            text: $('#exercise-overview-text')?.value.trim() || '',
            difficulty: $('#exercise-difficulty')?.value || 'beginner',
            duration: Number($('#exercise-duration')?.value || 0),
            benefits: this.collectList('benefits-list'),
            category: $('#exercise-category')?.value || 'cardio',
            muscles: splitLines($('#exercise-muscles')?.value || ''),
            sets: $('#exercise-sets')?.value || '3-4 sets',
            rest_time_seconds: Number($('#exercise-rest-time')?.value || 45),
            frequency_per_week: $('#exercise-frequency')?.value || '2-3 times per week'
        },
        steps: this.collectExerciseSteps(),
        equipment: {
            required: this.collectList('equipment-list'),
            optional: this.collectList('optional-equipment-list')
        },
        media: {
            imageName: file ? file.name : existingImageName,
            videoUrl: $('#exercise-video')?.value.trim() || ''
        },
        tips: this.collectList('exercise-tips-list')
    };
}

async updateExercise() {
    try {
        const exercise = $('#exercise-select')?.value;
        if (!exercise) {
            show('Please select an exercise', 'warning');
            return;
        }

        const payload = this.buildExercisePayload(exercise);
        console.log("Payload", payload);
        // Client-side guards
        if (!payload.hero.title || payload.hero.title.length < 3) {
            show('Hero title is required (min 3 chars)', 'danger');
            return;
        }
        if (!payload.overview.title || payload.overview.title.length < 3) {
            show('Overview title is required (min 3 chars)', 'danger');
            return;
        }
        if (payload.overview.duration < 0 || payload.overview.duration > 300) {
            show('Duration must be between 0 and 300 minutes', 'danger');
            return;
        }
        if (payload.overview.rest_time_seconds < 0 || payload.overview.rest_time_seconds > 600) {
            show('Rest time must be between 0 and 600 seconds', 'danger');
            return;
        }
        for (const s of payload.steps) {
            if (!s.title || s.title.length < 1) {
                show('Each step must have a title', 'danger');
                return;
            }
            if (s.duration < 0 || s.reps < 0) {
                show('Step duration/reps must be non-negative', 'danger');
                return;
            }
        }
        const files = this.collectExerciseFiles();
        await AdminAPI.updateExercise(payload, files);
        show('Exercise updated successfully');
        this.populateExerciseDropdown();
        this.loadExercisesTable();
    } catch (error) {
        console.error('Failed to update exercise:', error.message);
        show('Failed to update exercise', 'danger');
    }
}

async loadExercisesTable() {
    const tbody = $('#exercises-table-body');
    if (!tbody) {
        console.error('exercises-table-body element not found');
        return;
    }

    try {
        console.log('Loading exercises table...');
        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">Loading exercises...</td></tr>';
        
        const exercises = await AdminAPI.getAllExercisesForTable();
        console.log('Exercises loaded:', exercises);

        // Check if response has error
        if (exercises && exercises.error) {
            throw new Error(exercises.error);
        }

        if (!exercises || exercises.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">No exercises found</td></tr>';
            return;
        }

        tbody.innerHTML = exercises.map(ex => {
            // Use data attributes instead of inline onclick to avoid syntax errors
            const exerciseType = ex.exercise_type || '';
            const exerciseTypeEscaped = exerciseType.replace(/\\/g, '\\\\').replace(/'/g, "\\'").replace(/"/g, '&quot;');
            return `
            <tr>
                <td>${ex.id || 'N/A'}</td>
                <td>${ex.hero_title || 'N/A'}</td>
                <td><span class="badge bg-secondary">${ex.category || 'N/A'}</span></td>
                <td><span class="badge bg-info">${ex.difficulty || 'N/A'}</span></td>
                <td>${ex.duration_minutes || 0} min</td>
                <td><span class="badge ${ex.status === 'active' ? 'bg-success' : 'bg-secondary'}">${ex.status || 'inactive'}</span></td>
                <td>
                    <button class="btn btn-sm btn-primary me-1 btn-edit-exercise" data-exercise-type="${exerciseTypeEscaped}">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-danger btn-delete-exercise" data-exercise-type="${exerciseTypeEscaped}">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </td>
            </tr>
        `;
        }).join('');
        
        // Add event listeners for edit and delete buttons
        tbody.querySelectorAll('.btn-edit-exercise').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const exerciseType = e.target.closest('.btn-edit-exercise').getAttribute('data-exercise-type');
                if (window.exerciseManager && exerciseType) {
                    window.exerciseManager.editExercise(exerciseType);
                }
            });
        });
        
        tbody.querySelectorAll('.btn-delete-exercise').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const exerciseType = e.target.closest('.btn-delete-exercise').getAttribute('data-exercise-type');
                if (window.exerciseManager && exerciseType) {
                    window.exerciseManager.deleteExercise(exerciseType);
                }
            });
        });
    } catch (error) {
        console.error('Failed to load exercises table:', error);
        console.error('Error details:', {
            message: error.message,
            stack: error.stack,
            name: error.name
        });
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center text-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Error loading exercises: ${error.message || 'Unknown error'}
                    <br><small class="text-muted">Check console for details</small>
                </td>
            </tr>
        `;
        show('Failed to load exercises: ' + (error.message || 'Unknown error'), 'danger');
    }
}

showNewExerciseForm() {
    // Clear form
    this.clearExerciseForm();
    
    // Change button text
    const updateBtn = $('#btn-update-exercise');
    if (updateBtn) {
        updateBtn.innerHTML = '<i class="bi bi-plus-circle me-1"></i>Create Exercise';
        updateBtn.id = 'btn-create-exercise';
        updateBtn.onclick = () => this.createExercise();
    }

    // Hide exercise selector
    const select = $('#exercise-select');
    if (select) {
        select.value = '';
        select.style.display = 'none';
    }

    // Scroll to form
    document.querySelector('.admin-content-card')?.scrollIntoView({ behavior: 'smooth' });
}

clearExerciseForm() {
    // Clear all form fields
    $('#exercise-hero-title').value = '';
    $('#exercise-hero-subtitle').value = '';
    $('#exercise-overview-title').value = '';
    $('#exercise-overview-text').value = '';
    $('#exercise-difficulty').value = 'beginner';
    $('#exercise-duration').value = '';
    $('#exercise-category').value = 'cardio';
    $('#exercise-sets').value = '3-4 sets';
    $('#exercise-rest-time').value = '45';
    $('#exercise-frequency').value = '2-3 times per week';
    $('#exercise-muscles').value = '';
    $('#exercise-video').value = '';
    
    // Clear lists
    $('#benefits-list').innerHTML = '';
    $('#equipment-list').innerHTML = '';
    $('#optional-equipment-list').innerHTML = '';
    $('#exercise-tips-list').innerHTML = '';
    $('#steps-list').innerHTML = '';
    
    // Clear image
    const imageInput = $('#exercise-image');
    if (imageInput) {
        imageInput.value = '';
        imageInput.removeAttribute('data-existing-image');
        const preview = imageInput.parentNode.querySelector('.current-image-preview');
        if (preview) preview.remove();
    }
}

async editExercise(exerciseType) {
    if (!exerciseType) {
        show('Exercise type is required', 'warning');
        return;
    }

    console.log('editExercise called with:', exerciseType);

    try {
        // Set selector value
        const select = $('#exercise-select');
        if (select) {
            select.value = exerciseType;
            select.style.display = 'block';
            console.log('Exercise selector set to:', exerciseType);
        } else {
            console.error('exercise-select element not found');
        }

        // Change button back to update mode
        const createBtn = $('#btn-create-exercise');
        if (createBtn) {
            createBtn.innerHTML = '<i class="bi bi-save me-1"></i>Save Changes';
            createBtn.id = 'btn-update-exercise';
            createBtn.onclick = () => this.updateExercise();
        }

        // Ensure update button exists and is in correct state
        const updateBtn = $('#btn-update-exercise');
        if (updateBtn) {
            updateBtn.innerHTML = '<i class="bi bi-save me-1"></i>Save Changes';
            updateBtn.style.display = 'block';
        } else {
            console.error('btn-update-exercise element not found');
        }

        // Load exercise data
        console.log('Loading exercise data for:', exerciseType);
        await this.loadExerciseData(exerciseType);

        // Scroll to form - scroll to Hero Section card (first form card after table)
        const heroCard = document.querySelector('#exercises-table-section')?.nextElementSibling;
        if (heroCard) {
            heroCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } else {
            // Fallback to first admin-content-card
            const firstCard = document.querySelector('.admin-content-card');
            if (firstCard) {
                firstCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        show('Exercise loaded for editing', 'success');
    } catch (error) {
        console.error('Failed to load exercise for editing:', error);
        show('Failed to load exercise data: ' + (error.message || 'Unknown error'), 'danger');
    }
}

async createExercise() {
    try {
        const payload = this.buildExercisePayload('');
        
        // Client-side guards
        if (!payload.hero.title || payload.hero.title.length < 3) {
            show('Hero title is required (min 3 chars)', 'danger');
            return;
        }
        if (!payload.overview.title || payload.overview.title.length < 3) {
            show('Overview title is required (min 3 chars)', 'danger');
            return;
        }
        if (payload.overview.duration < 0 || payload.overview.duration > 300) {
            show('Duration must be between 0 and 300 minutes', 'danger');
            return;
        }
        if (payload.overview.rest_time_seconds < 0 || payload.overview.rest_time_seconds > 600) {
            show('Rest time must be between 0 and 600 seconds', 'danger');
            return;
        }
        for (const s of payload.steps) {
            if (!s.title || s.title.length < 1) {
                show('Each step must have a title', 'danger');
                return;
            }
            if (s.duration < 0 || s.reps < 0) {
                show('Step duration/reps must be non-negative', 'danger');
                return;
            }
        }
        
        const files = this.collectExerciseFiles();
        const result = await AdminAPI.createExercise(payload, files);
        show('Exercise created successfully');
        
        // Reload table and dropdown
        this.loadExercisesTable();
        this.populateExerciseDropdown();
        
        // Reset form
        this.clearExerciseForm();
        
        // Change button back to update
        const createBtn = $('#btn-create-exercise');
        if (createBtn) {
            createBtn.innerHTML = '<i class="bi bi-save me-1"></i>Save Changes';
            createBtn.id = 'btn-update-exercise';
            createBtn.onclick = () => this.updateExercise();
        }
        
        // Show exercise selector
        const select = $('#exercise-select');
        if (select) {
            select.style.display = 'block';
        }
    } catch (error) {
        console.error('Failed to create exercise:', error);
        show('Failed to create exercise', 'danger');
    }
}

async deleteExercise(exerciseType) {
    if (!confirm('Are you sure you want to delete this exercise? This action cannot be undone.')) {
        return;
    }

    try {
        await AdminAPI.deleteExercise(exerciseType);
        show('Exercise deleted successfully');
        this.loadExercisesTable();
        this.populateExerciseDropdown();
        
        // Clear form if deleted exercise was selected
        if (this.currentExercise === exerciseType) {
            this.clearExerciseForm();
            const select = $('#exercise-select');
            if (select) select.value = '';
        }
    } catch (error) {
        console.error('Failed to delete exercise:', error);
        show('Failed to delete exercise', 'danger');
    }
}
}

// User Management Module
class UserManager {
constructor() {
    this.usersData = [];
    this.init();
}

init() {
    this.attachEventListeners();
    this.loadUsers();
}

attachEventListeners() {
    // Search and filters
    const searchInput = document.getElementById('user-search');
    const roleFilter = document.getElementById('user-role-filter');
    const statusFilter = document.getElementById('user-status-filter');
    const addBtn = document.getElementById('btn-add-user');
    const saveBtn = document.getElementById('btn-save-user');
    const tbody = document.getElementById('users-tbody');
    
    if (searchInput) {
        searchInput.addEventListener('input', () => this.renderUsersTable(this.filterUsers()));
    }
    
    if (roleFilter) {
        roleFilter.addEventListener('change', () => this.renderUsersTable(this.filterUsers()));
    }
    
    if (statusFilter) {
        statusFilter.addEventListener('change', () => this.renderUsersTable(this.filterUsers()));
    }

    // Add user button
    if (addBtn) {
        addBtn.addEventListener('click', () => this.openUserModal(null));
    }

    // Save user button
    if (saveBtn) {
        saveBtn.addEventListener('click', () => this.saveUserFromModal());
    }

    // Table actions
    if (tbody) {
        tbody.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-action]');
            if (!btn) return;
            
            const id = Number(btn.getAttribute('data-id'));
            if (btn.getAttribute('data-action') === 'edit') {
                const user = this.usersData.find(u => u.id === id);
                if (user) this.openUserModal(user);
            } else if (btn.getAttribute('data-action') === 'delete') {
                if (confirm('Are you sure you want to delete this user?')) {
                    this.deleteUser(id);
                }
            }
        });
    }
}

async loadUsers() {
    try {
        console.log('Loading users...');
        this.usersData = await AdminAPI.getUsers();
        console.log('Users loaded:', this.usersData);
        
        if (!this.usersData || !Array.isArray(this.usersData)) {
            console.error('Invalid users data:', this.usersData);
            this.usersData = [];
        }
        
        const filtered = this.filterUsers();
        console.log('Filtered users:', filtered);
        this.renderUsersTable(filtered);
    } catch (error) {
        console.error('Failed to load users:', error);
        show('Failed to load users: ' + error.message, 'danger');
        
        // Show error in table
        const tbody = document.getElementById('users-tbody');
        if (tbody) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <div class="text-danger">
                            <i class="bi bi-exclamation-triangle" style="font-size: 2rem; display: block; margin-bottom: 0.5rem;"></i>
                            Error loading users: ${error.message}
                        </div>
                    </td>
                </tr>
            `;
        }
    }
}

renderUsersTable(list) {
    const tbody = document.getElementById('users-tbody');
    const count = document.getElementById('users-count');
    
    if (!tbody) {
        console.error('users-tbody element not found');
        return;
    }
    
    if (!count) {
        console.error('users-count element not found');
        return;
    }

    if (!list || list.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-5">
                    <div class="text-muted">
                        <i class="bi bi-inbox" style="font-size: 2rem; display: block; margin-bottom: 0.5rem;"></i>
                        No users found
                    </div>
                </td>
            </tr>
        `;
        count.textContent = '0 users';
        return;
    }

    tbody.innerHTML = list.map(u => `
        <tr>
            <td style="padding: 1rem;">${u.id}</td>
            <td style="padding: 1rem;">${u.name || '-'}</td>
            <td style="padding: 1rem;">${u.email || '-'}</td>
            <td style="padding: 1rem;">${u.phone || '-'}</td>
            <td style="padding: 1rem;">
                <span class="badge ${u.role==='admin'?'bg-secondary':'bg-info'}" style="padding: 0.375rem 0.75rem; border-radius: 6px;">
                    ${u.role || 'user'}
                </span>
            </td>
            <td style="padding: 1rem;">
                <span class="badge ${u.status==='active'?'bg-success':'bg-warning'}" style="padding: 0.375rem 0.75rem; border-radius: 6px;">
                    ${u.status || 'active'}
                </span>
            </td>
            <td class="text-end" style="padding: 1rem;">
                <button class="admin-btn admin-btn-primary btn-sm me-2" data-action="edit" data-id="${u.id}">
                    <i class="bi bi-pencil me-1"></i>Edit
                </button>
                <button class="admin-btn btn-sm" style="background: var(--danger-color); color: white;" data-action="delete" data-id="${u.id}">
                    <i class="bi bi-trash me-1"></i>Delete
                </button>
            </td>
        </tr>
    `).join('');
    
    count.textContent = `${list.length} user${list.length !== 1 ? 's' : ''}`;
}

filterUsers() {
    const term = (document.getElementById('user-search')?.value || '').toLowerCase();
    const role = document.getElementById('user-role-filter')?.value;
    const status = document.getElementById('user-status-filter')?.value;
    
    return this.usersData.filter(u => {
        const matchesTerm = !term || u.name.toLowerCase().includes(term) || u.email.toLowerCase().includes(term);
        const matchesRole = !role || u.role === role;
        const matchesStatus = !status || u.status === status;
        return matchesTerm && matchesRole && matchesStatus;
    });
}

openUserModal(user) {
    const modalEl = document.getElementById('userModal');
    console.log("User", user);
    if (!modalEl) {
        console.error('userModal element not found');
        return;
    }
    const modal = new bootstrap.Modal(modalEl);
    const modalLabel = document.getElementById('userModalLabel');
    if (modalLabel) {
        modalLabel.innerHTML = user ? '<i class="bi bi-person me-2"></i>Edit User' : '<i class="bi bi-person-plus me-2"></i>Add User';
    }
    
    // Set form values
    const idInput = document.getElementById('user-id');
    const nameInput = document.getElementById('user-name');
    const emailInput = document.getElementById('user-email');
    const passwordInput = document.getElementById('user-password');
    const phoneInput = document.getElementById('user-phone');
    const roleInput = document.getElementById('user-role');
    const statusInput = document.getElementById('user-status');
    
    if (idInput) idInput.value = user ? user.id : '';
    if (nameInput) nameInput.value = user ? user.name : '';
    if (emailInput) emailInput.value = user ? user.email : '';
    if (passwordInput) passwordInput.value = ''; // Always clear password field for security
    if (phoneInput) phoneInput.value = user ? (user.phone || '') : '';
    if (roleInput) roleInput.value = user ? user.role : 'user';
    if (statusInput) statusInput.value = user ? user.status : 'active';
    
    modal.show();
}

async saveUserFromModal() {
    try {
        const id = document.getElementById('user-id').value.trim();
        const name = document.getElementById('user-name').value.trim();
        const email = document.getElementById('user-email').value.trim();
        const password = document.getElementById('user-password').value.trim();

        const phone = document.getElementById('user-phone').value.trim();
        const role = document.getElementById('user-role').value;
        const status = document.getElementById('user-status').value;
        console.log("User Data", { name, email, password, phone, role, status });

            if (!name || name.length < 2) { show('Valid name is required', 'danger'); return; }
            if (!email || !/^([^\s@]+)@([^\s@]+)\.[^\s@]+$/.test(email)) { show('Valid email is required', 'danger'); return; }
            if (!id && (!password || password.length < 6)) { show('Password (min 6) required for new user', 'danger'); return; }
            if (password && password.length < 6) { show('Password must be at least 6 characters', 'danger'); return; }
            if (!['user','admin'].includes(role)) { show('Role must be user or admin', 'danger'); return; }
            if (!['active','inactive'].includes(status)) { show('Status must be active or inactive', 'danger'); return; }

        const userData = { name, email, password, phone, role, status };
        if (id) userData.id = id;

        await AdminAPI.saveUser(userData);
        
        bootstrap.Modal.getInstance(document.getElementById('userModal'))?.hide();
        await this.loadUsers()

        show('User saved successfully');
    } catch (error) {
        console.error('Failed to save user:', error);
        show('Failed to save user', 'danger');
    }
}

async deleteUser(id) {
    try {
        await AdminAPI.deleteUser(id);
        await this.loadUsers();
        show('User deleted successfully');
    } catch (error) {
        console.error('Failed to delete user:', error);
        show('Failed to delete user', 'danger');
    }
}
}

// Sidebar Management
class SidebarManager {
constructor() {
    this.init();
}

init() {
    const toggleIcon = document.getElementById('arrow-open');
    if (!toggleIcon) return;

    toggleIcon.addEventListener('click', (e) => {
        const sidebar = document.querySelector('.sidebar');
        if (!sidebar) return;
        
        sidebar.classList.toggle('toggle-sidebar');
        toggleIcon.classList.toggle('toggle');
    });

    // Ensure correct state on resize
    window.addEventListener('resize', () => {
        const sidebar = document.querySelector('.sidebar');
        if (!sidebar) return;
        
        if (window.innerWidth > 768) {
            sidebar.classList.remove('toggle-sidebar');
            toggleIcon.classList.remove('toggle');
        }
    });
}
}

// Main AdminDashboard class
class AdminDashboard {
constructor() {
    this.dietManager = null;
    this.exerciseManager = null;
    this.userManager = null;
    this.sidebarManager = null;
    this.init();
}

init() {
    // Initialize sidebar first
    this.sidebarManager = new SidebarManager();

    // Initialize managers based on current page
    const currentPath = window.location.pathname;
    const currentUrl = window.location.href;
    
    console.log('Current path:', currentPath);
    console.log('Current URL:', currentUrl);
    
    if (currentPath.includes('diet-management') || currentUrl.includes('diet-management')) {
        console.log('Initializing DietManager');
        this.dietManager = new DietManager();
        // Make it globally accessible for onclick handlers
        window.dietManager = this.dietManager;
    } else if (currentPath.includes('exercise-management') || currentUrl.includes('exercise-management')) {
        console.log('Initializing ExerciseManager');
        this.exerciseManager = new ExerciseManager();
        // Make it globally accessible for onclick handlers
        window.exerciseManager = this.exerciseManager;
    } else if (currentPath.includes('user-management') || currentUrl.includes('user-management')) {
        console.log('Initializing UserManager');
        this.userManager = new UserManager();
    } else {
        console.log('No specific manager initialized for path:', currentPath);
    }
}
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
new AdminDashboard();
});

// Export for potential use in other modules
export { AdminDashboard, DietManager, ExerciseManager, UserManager, AdminAPI };

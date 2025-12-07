<?php
$pageTitle = 'Diet Management';
$currentPage = 'diet';
$additionalCSS = [public_path('Admin-control.css')];
$additionalJS = [public_path('AdminDashboard.js')];

ob_start();
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 fw-bold" style="color: var(--primary-color);">Diet Plans Management</h1>
        <p class="text-muted mb-0">Manage and edit diet plan content</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" id="btn-add-new-diet" class="admin-btn admin-btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Add New Diet Plan
        </button>
        <label for="diet-select" class="form-label m-0 fw-semibold">Select Diet:</label>
        <select id="diet-select" class="form-select admin-form-control" style="min-width:200px">
            <option value="keto" selected>Keto Diet</option>
            <option value="vegan">Vegan Diet</option>
            <option value="mediterranean">Mediterranean Diet</option>
            <option value="low-carb">Low-Carb Diet</option>
        </select>
    </div>
</div>

<!-- Diet Plans Table -->
<div class="admin-content-card mb-4" id="diets-table-section">
    <div class="admin-content-card-header">
        <h2 class="admin-content-card-title mb-0">
            <i class="bi bi-table me-2"></i>All Diet Plans
        </h2>
    </div>
    <div class="admin-content-card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="diets-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Diet Type</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="diets-table-body">
                    <tr>
                        <td colspan="5" class="text-center text-muted">Loading diet plans...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Hero Section -->
<div class="admin-content-card mb-4">
    <div class="admin-content-card-header">
        <h2 class="admin-content-card-title mb-0">
            <i class="bi bi-stars me-2"></i>Hero Section
        </h2>
    </div>
    <div class="admin-content-card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="admin-form-label">Title</label>
                <input id="hero-title" type="text" class="admin-form-control" placeholder="Keto Diet">
            </div>
            <div class="col-12">
                <label class="admin-form-label">Subtitle</label>
                <textarea id="hero-subtitle" class="admin-form-control" rows="3" placeholder="Low-carb, high-fat diet for weight loss and health"></textarea>
            </div>
        </div>
    </div>
</div>

<!-- Overview Section -->
<div class="admin-content-card mb-4">
    <div class="admin-content-card-header">
        <h2 class="admin-content-card-title mb-0">
            <i class="bi bi-info-circle me-2"></i>Overview
        </h2>
    </div>
    <div class="admin-content-card-body">
        <div class="row g-3">
            <div class="col-12">
                <label class="admin-form-label">Overview Title</label>
                <input id="overview-title" type="text" class="admin-form-control" placeholder="About the Keto Diet">
            </div>
            <div class="col-12">
                <label class="admin-form-label">Overview Text</label>
                <textarea id="overview-text" class="admin-form-control" rows="5" placeholder="The ketogenic diet is a high-fat, adequate-protein, low-carbohydrate diet..."></textarea>
            </div>
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <label class="admin-form-label mb-0">Features</label>
                    <button type="button" id="btn-add-feature" class="admin-btn admin-btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Add Feature
                    </button>
                </div>
                <div id="features-list" class="vstack gap-2"></div>
            </div>
        </div>
    </div>
</div>

<!-- Foods Section -->
<div class="admin-content-card mb-4">
    <div class="admin-content-card-header">
        <h2 class="admin-content-card-title mb-0">
            <i class="bi bi-egg-fried me-2"></i>Foods
        </h2>
    </div>
    <div class="admin-content-card-body">
        <div class="row g-4">
            <div class="col-12 col-md-6">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <label class="admin-form-label mb-0">
                        <i class="bi bi-check-circle text-success me-1"></i>Foods to Eat
                    </label>
                    <button type="button" id="btn-add-allowed" class="admin-btn admin-btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Add
                    </button>
                </div>
                <div id="allowed-list" class="vstack gap-2"></div>
            </div>
            <div class="col-12 col-md-6">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <label class="admin-form-label mb-0">
                        <i class="bi bi-x-circle text-danger me-1"></i>Foods to Avoid
                    </label>
                    <button type="button" id="btn-add-avoid" class="admin-btn admin-btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Add
                    </button>
                </div>
                <div id="avoid-list" class="vstack gap-2"></div>
            </div>
        </div>
    </div>
</div>

<!-- Weekly Meal Plan -->
<div class="admin-content-card mb-4">
    <div class="admin-content-card-header">
        <h2 class="admin-content-card-title mb-0">
            <i class="bi bi-calendar-week me-2"></i>Weekly Meal Plan
        </h2>
        <small class="text-muted">Fill breakfast, lunch, and dinner for each day</small>
    </div>
    <div class="admin-content-card-body">
        <div class="row g-3" id="week-plan"></div>
    </div>
</div>

<!-- Recipes Section -->
<div class="admin-content-card mb-4">
    <div class="admin-content-card-header">
        <h2 class="admin-content-card-title mb-0">
            <i class="bi bi-book me-2"></i>Recipes
        </h2>
        <button id="btn-add-recipe" class="admin-btn admin-btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Add Recipe
        </button>
    </div>
    <div class="admin-content-card-body">
        <div id="recipes-list" class="row g-4"></div>
    </div>
</div>

<!-- Tips Section -->
<div class="admin-content-card mb-4">
    <div class="admin-content-card-header">
        <h2 class="admin-content-card-title mb-0">
            <i class="bi bi-lightbulb me-2"></i>Tips for Success
        </h2>
        <button type="button" id="btn-add-tip" class="admin-btn admin-btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Add Tip
        </button>
    </div>
    <div class="admin-content-card-body">
        <div id="tips-list" class="vstack gap-2"></div>
    </div>
</div>

<!-- Action Buttons -->
<div class="d-flex justify-content-end gap-3 mb-4">
    <a href="<?= route("admin-control") ?>" class="admin-btn" style="background: var(--bg-tertiary); color: var(--text-primary);">
        <i class="bi bi-arrow-left me-1"></i>Cancel
    </a>
    <button id="btn-update-diet" class="admin-btn admin-btn-primary">
        <i class="bi bi-save me-1"></i>Save Changes
    </button>
</div>

<?php
$content = ob_get_clean();
include base_path('views/admin/dashboard-layout.php');
?>


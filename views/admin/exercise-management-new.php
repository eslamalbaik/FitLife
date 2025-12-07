<?php
$pageTitle = 'Exercise Management';
$currentPage = 'exercise';
$additionalCSS = [public_path('Admin-control.css')];
$additionalJS = [public_path('AdminDashboard.js')];

ob_start();
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 fw-bold" style="color: var(--primary-color);">Exercise Management</h1>
        <p class="text-muted mb-0">Manage and edit exercise content</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" id="btn-add-new-exercise" class="admin-btn admin-btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Add New Exercise
        </button>
        <label for="exercise-select" class="form-label m-0 fw-semibold">Select Exercise:</label>
        <select id="exercise-select" class="form-select admin-form-control" style="min-width:220px">
            <option value="">Select an exercise...</option>
        </select>
    </div>
</div>

<!-- Exercises Table -->
<div class="admin-content-card mb-4" id="exercises-table-section">
    <div class="admin-content-card-header">
        <h2 class="admin-content-card-title mb-0">
            <i class="bi bi-table me-2"></i>All Exercises
        </h2>
    </div>
    <div class="admin-content-card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="exercises-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Difficulty</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="exercises-table-body">
                    <tr>
                        <td colspan="7" class="text-center text-muted">Loading exercises...</td>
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
                <input id="exercise-hero-title" type="text" class="admin-form-control" placeholder="Exercise Name">
            </div>
            <div class="col-12">
                <label class="admin-form-label">Subtitle</label>
                <textarea id="exercise-hero-subtitle" class="admin-form-control" rows="3" placeholder="Exercise description..."></textarea>
            </div>
        </div>
    </div>
</div>

<!-- Exercise Details -->
<div class="admin-content-card mb-4">
    <div class="admin-content-card-header">
        <h2 class="admin-content-card-title mb-0">
            <i class="bi bi-info-circle me-2"></i>Exercise Details
        </h2>
    </div>
    <div class="admin-content-card-body">
        <div class="row g-3">
            <div class="col-12">
                <label class="admin-form-label">Overview Title</label>
                <input id="exercise-overview-title" type="text" class="admin-form-control" placeholder="About this Exercise">
            </div>
            <div class="col-12">
                <label class="admin-form-label">Overview Description</label>
                <textarea id="exercise-overview-text" class="admin-form-control" rows="4" placeholder="Detailed exercise description..."></textarea>
            </div>
            <div class="col-12 col-md-3">
                <label class="admin-form-label">Difficulty Level</label>
                <select id="exercise-difficulty" class="admin-form-control">
                    <option value="beginner">Beginner</option>
                    <option value="intermediate">Intermediate</option>
                    <option value="advanced">Advanced</option>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label class="admin-form-label">Duration (minutes)</label>
                <input id="exercise-duration" type="number" class="admin-form-control" placeholder="30">
            </div>
            <div class="col-12 col-md-3">
                <label class="admin-form-label">Category</label>
                <select id="exercise-category" class="admin-form-control">
                    <option value="cardio">Cardio</option>
                    <option value="strength">Strength</option>
                    <option value="flexibility">Flexibility</option>
                    <option value="core">Core & Abs</option>
                    <option value="upper-body">Upper Body</option>
                    <option value="lower-body">Lower Body</option>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label class="admin-form-label">Sets</label>
                <input id="exercise-sets" type="text" class="admin-form-control" placeholder="3-4 sets" value="3-4 sets">
            </div>
            <div class="col-12 col-md-4">
                <label class="admin-form-label">Rest Time (seconds)</label>
                <input id="exercise-rest-time" type="number" class="admin-form-control" placeholder="45" value="45">
            </div>
            <div class="col-12 col-md-4">
                <label class="admin-form-label">Frequency</label>
                <input id="exercise-frequency" type="text" class="admin-form-control" placeholder="2-3 times per week" value="2-3 times per week">
            </div>
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <label class="admin-form-label mb-0">Benefits</label>
                    <button type="button" id="btn-add-benefit" class="admin-btn admin-btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Add Benefit
                    </button>
                </div>
                <div id="benefits-list" class="vstack gap-2"></div>
            </div>
            <div class="col-12">
                <label class="admin-form-label">Target Muscles (one per line)</label>
                <textarea id="exercise-muscles" class="admin-form-control" rows="3" placeholder="Abs\nCore\nBack"></textarea>
            </div>
        </div>
    </div>
</div>

<!-- Exercise Steps -->
<div class="admin-content-card mb-4">
    <div class="admin-content-card-header">
        <h2 class="admin-content-card-title mb-0">
            <i class="bi bi-list-ol me-2"></i>Exercise Steps
        </h2>
        <button type="button" id="btn-add-step" class="admin-btn admin-btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Add Step
        </button>
    </div>
    <div class="admin-content-card-body">
        <div id="steps-list" class="vstack gap-3"></div>
    </div>
</div>

<!-- Equipment -->
<div class="admin-content-card mb-4">
    <div class="admin-content-card-header">
        <h2 class="admin-content-card-title mb-0">
            <i class="bi bi-tools me-2"></i>Equipment
        </h2>
    </div>
    <div class="admin-content-card-body">
        <div class="row g-4">
            <div class="col-12 col-md-6">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <label class="admin-form-label mb-0">Required Equipment</label>
                    <button type="button" id="btn-add-equipment" class="admin-btn admin-btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Add
                    </button>
                </div>
                <div id="equipment-list" class="vstack gap-2"></div>
            </div>
            <div class="col-12 col-md-6">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <label class="admin-form-label mb-0">Optional Equipment</label>
                    <button type="button" id="btn-add-optional-equipment" class="admin-btn admin-btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Add
                    </button>
                </div>
                <div id="optional-equipment-list" class="vstack gap-2"></div>
            </div>
        </div>
    </div>
</div>

<!-- Media -->
<div class="admin-content-card mb-4">
    <div class="admin-content-card-header">
        <h2 class="admin-content-card-title mb-0">
            <i class="bi bi-image me-2"></i>Media
        </h2>
    </div>
    <div class="admin-content-card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="admin-form-label">Exercise Image</label>
                <input type="file" accept="image/*" class="admin-form-control" id="exercise-image">
            </div>
            <div class="col-12 col-md-6">
                <label class="admin-form-label">Video URL</label>
                <input type="url" class="admin-form-control" id="exercise-video" placeholder="https://...">
            </div>
        </div>
    </div>
</div>

<!-- Tips -->
<div class="admin-content-card mb-4">
    <div class="admin-content-card-header">
        <h2 class="admin-content-card-title mb-0">
            <i class="bi bi-lightbulb me-2"></i>Exercise Tips
        </h2>
        <button type="button" id="btn-add-exercise-tip" class="admin-btn admin-btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Add Tip
        </button>
    </div>
    <div class="admin-content-card-body">
        <div id="exercise-tips-list" class="vstack gap-2"></div>
    </div>
</div>

<!-- Action Buttons -->
<div class="d-flex justify-content-end gap-3 mb-4">
    <a href="<?= route("admin-control") ?>" class="admin-btn" style="background: var(--bg-tertiary); color: var(--text-primary);">
        <i class="bi bi-arrow-left me-1"></i>Cancel
    </a>
    <button id="btn-update-exercise" class="admin-btn admin-btn-primary">
        <i class="bi bi-save me-1"></i>Save Changes
    </button>
</div>

<?php
$content = ob_get_clean();
include base_path('views/admin/dashboard-layout.php');
?>


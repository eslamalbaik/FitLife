<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin | Exercise Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= public_path('Admin-control.css') ?>">
</head>
<body>
  
  <div class="sidebar fixed-top h-100 bg-white p-3">
    <h1 class="h5">Admin Control</h1>
    <?php include base_path('views/admin/sidebar.php'); ?>
  </div>

  <!-- Exercise Page Control -->
  <div id="exercises-container" class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="h5 m-0">Exercise Page Control</h1>
      <div class="d-flex align-items-center gap-2">
        <label for="exercise-select" class="form-label m-0">Exercise</label>
        <select id="exercise-select" class="form-select" style="min-width:180px">
          <option value="">Select an exercise...</option>
        </select>
      </div>
    </div>

    <!-- Hero -->
    <div class="card shadow-sm mb-3">
      <div class="card-header">Hero</div>
      <div class="card-body row g-3">
        <div class="col-12 col-md-6">
          <label class="form-label">Title</label>
          <input id="exercise-hero-title" type="text" class="form-control" placeholder="Exercise Name">
        </div>
        <div class="col-12">
          <label class="form-label">Subtitle</label>
          <textarea id="exercise-hero-subtitle" class="form-control" rows="2" placeholder="Exercise description..."></textarea>
        </div>
      </div>
    </div>

    <!-- Exercise Details -->
    <div class="card shadow-sm mb-3">
      <div class="card-header">Exercise Details</div>
      <div class="card-body row g-3">
        <div class="col-12">
          <label class="form-label">Overview Title</label>
          <input id="exercise-overview-title" type="text" class="form-control" placeholder="About this Exercise">
        </div>
        <div class="col-12">
          <label class="form-label">Overview Description</label>
          <textarea id="exercise-overview-text" class="form-control" rows="4" placeholder="Detailed exercise description..."></textarea>
        </div>
        <div class="col-12 col-md-4">
          <label class="form-label">Difficulty Level</label>
          <select id="exercise-difficulty" class="form-select">
            <option value="beginner">Beginner</option>
            <option value="intermediate">Intermediate</option>
            <option value="advanced">Advanced</option>
          </select>
        </div>
        <div class="col-12 col-md-4">
          <label class="form-label">Duration (minutes)</label>
          <input id="exercise-duration" type="number" class="form-control" placeholder="30">
        </div>
        <div class="col-12 col-md-4">
          <label class="form-label">Category</label>
          <select id="exercise-category" class="form-select">
            <option value="cardio">Cardio</option>
            <option value="strength">Strength</option>
            <option value="flexibility">Flexibility</option>
            <option value="core">Core & Abs</option>
            <option value="upper-body">Upper Body</option>
            <option value="lower-body">Lower Body</option>
          </select>
        </div>
        <div class="col-12 col-md-4">
          <label class="form-label">Sets</label>
          <select id="exercise-sets" class="form-select">
            <option value="2-3 sets">2-3 sets</option>
            <option value="3-4 sets">3-4 sets</option>
            <option value="4-5 sets">4-5 sets</option>
            <option value="5+ sets">5+ sets</option>
          </select>
        </div>
        <div class="col-12 col-md-4">
          <label class="form-label">Rest Time</label>
          <select id="exercise-rest-time" class="form-select">
            <option value="30">30 seconds</option>
            <option value="45">45 seconds</option>
            <option value="60">60 seconds</option>
            <option value="90">90 seconds</option>
            <option value="120">2 minutes</option>
          </select>
        </div>
        <div class="col-12 col-md-4">
          <label class="form-label">Frequency</label>
          <select id="exercise-frequency" class="form-select">
            <option value="1-2 times per week">1-2 times per week</option>
            <option value="2-3 times per week">2-3 times per week</option>
            <option value="3-4 times per week">3-4 times per week</option>
            <option value="4-5 times per week">4-5 times per week</option>
            <option value="Daily">Daily</option>
          </select>
        </div>
        <div class="col-12">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label m-0">Benefits</label>
            <button type="button" id="btn-add-benefit" class="btn btn-sm btn-outline-primary">Add Benefit</button>
          </div>
          <div id="benefits-list" class="vstack gap-2"></div>
        </div>
        <div class="col-12">
          <label class="form-label">Target Muscles (one per line)</label>
          <textarea id="exercise-muscles" class="form-control" rows="3" placeholder="Abs\nCore\nBack"></textarea>
        </div>
      </div>
    </div>

    <!-- Exercise Steps -->
    <div class="card shadow-sm mb-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Exercise Steps</span>
        <button type="button" id="btn-add-step" class="btn btn-sm btn-outline-primary">Add Step</button>
      </div>
      <div class="card-body">
        <div id="steps-list" class="vstack gap-3"></div>
      </div>
    </div>

    <!-- Equipment -->
    <div class="card shadow-sm mb-3">
      <div class="card-header">Equipment</div>
      <div class="card-body row g-3">
        <div class="col-12 col-md-6">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label m-0">Required Equipment</label>
            <button type="button" id="btn-add-equipment" class="btn btn-sm btn-outline-primary">Add Item</button>
          </div>
          <div id="equipment-list" class="vstack gap-2"></div>
        </div>
        <div class="col-12 col-md-6">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label m-0">Optional Equipment</label>
            <button type="button" id="btn-add-optional-equipment" class="btn btn-sm btn-outline-primary">Add Item</button>
          </div>
          <div id="optional-equipment-list" class="vstack gap-2"></div>
        </div>
      </div>
    </div>

    <!-- Media -->
    <div class="card shadow-sm mb-3">
      <div class="card-header">Media</div>
      <div class="card-body row g-3">
        <div class="col-12 col-md-6">
          <label class="form-label">Image File</label>
          <input type="file" accept="image/*" class="form-control" id="exercise-image">
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label">Video URL</label>
          <input type="url" class="form-control" id="exercise-video" placeholder="https://...">
        </div>
      </div>
    </div>

    <!-- Tips -->
    <div class="card shadow-sm mb-5">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Exercise Tips</span>
        <button type="button" id="btn-add-exercise-tip" class="btn btn-sm btn-outline-primary">Add Tip</button>
      </div>
      <div class="card-body vstack gap-2" id="exercise-tips-list"></div>
    </div>
    
    <button id="btn-update-exercise" class="btn btn-primary">Update Exercise</button>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script type="module" src="<?= public_path('AdminDashboard.js') ?>"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin | Diet Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= public_path('Admin-control.css') ?>">
</head>
<body>
  <div class="sidebar fixed-top h-100 bg-white p-3">
    <h1 class="h5">Admin Control</h1>
    <?php include base_path('views/admin/sidebar.php'); ?>
  </div>

  <!-- Diet Page Control -->
  <div id="diets-container" class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="h5 m-0">Diet Page Control</h1>
      <div class="d-flex align-items-center gap-2">
        <label for="diet-select" class="form-label m-0">Diet</label>
        <select id="diet-select" class="form-select" style="min-width:180px">
          <option value="keto" selected>keto</option>
          <option value="vegan">vegan</option>
          <option value="mediterranean">mediterranean</option>
          <option value="low-carb">low-carb</option>
        </select>
      </div>
    </div>

    <!-- Hero -->
    <div class="card shadow-sm mb-3">
      <div class="card-header">Hero</div>
      <div class="card-body row g-3">
        <div class="col-12 col-md-6">
          <label class="form-label">Title</label>
          <input id="hero-title" type="text" class="form-control" placeholder="Keto Diet">
        </div>
        <div class="col-12">
          <label class="form-label">Subtitle</label>
          <textarea id="hero-subtitle" class="form-control" rows="2" placeholder="Low-carb, high-fat ..."></textarea>
        </div>
      </div>
    </div>

    <!-- Overview -->
    <div class="card shadow-sm mb-3">
      <div class="card-header">Overview</div>
      <div class="card-body row g-3">
        <div class="col-12">
          <label class="form-label">Overview Title</label>
          <input id="overview-title" type="text" class="form-control" placeholder="About the Keto Diet">
        </div>
        <div class="col-12">
          <label class="form-label">Overview Paragraph</label>
          <textarea id="overview-text" class="form-control" rows="5" placeholder="The ketogenic diet is ..."></textarea>
        </div>
        <div class="col-12">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label m-0">Overview Features</label>
            <button type="button" id="btn-add-feature" class="btn btn-sm btn-outline-primary">Add Feature</button>
          </div>
          <div id="features-list" class="vstack gap-2"></div>
        </div>
      </div>
    </div>

    <!-- Foods -->
    <div class="card shadow-sm mb-3">
      <div class="card-header">Foods</div>
      <div class="card-body row g-3">
        <div class="col-12 col-md-6">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label m-0">Foods to Eat</label>
            <button type="button" id="btn-add-allowed" class="btn btn-sm btn-outline-primary">Add Item</button>
          </div>
          <div id="allowed-list" class="vstack gap-2"></div>
        </div>
        <div class="col-12 col-md-6">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label m-0">Foods to Avoid</label>
            <button type="button" id="btn-add-avoid" class="btn btn-sm btn-outline-primary">Add Item</button>
          </div>
          <div id="avoid-list" class="vstack gap-2"></div>
        </div>
      </div>
    </div>

    <!-- Weekly Meal Plan -->
    <div class="card shadow-sm mb-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Weekly Meal Plan</span>
        <small class="text-muted">Fill breakfast/lunch/dinner for each day</small>
      </div>
      <div class="card-body">
        <div class="row g-3" id="week-plan"></div>
      </div>
    </div>

    <!-- Recipes -->
    <div class="card shadow-sm mb-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Recipes</span>
        <button id="btn-add-recipe" class="btn btn-sm btn-success">Add Recipe</button>
      </div>
      <div class="card-body">
        <div id="recipes-list" class="row g-3"></div>
      </div>
    </div>

    <!-- Tips -->
    <div class="card shadow-sm mb-5">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Tips</span>
        <button type="button" id="btn-add-tip" class="btn btn-sm btn-outline-primary">Add Tip</button>
      </div>
      <div class="card-body vstack gap-2" id="tips-list"></div>
    </div>
    
    <button id="btn-update-diet" class="btn btn-primary">Update Diet</button>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script type="module" src="<?= public_path('AdminDashboard.js') ?>"></script>
</body>
</html>

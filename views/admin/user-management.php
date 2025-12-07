<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin | User Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= public_path('Admin-control.css') ?>">
</head>
<body>
  <div class="sidebar fixed-top h-100 bg-white p-3">
    <h1 class="h5">Admin Control</h1>
    <?php include base_path('views/admin/sidebar.php'); ?>
  </div>

  <!-- User Page Control -->
  <div id="users-container" class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="h5 m-0">User Page Control</h1>
      <div class="d-flex gap-2">
        <input  autocomplete="off" id="user-search" type="text" class="form-control" placeholder="Search name/email..." style="min-width:220px">
        <select id="user-role-filter" class="form-select">
          <option value="">All Roles</option>
          <option value="user">User</option>
          <option value="admin">Admin</option>
        </select>
        <select id="user-status-filter" class="form-select">
          <option value="">All Status</option>
          <option value="active">Active</option>
          <option value="suspended">Suspended</option>
        </select>
        <button id="btn-add-user" class="btn btn-success">Add User</button>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Status</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody id="users-tbody"></tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center">
      <small id="users-count" class="text-muted"></small>
      <nav>
        <ul class="pagination pagination-sm m-0" id="users-pagination"></ul>
      </nav>
    </div>

    <!-- Edit/Create User Modal -->
    <div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="userModalLabel">Edit User</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row g-2">
              <input type="hidden" id="user-id">
              <div class="col-12">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" id="user-name">
              </div>
              <div class="col-12">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" id="user-email">
              </div>
              <div class="col-12">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" id="user-password">
              </div>
              <div class="col-6">
                <label class="form-label">Phone</label>
                <input type="text" class="form-control" id="user-phone">
              </div>
              <div class="col-6">
                <label class="form-label">Role</label>
                <select class="form-select" id="user-role">
                  <option value="user">User</option>
                  <option value="admin">Admin</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Status</label>
                <select class="form-select" id="user-status">
                  <option value="active">Active</option>
                  <option value="suspended">Suspended</option>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary" id="btn-save-user">Save</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script type="module" src="<?= public_path('AdminDashboard.js') ?>"></script>
</body>
</html>

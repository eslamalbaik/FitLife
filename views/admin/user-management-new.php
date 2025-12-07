<?php
$pageTitle = 'User Management';
$currentPage = 'user';
$additionalCSS = [public_path('Admin-control.css')];
$additionalJS = [public_path('AdminDashboard.js')];

ob_start();
?>

<script>
// Ensure UserManager is initialized even if path detection fails
document.addEventListener('DOMContentLoaded', function() {
    console.log('User Management page loaded');
    
    // Check if UserManager is already initialized
    if (window.adminDashboard && window.adminDashboard.userManager) {
        console.log('UserManager already initialized');
        return;
    }
    
    // Initialize UserManager if not already done
    if (typeof UserManager !== 'undefined') {
        console.log('Initializing UserManager directly');
        const userManager = new UserManager();
        window.userManager = userManager;
    } else {
        console.error('UserManager class not found');
    }
});
</script>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 fw-bold" style="color: var(--primary-color);">User Management</h1>
        <p class="text-muted mb-0">Manage user accounts and permissions</p>
    </div>
    <button id="btn-add-user" class="admin-btn admin-btn-primary">
        <i class="bi bi-person-plus me-1"></i>Add New User
    </button>
</div>

<!-- Filters -->
<div class="admin-content-card mb-4">
    <div class="admin-content-card-body">
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <label class="admin-form-label">Search</label>
                <input autocomplete="off" id="user-search" type="text" class="admin-form-control" placeholder="Search name/email...">
            </div>
            <div class="col-12 col-md-4">
                <label class="admin-form-label">Role</label>
                <select id="user-role-filter" class="admin-form-control">
                    <option value="">All Roles</option>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="admin-form-label">Status</label>
                <select id="user-status-filter" class="admin-form-control">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- Users Table -->
<div class="admin-content-card">
    <div class="admin-content-card-header">
        <h2 class="admin-content-card-title mb-0">
            <i class="bi bi-people me-2"></i>Users List
        </h2>
        <small id="users-count" class="text-muted">Loading...</small>
    </div>
    <div class="admin-content-card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: var(--bg-secondary);">
                    <tr>
                        <th style="padding: 1rem;">ID</th>
                        <th style="padding: 1rem;">Name</th>
                        <th style="padding: 1rem;">Email</th>
                        <th style="padding: 1rem;">Phone</th>
                        <th style="padding: 1rem;">Role</th>
                        <th style="padding: 1rem;">Status</th>
                        <th class="text-end" style="padding: 1rem;">Actions</th>
                    </tr>
                </thead>
                <tbody id="users-tbody">
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="admin-loading">Loading users...</div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit/Create User Modal -->
<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: var(--border-radius);">
            <div class="modal-header" style="border-bottom: 1px solid var(--border-color);">
                <h5 class="modal-title fw-bold" id="userModalLabel" style="color: var(--primary-color);">
                    <i class="bi bi-person me-2"></i>Edit User
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 1.5rem;">
                <div class="row g-3">
                    <input type="hidden" id="user-id">
                    <div class="col-12">
                        <label class="admin-form-label">Full Name</label>
                        <input type="text" class="admin-form-control" id="user-name" placeholder="John Doe">
                    </div>
                    <div class="col-12">
                        <label class="admin-form-label">Email Address</label>
                        <input type="email" class="admin-form-control" id="user-email" placeholder="user@example.com">
                    </div>
                    <div class="col-12">
                        <label class="admin-form-label">Password <small class="text-muted">(leave empty to keep current)</small></label>
                        <input type="password" class="admin-form-control" id="user-password" placeholder="••••••••">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="admin-form-label">Phone</label>
                        <input type="text" class="admin-form-control" id="user-phone" placeholder="+1234567890">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="admin-form-label">Role</label>
                        <select class="admin-form-control" id="user-role">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="admin-form-label">Status</label>
                        <select class="admin-form-control" id="user-status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid var(--border-color); padding: 1rem 1.5rem;">
                <button type="button" class="admin-btn" style="background: var(--bg-tertiary); color: var(--text-primary);" data-bs-dismiss="modal">
                    Cancel
                </button>
                <button type="button" class="admin-btn admin-btn-primary" id="btn-save-user">
                    <i class="bi bi-save me-1"></i>Save User
                </button>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include base_path('views/admin/dashboard-layout.php');
?>


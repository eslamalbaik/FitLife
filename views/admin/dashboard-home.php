<?php
$pageTitle = 'Dashboard';
$currentPage = 'dashboard';

ob_start();
?>

<!-- Dashboard Stats -->
<div class="admin-dashboard-grid">
    <div class="admin-card">
        <div class="admin-card-header">
            <span class="admin-card-title">Total Users</span>
            <div class="admin-card-icon primary">
                <i class="bi bi-people"></i>
            </div>
        </div>
        <div class="admin-card-value" id="totalUsers">-</div>
        <div class="admin-card-change positive">
            <i class="bi bi-arrow-up"></i>
            <span>12% from last month</span>
        </div>
    </div>
    
    <div class="admin-card">
        <div class="admin-card-header">
            <span class="admin-card-title">Diet Plans</span>
            <div class="admin-card-icon success">
                <i class="bi bi-egg-fried"></i>
            </div>
        </div>
        <div class="admin-card-value">4</div>
        <div class="admin-card-change positive">
            <i class="bi bi-check-circle"></i>
            <span>All active</span>
        </div>
    </div>
    
    <div class="admin-card">
        <div class="admin-card-header">
            <span class="admin-card-title">Exercises</span>
            <div class="admin-card-icon warning">
                <i class="bi bi-activity"></i>
            </div>
        </div>
        <div class="admin-card-value" id="totalExercises">-</div>
        <div class="admin-card-change positive">
            <i class="bi bi-arrow-up"></i>
            <span>Growing library</span>
        </div>
    </div>
    
    <div class="admin-card">
        <div class="admin-card-header">
            <span class="admin-card-title">Active Sessions</span>
            <div class="admin-card-icon danger">
                <i class="bi bi-person-check"></i>
            </div>
        </div>
        <div class="admin-card-value" id="activeSessions">-</div>
        <div class="admin-card-change">
            <i class="bi bi-clock"></i>
            <span>Real-time</span>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="admin-content-card">
    <div class="admin-content-card-header">
        <h2 class="admin-content-card-title">Quick Actions</h2>
    </div>
    <div class="admin-content-card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <a href="<?= route("admin-diet-management") ?>" class="admin-card text-decoration-none d-block">
                    <div class="admin-card-header">
                        <span class="admin-card-title">Manage Diets</span>
                        <div class="admin-card-icon primary">
                            <i class="bi bi-egg-fried"></i>
                        </div>
                    </div>
                    <p class="text-muted mb-0">Edit diet plans, recipes, and meal plans</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="<?= route("admin-exercise-management") ?>" class="admin-card text-decoration-none d-block">
                    <div class="admin-card-header">
                        <span class="admin-card-title">Manage Exercises</span>
                        <div class="admin-card-icon success">
                            <i class="bi bi-activity"></i>
                        </div>
                    </div>
                    <p class="text-muted mb-0">Add and edit exercise instructions</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="<?= route("admin-user-management") ?>" class="admin-card text-decoration-none d-block">
                    <div class="admin-card-header">
                        <span class="admin-card-title">Manage Users</span>
                        <div class="admin-card-icon warning">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                    <p class="text-muted mb-0">View and manage user accounts</p>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="admin-content-card">
    <div class="admin-content-card-header">
        <h2 class="admin-content-card-title">Recent Activity</h2>
    </div>
    <div class="admin-content-card-body">
        <div class="list-group list-group-flush">
            <div class="list-group-item border-0 px-0">
                <div class="d-flex align-items-center">
                    <div class="admin-card-icon success me-3">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">Diet plan updated</h6>
                        <small class="text-muted">Keto diet plan was updated 2 hours ago</small>
                    </div>
                    <small class="text-muted">2h ago</small>
                </div>
            </div>
            <div class="list-group-item border-0 px-0">
                <div class="d-flex align-items-center">
                    <div class="admin-card-icon primary me-3">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">New user registered</h6>
                        <small class="text-muted">A new user joined the platform</small>
                    </div>
                    <small class="text-muted">5h ago</small>
                </div>
            </div>
            <div class="list-group-item border-0 px-0">
                <div class="d-flex align-items-center">
                    <div class="admin-card-icon warning me-3">
                        <i class="bi bi-activity"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">Exercise added</h6>
                        <small class="text-muted">New exercise was added to the library</small>
                    </div>
                    <small class="text-muted">1d ago</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Load dashboard stats
document.addEventListener('DOMContentLoaded', async () => {
    try {
        // Load users count
        const usersResponse = await fetch('/native/api/admin/users');
        if (usersResponse.ok) {
            const users = await usersResponse.json();
            document.getElementById('totalUsers').textContent = users.length || 0;
        }
        
        // Load exercises count
        const exercisesResponse = await fetch('/native/api/admin/exercises');
        if (exercisesResponse.ok) {
            const exercises = await exercisesResponse.json();
            document.getElementById('totalExercises').textContent = exercises.length || 0;
        }
        
        // Active sessions (mock for now)
        document.getElementById('activeSessions').textContent = '12';
    } catch (error) {
        console.error('Failed to load dashboard stats:', error);
    }
});
</script>

<?php
$content = ob_get_clean();
include base_path('views/admin/dashboard-layout.php');
?>


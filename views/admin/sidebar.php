<?php

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
}

if(!isset($user)){
    redirect("/login");
}
?>

<?php if($user['role'] == 'admin'): ?>
    <ul>
        <li class="<?= is_route('admin-diet-management') ? 'active' : '' ?>"><a href="<?= route('admin-diet-management') ?>">Diet Page Control</a></li>
        <li class="<?= is_route('admin-exercise-management') ? 'active' : '' ?>"><a href="<?= route('admin-exercise-management') ?>">Exercise Page Control</a></li>
        <li class="<?= is_route('admin-user-management') ? 'active' : '' ?>"><a href="<?= route('admin-user-management') ?>">User Page Control</a></li>
        <li><a href="<?= route('logout') ?>">Logout</a></li>
    </ul>
<?php endif; ?>
<?php if($user['role'] == 'user'): ?>
    <ul>
        <li><a href="<?= route('logout') ?>">Logout</a></li>
    </ul>

    <?php exit; ?>
<?php endif; ?>

<i class="bi bi-arrow-left-circle-fill" id="arrow-open"></i>
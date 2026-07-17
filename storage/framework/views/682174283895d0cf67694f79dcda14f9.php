<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> - Car Rental</title>
    <link rel="stylesheet" href="<?php echo e(asset_cdn('fontawesome', 'vendor/fontawesome/css/all.min.css')); ?>">
    <link href="<?php echo e(asset_cdn('bootstrap_css', 'vendor/bootstrap/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>
<aside class="sidebar" id="sidebar">
    <div class="brand"><i class="fa-solid fa-car"></i><span>Car Rental</span></div>
    <ul class="nav-list">
        <li class="nav-item"><a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard')?'active':''); ?>"><i class="fa-solid fa-chart-pie"></i><span>Dashboard</span></a></li>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage-fleet')): ?>
        <li class="nav-item"><a href="<?php echo e(route('vehicles.index')); ?>" class="nav-link <?php echo e(request()->routeIs('vehicles.*')?'active':''); ?>"><i class="fa-solid fa-car-side"></i><span>Vehicles</span></a></li>
        <li class="nav-item"><a href="<?php echo e(route('customers.index')); ?>" class="nav-link <?php echo e(request()->routeIs('customers.*')?'active':''); ?>"><i class="fa-solid fa-address-card"></i><span>Customers</span></a></li>
        <?php endif; ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage-rentals')): ?>
        <li class="nav-item"><a href="<?php echo e(route('rentals.index')); ?>" class="nav-link <?php echo e(request()->routeIs('rentals.*')?'active':''); ?>"><i class="fa-solid fa-key"></i><span>Rentals</span></a></li>
        <li class="nav-item"><a href="<?php echo e(route('payments.index')); ?>" class="nav-link <?php echo e(request()->routeIs('payments.*')?'active':''); ?>"><i class="fa-solid fa-credit-card"></i><span>Payments</span></a></li>
        <?php endif; ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage-users')): ?>
        <li class="nav-item"><a href="<?php echo e(route('users.index')); ?>" class="nav-link <?php echo e(request()->routeIs('users.*')?'active':''); ?>"><i class="fa-solid fa-user-gear"></i><span>Users</span></a></li>
        <li class="nav-item"><a href="<?php echo e(route('activity.index')); ?>" class="nav-link <?php echo e(request()->routeIs('activity.*')?'active':''); ?>"><i class="fa-solid fa-clock-rotate-left"></i><span>Activity</span></a></li>
        <?php endif; ?>
    </ul>
</aside>
<div class="main-wrapper">
    <header class="topbar">
        <div class="d-flex align-items-center gap-3"><button class="btn btn-light d-lg-none" id="sidebarToggle"><i class="fa-solid fa-bars"></i></button><h4 class="mb-0 fw-bold"><?php echo $__env->yieldContent('page_title','Dashboard'); ?></h4></div>
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-primary-subtle text-primary border px-3 py-2 rounded-pill"><?php echo e(auth()->user()->name); ?> (<?php echo e(ucfirst(auth()->user()->role)); ?>)</span>
            <form action="<?php echo e(route('logout')); ?>" method="POST"><?php echo csrf_field(); ?><button class="btn btn-outline-danger btn-sm rounded-pill">Logout</button></form>
        </div>
    </header>
    <main class="content-body">
        <?php if(session('success')): ?><div class="alert alert-success alert-dismissible fade show"><?php echo e(session('success')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
        <?php if(session('error')): ?><div class="alert alert-danger alert-dismissible fade show"><?php echo e(session('error')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
</div>
<div class="modal fade" id="deleteModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Confirm Delete</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body">Delete <strong id="deleteItemName"></strong>?</div><div class="modal-footer"><button class="btn btn-light" data-bs-dismiss="modal">Cancel</button><form id="deleteForm" method="POST"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-danger">Delete</button></form></div></div></div></div>
<script src="<?php echo e(asset_cdn('bootstrap_js', 'vendor/bootstrap/bootstrap.bundle.min.js')); ?>"></script>
<script>
document.getElementById('sidebarToggle')?.addEventListener('click',()=>document.getElementById('sidebar').classList.toggle('active'));
const deleteModal=document.getElementById('deleteModal');deleteModal?.addEventListener('show.bs.modal',e=>{const b=e.relatedTarget;document.getElementById('deleteItemName').textContent=b.getAttribute('data-name');document.getElementById('deleteForm').action=b.getAttribute('data-url');});
</script>
<?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH /Users/mc/Documents/projects/Github/laravel-mysql-car-rental/resources/views/layouts/app.blade.php ENDPATH**/ ?>
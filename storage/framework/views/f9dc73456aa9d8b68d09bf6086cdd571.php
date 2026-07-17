<?php $__env->startSection('title','Users'); ?><?php $__env->startSection('page_title','Users'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between mb-4"><p class="text-muted mb-0">System accounts and roles.</p><a href="<?php echo e(route('users.create')); ?>" class="btn btn-primary rounded-pill">Add User</a></div>
<div class="card filter-card border-0 mb-4"><div class="card-body p-3"><form method="GET" class="row g-2">
<div class="col-md-5"><input name="search" class="form-control" placeholder="Search name or email" value="<?php echo e(request('search')); ?>"></div>
<div class="col-md-3"><select name="role" class="form-select"><option value="">All Roles</option><?php $__currentLoopData = ['owner','agent','desk','viewer']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($r); ?>" <?php if(request('role')===$r): echo 'selected'; endif; ?>><?php echo e(ucfirst($r)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
<div class="col-md-4 d-flex gap-2"><button class="btn btn-dark w-100">Filter</button><?php if(request()->anyFilled(['search','role'])): ?><a href="<?php echo e(route('users.index')); ?>" class="btn btn-outline-secondary w-100">Clear</a><?php endif; ?></div>
</form></div></div>
<div class="card card-table border-0"><div class="table-responsive"><table class="table mb-0"><thead class="table-light"><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
<?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr><td><?php echo e($user->name); ?></td><td><?php echo e($user->email); ?></td><td><?php echo e(ucfirst($user->role)); ?></td><td><?php echo e(ucfirst($user->status)); ?></td>
<td class="text-end"><a href="<?php echo e(route('users.edit',$user)); ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a><?php if($user->id !== auth()->id()): ?> <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-url="<?php echo e(route('users.destroy',$user)); ?>" data-name="<?php echo e($user->name); ?>"><i class="fa-solid fa-trash"></i></button><?php endif; ?></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody></table></div><?php if($users->hasPages()): ?><div class="card-footer bg-white"><?php echo e($users->links()); ?></div><?php endif; ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/mc/Documents/projects/Github/laravel-mysql-car-rental/resources/views/users/index.blade.php ENDPATH**/ ?>
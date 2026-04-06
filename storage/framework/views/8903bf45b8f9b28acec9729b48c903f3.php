<?php $__env->startSection('title', 'Department Management'); ?>

<?php $__env->startSection('content'); ?>
<style>
    /* Department Management Styles */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--border);
    }

    .page-header h1 {
        font-size: 1.25rem;
        margin-bottom: 0;
    }

    .page-header h1 i {
        color: var(--accent);
    }

    /* Stats Badge */
    .stats-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.5rem;
        border-radius: var(--radius-sm);
        font-size: 0.6875rem;
        font-weight: 600;
    }

    .stats-badge.users {
        background: var(--accent-glow);
        color: var(--navy);
    }

    .stats-badge.documents {
        background: #e0f2fe;
        color: #0284c7;
    }

    /* Department Name */
    .dept-name {
        font-size: 0.875rem;
        color: var(--navy);
        font-weight: 600;
    }

    .dept-description {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    /* Empty State */
    .empty-state-sm {
        text-align: center;
        padding: 2rem;
        color: var(--text-muted);
    }

    .empty-state-sm i {
        font-size: 2rem;
        color: var(--border);
        margin-bottom: 0.5rem;
    }

    /* Modal Styling */
    .modal-header {
        background: var(--navy);
        color: white;
        border-bottom: 2px solid var(--accent);
    }

    .modal-header .btn-close {
        filter: invert(1);
    }

    .modal-title {
        font-family: var(--font-display);
        font-size: 1rem;
    }

    .modal-footer {
        background: var(--surface-alt);
        border-top: 1px solid var(--border);
    }

    /* Form Labels */
    .form-label {
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--navy);
    }

    .form-text {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    /* Card Footer */
    .card-footer {
        background: var(--surface-alt);
        border-top: 1px solid var(--border);
        padding: 0.75rem 1rem;
    }

    /* Pagination */
    .pagination {
        margin-bottom: 0;
    }

    .page-link {
        color: var(--navy);
        border-color: var(--border);
        font-size: 0.8125rem;
    }

    .page-link:hover {
        background: var(--accent-glow);
        border-color: var(--accent);
        color: var(--navy);
    }

    .page-item.active .page-link {
        background: var(--navy);
        border-color: var(--navy);
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="bi bi-building"></i> Department Management</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createDepartmentModal">
        <i class="bi bi-plus-circle"></i> Add Department
    </button>
</div>

<!-- Alerts -->
<?php if($errors->any()): ?>
    <div class="alert alert-danger" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1 ps-3">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </div>
<?php endif; ?>

<?php if(session('success')): ?>
    <div class="alert alert-success" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        <span><?php echo e(session('success')); ?></span>
    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span><?php echo e(session('error')); ?></span>
    </div>
<?php endif; ?>

<!-- Departments Table -->
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Department Name</th>
                    <th style="width: 12%">Users</th>
                    <th style="width: 12%">Documents</th>
                    <th style="width: 15%">Created</th>
                    <th style="width: 15%">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="dept-name"><?php echo e($dept->name); ?></div>
                            <?php if($dept->description): ?>
                                <div class="dept-description"><?php echo e(Str::limit($dept->description, 50)); ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="stats-badge users">
                                <i class="bi bi-people"></i> <?php echo e($dept->users_count); ?>

                            </span>
                        </td>
                        <td>
                            <span class="stats-badge documents">
                                <i class="bi bi-file-earmark"></i> <?php echo e($dept->documents_count); ?>

                            </span>
                        </td>
                        <td class="text-muted" style="font-size: 0.8125rem;"><?php echo e($dept->created_at->format('M d, Y')); ?></td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editDepartmentModal<?php echo e($dept->id); ?>" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <?php if($dept->users_count === 0 && $dept->documents_count === 0): ?>
                                    <form method="POST" action="<?php echo e(route('admin.departments.destroy', $dept)); ?>" style="display:inline;" onsubmit="return confirm('Are you sure? This action cannot be undone.');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <button class="btn btn-outline-secondary" disabled title="Cannot delete - has users or documents">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Department Modal -->
                    <div class="modal fade" id="editDepartmentModal<?php echo e($dept->id); ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"><i class="bi bi-pencil"></i> Edit Department</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST" action="<?php echo e(route('admin.departments.update', $dept)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="name<?php echo e($dept->id); ?>" class="form-label">Department Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="name<?php echo e($dept->id); ?>" name="name" value="<?php echo e(old('name', $dept->name)); ?>" required>
                                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                        <div class="mb-3">
                                            <label for="description<?php echo e($dept->id); ?>" class="form-label">Description</label>
                                            <textarea class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="description<?php echo e($dept->id); ?>" name="description" rows="3" placeholder="Optional description"><?php echo e(old('description', $dept->description)); ?></textarea>
                                            <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Update Department</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state-sm">
                                <i class="bi bi-building"></i>
                                <p>No departments found</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($departments->hasPages()): ?>
        <div class="card-footer">
            <?php echo e($departments->links()); ?>

        </div>
    <?php endif; ?>
</div>

<!-- Create Department Modal -->
<div class="modal fade" id="createDepartmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Create New Department</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?php echo e(route('admin.departments.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Department Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="name" name="name" value="<?php echo e(old('name')); ?>" placeholder="e.g., Marketing, Sales" required>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="description" name="description" rows="3" placeholder="Optional description of the department"></textarea>
                        <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Department</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hali\Desktop\DMS\resources\views/admin/departments/index.blade.php ENDPATH**/ ?>
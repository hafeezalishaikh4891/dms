

<?php $__env->startSection('title', "Edit User: {$user->name} — UITU DMS"); ?>

<?php $__env->startSection('styles'); ?>
<style>
    /* ===== USER EDIT PAGE ===== */
    
    .edit-header {
        margin-bottom: 2rem;
    }

    .edit-header h2 {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.75rem;
    }

    .edit-header i {
        color: var(--accent);
        font-size: 1.5rem;
    }

    .edit-header-subtitle {
        font-size: 0.9rem;
        color: var(--text-secondary);
        margin-top: 0.25rem;
    }

    .edit-container {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 1.5rem;
    }

    .form-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .form-card-header {
        background: var(--surface-alt);
        border-bottom: 1px solid var(--border);
        padding: 1.25rem;
    }

    .form-card-header h3 {
        margin: 0;
        font-size: 1rem;
        color: var(--navy);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-card-header i {
        color: var(--accent);
    }

    .form-card-body {
        padding: 1.5rem;
    }

    .form-label {
        font-size: 0.8125rem;
        font-weight: 700;
        color: var(--navy);
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 0.5rem;
        display: block;
    }

    .form-control {
        font-size: 0.875rem;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0.625rem 0.875rem;
        color: var(--text-primary);
        background-color: white;
        transition: border-color 0.15s, box-shadow 0.15s;
    }

    .form-control:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px var(--accent-glow);
        outline: none;
    }

    .form-select {
        font-size: 0.875rem;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0.625rem 0.875rem;
        color: var(--text-primary);
        background-color: white;
        transition: border-color 0.15s, box-shadow 0.15s;
    }

    .form-select:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px var(--accent-glow);
        outline: none;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-group.form-group-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .form-group.form-group-row > div {
        margin-bottom: 0;
    }

    .form-text {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 0.3rem;
        display: block;
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 0.75rem;
        margin-top: 0.3rem;
        display: block;
    }

    .info-alert {
        background: #e3f2fd;
        border: 1px solid #90caf9;
        color: #1565c0;
        padding: 0.75rem 1rem;
        border-radius: var(--radius-sm);
        font-size: 0.8rem;
        margin-bottom: 1.25rem;
    }

    .info-alert i {
        margin-right: 0.5rem;
    }

    .roles-section {
        margin: 1.5rem 0;
        padding: 1rem;
        background: var(--surface-alt);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
    }

    .roles-section-title {
        font-size: 0.8125rem;
        font-weight: 700;
        color: var(--navy);
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .roles-section-title i {
        color: var(--accent);
    }

    .role-checkbox {
        display: flex;
        align-items: center;
        margin-bottom: 0.75rem;
    }

    .role-checkbox input[type="checkbox"] {
        width: 18px;
        height: 18px;
        margin-right: 0.75rem;
        cursor: pointer;
        accent-color: var(--navy);
    }

    .role-checkbox label {
        margin: 0;
        cursor: pointer;
        font-size: 0.875rem;
        color: var(--text-primary);
        font-weight: 500;
    }

    .status-toggle {
        margin: 1.5rem 0;
        padding: 1rem;
        background: var(--surface-alt);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
    }

    .status-toggle-title {
        font-size: 0.8125rem;
        font-weight: 700;
        color: var(--navy);
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .status-toggle-title i {
        color: var(--accent);
    }

    .form-check {
        display: flex;
        align-items: center;
    }

    .form-check-input {
        width: 40px;
        height: 24px;
        margin-right: 0.75rem;
        cursor: pointer;
        accent-color: var(--navy);
    }

    .form-check-label {
        margin: 0;
        cursor: pointer;
        font-size: 0.875rem;
        color: var(--text-primary);
        font-weight: 500;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border);
    }

    .btn-primary-form {
        background: var(--navy);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: var(--radius-sm);
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary-form:hover {
        background: var(--navy-light);
        color: white;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(15, 28, 46, 0.2);
    }

    .btn-secondary-form {
        background: var(--surface-alt);
        color: var(--text-primary);
        border: 1px solid var(--border);
        padding: 0.75rem 1.5rem;
        border-radius: var(--radius-sm);
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-secondary-form:hover {
        background: var(--navy);
        color: white;
        border-color: var(--navy);
        text-decoration: none;
    }

    /* Sidebar Card */
    .info-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        position: sticky;
        top: 80px;
    }

    .info-card-header {
        background: var(--surface-alt);
        border-bottom: 1px solid var(--border);
        padding: 1rem;
    }

    .info-card-header h3 {
        margin: 0;
        font-size: 0.9375rem;
        color: var(--navy);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .info-card-header i {
        color: var(--accent);
    }

    .info-card-body {
        padding: 1rem;
    }

    .info-item {
        margin-bottom: 1.25rem;
    }

    .info-item:last-child {
        margin-bottom: 0;
    }

    .info-label {
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--navy);
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 0.4rem;
        display: block;
    }

    .info-value {
        font-size: 0.875rem;
        color: var(--text-primary);
    }

    .info-badge {
        display: inline-block;
        background: var(--surface-alt);
        color: var(--navy);
        padding: 0.4rem 0.75rem;
        border-radius: var(--radius-sm);
        font-size: 0.8125rem;
        font-weight: 600;
        border: 1px solid var(--border);
    }

    .badge-success {
        background: #edfaf4;
        color: #1e8a5e;
        border-color: #c8e6c9;
    }

    .badge-danger {
        background: #fdf2f0;
        color: #c0392b;
        border-color: #ffcccc;
    }

    .badge-role {
        display: inline-block;
        background: #e3f2fd;
        color: #1976d2;
        padding: 0.3rem 0.6rem;
        border-radius: 0.25rem;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 0.3rem;
        margin-right: 0.3rem;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .edit-container {
            grid-template-columns: 1fr;
        }

        .info-card {
            position: static;
        }
    }

    @media (max-width: 768px) {
        .edit-header h2 {
            font-size: 1.25rem;
        }

        .form-group.form-group-row {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column;
        }

        .btn-primary-form,
        .btn-secondary-form {
            width: 100%;
            justify-content: center;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


<div class="edit-header">
    <h2><i class="bi bi-pencil-square"></i> Edit User</h2>
    <p class="edit-header-subtitle">Update user information and permissions</p>
</div>

<div class="edit-container">
    
    <div class="form-card">
        <div class="form-card-header">
            <h3><i class="bi bi-file-earmark-check"></i> User Information</h3>
        </div>

        <div class="form-card-body">
            <form action="<?php echo e(route('admin.users.update', $user)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <div class="form-group">
                    <label for="name" class="form-label">Name *</label>
                    <input 
                        type="text" 
                        class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                        id="name" 
                        name="name" 
                        value="<?php echo e(old('name', $user->name)); ?>"
                        required
                    >
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="form-group">
                    <label for="email" class="form-label">Email *</label>
                    <input 
                        type="email" 
                        class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                        id="email" 
                        name="email" 
                        value="<?php echo e(old('email', $user->email)); ?>"
                        required
                    >
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="form-group">
                    <label for="department_id" class="form-label">Department *</label>
                    <select 
                        class="form-select <?php $__errorArgs = ['department_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                        id="department_id" 
                        name="department_id" 
                        required
                    >
                        <option value="">Select a department...</option>
                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($dept->id); ?>" <?php if(old('department_id', $user->department_id) == $dept->id): echo 'selected'; endif; ?>>
                                <?php echo e($dept->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['department_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="form-group">
                    <label class="form-label">Change Password</label>
                    <div class="info-alert">
                        <i class="bi bi-info-circle"></i> Leave password fields blank to keep the current password
                    </div>
                    <div class="form-group form-group-row">
                        <div>
                            <label for="password" class="form-label">New Password</label>
                            <input 
                                type="password" 
                                class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                id="password" 
                                name="password"
                                placeholder="••••••••"
                            >
                            <span class="form-text">Minimum 8 characters (leave blank to keep current)</span>
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div>
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <input 
                                type="password" 
                                class="form-control" 
                                id="password_confirmation" 
                                name="password_confirmation"
                                placeholder="••••••••"
                            >
                        </div>
                    </div>
                </div>

                
                <div class="roles-section">
                    <div class="roles-section-title">
                        <i class="bi bi-shield-lock"></i> Assign Roles
                    </div>
                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="role-checkbox">
                            <input 
                                type="checkbox" 
                                id="role_<?php echo e($role->id); ?>" 
                                name="roles[]" 
                                value="<?php echo e($role->name); ?>"
                                <?php if($user->hasRole($role->name)): echo 'checked'; endif; ?>
                            >
                            <label for="role_<?php echo e($role->id); ?>">
                                <?php echo e($role->name); ?>

                            </label>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                
                <div class="status-toggle">
                    <div class="status-toggle-title">
                        <i class="bi bi-toggle-on"></i> Account Status
                    </div>
                    <div class="form-check">
                        <input 
                            class="form-check-input" 
                            type="checkbox" 
                            id="is_active" 
                            name="is_active" 
                            value="1" 
                            <?php if(old('is_active', $user->is_active)): echo 'checked'; endif; ?>
                        >
                        <label class="form-check-label" for="is_active">
                            Active Account
                        </label>
                    </div>
                    <span class="form-text">Uncheck to disable this user account</span>
                </div>

                
                <div class="form-actions">
                    <button type="submit" class="btn-primary-form">
                        <i class="bi bi-check-circle"></i> Update User
                    </button>
                    <a href="<?php echo e(route('admin.users.index')); ?>" class="btn-secondary-form">
                        <i class="bi bi-arrow-left"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    
    <div class="info-card">
        <div class="info-card-header">
            <h3><i class="bi bi-info-circle"></i> Details</h3>
        </div>

        <div class="info-card-body">
            <div class="info-item">
                <span class="info-label">Created</span>
                <div class="info-value">
                    <?php echo e($user->created_at->format('M d, Y')); ?>

                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.2rem;">
                        <?php echo e($user->created_at->format('H:i:s')); ?>

                    </div>
                </div>
            </div>

            <div class="info-item">
                <span class="info-label">Last Updated</span>
                <div class="info-value">
                    <?php echo e($user->updated_at->format('M d, Y')); ?>

                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.2rem;">
                        <?php echo e($user->updated_at->format('H:i:s')); ?>

                    </div>
                </div>
            </div>

            <div class="info-item">
                <span class="info-label">Status</span>
                <div class="info-value">
                    <?php if($user->is_active): ?>
                        <span class="info-badge badge-success">Active</span>
                    <?php else: ?>
                        <span class="info-badge badge-danger">Inactive</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="info-item">
                <span class="info-label">Current Roles</span>
                <div class="info-value">
                    <?php $__empty_1 = true; $__currentLoopData = $user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <span class="badge-role"><?php echo e($role->name); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <span style="color: var(--text-muted); font-size: 0.8rem;">No roles assigned</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hali\Desktop\DMS\resources\views/admin/users/edit.blade.php ENDPATH**/ ?>
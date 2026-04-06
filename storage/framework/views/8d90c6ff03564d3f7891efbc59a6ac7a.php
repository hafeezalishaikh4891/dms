

<?php $__env->startSection('title', 'Role Management — UITU DMS'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    /* ===== ROLE MANAGEMENT PAGE ===== */
    
    .roles-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2rem;
        gap: 1rem;
    }

    .roles-header h2 {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.75rem;
    }

    .roles-header i {
        color: var(--accent);
        font-size: 1.5rem;
    }

    .roles-header-subtitle {
        font-size: 0.9rem;
        color: var(--text-secondary);
        margin-top: 0.25rem;
    }

    .roles-table-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .roles-table-header {
        background: var(--surface-alt);
        border-bottom: 1px solid var(--border);
        padding: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .roles-table-header h3 {
        margin: 0;
        font-size: 1rem;
        color: var(--navy);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .roles-table-header i {
        color: var(--accent);
        font-size: 1.1rem;
    }

    .roles-count {
        font-size: 0.8125rem;
        color: var(--text-muted);
        background: white;
        padding: 0.4rem 0.75rem;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
    }

    .roles-table-body {
        overflow-x: auto;
    }

    .roles-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .roles-table thead {
        background: var(--surface-alt);
        border-bottom: 2px solid var(--border);
    }

    .roles-table thead th {
        padding: 0.875rem 1.25rem;
        text-align: left;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--navy);
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .roles-table tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background-color 0.15s;
    }

    .roles-table tbody tr:hover {
        background-color: var(--surface-alt);
    }

    .roles-table tbody td {
        padding: 1rem 1.25rem;
        font-size: 0.875rem;
        color: var(--text-primary);
        vertical-align: middle;
    }

    .role-name {
        font-weight: 600;
        color: var(--navy);
        font-size: 0.9rem;
    }

    .badge-permission {
        display: inline-block;
        background: #e3f2fd;
        color: #1976d2;
        padding: 0.4rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        border: 1px solid #90caf9;
    }

    .badge-users {
        display: inline-block;
        background: #f3e5f5;
        color: #7b1fa2;
        padding: 0.4rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        border: 1px solid #ce93d8;
    }

    .timestamp {
        font-size: 0.8125rem;
        color: var(--text-muted);
    }

    .btn-edit-role {
        background: var(--navy);
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: var(--radius-sm);
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .btn-edit-role:hover {
        background: var(--navy-light);
        color: white;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(15, 28, 46, 0.2);
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1.25rem;
        color: var(--text-muted);
    }

    .empty-state-icon {
        font-size: 3.5rem;
        color: var(--border);
        margin-bottom: 1rem;
    }

    .empty-state-text {
        font-size: 1rem;
        margin: 0;
    }

    .roles-pagination {
        padding: 1.25rem;
        border-top: 1px solid var(--border);
        background: var(--surface-alt);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .pagination a,
    .pagination span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        font-size: 0.8125rem;
        font-weight: 600;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        color: var(--navy);
        text-decoration: none;
        transition: all 0.15s;
        background: white;
        margin: 0 2px;
    }

    .pagination a:hover {
        background: var(--navy);
        color: white;
        border-color: var(--navy);
    }

    .pagination span.current {
        background: var(--navy);
        color: white;
        border-color: var(--navy);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .roles-table thead {
            display: none;
        }

        .roles-table,
        .roles-table tbody,
        .roles-table tr,
        .roles-table td {
            display: block;
            width: 100%;
        }

        .roles-table tr {
            margin-bottom: 1rem;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            overflow: hidden;
        }

        .roles-table td {
            padding: 0.75rem;
            padding-left: 35%;
            position: relative;
        }

        .roles-table td::before {
            content: attr(data-label);
            position: absolute;
            left: 0.75rem;
            font-weight: 700;
            font-size: 0.75rem;
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .roles-header {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


<div class="roles-header">
    <div>
        <h2><i class="bi bi-shield-check"></i> Role Management</h2>
        <p class="roles-header-subtitle">Manage system roles and permissions</p>
    </div>
</div>


<div class="roles-table-card">
    <div class="roles-table-header">
        <h3><i class="bi bi-list-check"></i> System Roles</h3>
        <span class="roles-count"><?php echo e($roles->total()); ?> total roles</span>
    </div>

    <div class="roles-table-body">
        <?php if($roles->count() > 0): ?>
            <table class="roles-table">
                <thead>
                    <tr>
                        <th>Role Name</th>
                        <th>Permissions</th>
                        <th>Users</th>
                        <th>Created</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td data-label="Role Name">
                                <span class="role-name"><?php echo e($role->name); ?></span>
                            </td>
                            <td data-label="Permissions">
                                <span class="badge-permission">
                                    <?php echo e($role->permissions->count()); ?> permission<?php echo e($role->permissions->count() !== 1 ? 's' : ''); ?>

                                </span>
                            </td>
                            <td data-label="Users">
                                <span class="badge-users">
                                    <?php echo e($role->users->count()); ?> user<?php echo e($role->users->count() !== 1 ? 's' : ''); ?>

                                </span>
                            </td>
                            <td data-label="Created">
                                <span class="timestamp"><?php echo e($role->created_at?->format('M d, Y') ?? 'N/A'); ?></span>
                            </td>
                            <td class="text-center" data-label="Actions">
                                <a href="<?php echo e(route('admin.roles.edit', $role)); ?>" class="btn-edit-role">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="bi bi-inbox"></i>
                </div>
                <p class="empty-state-text">No roles found in the system</p>
            </div>
        <?php endif; ?>
    </div>

    
    <?php if($roles->hasPages()): ?>
        <div class="roles-pagination">
            <?php echo e($roles->links()); ?>

        </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hali\Desktop\DMS\resources\views/admin/roles/index.blade.php ENDPATH**/ ?>
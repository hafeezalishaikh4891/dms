

<?php $__env->startSection('title', 'User Management — UITU DMS'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    /* ===== USER MANAGEMENT PAGE ===== */
    
    .users-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2rem;
        gap: 1rem;
    }

    .users-header h2 {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.75rem;
    }

    .users-header i {
        color: var(--accent);
        font-size: 1.5rem;
    }

    .users-header-subtitle {
        font-size: 0.9rem;
        color: var(--text-secondary);
        margin-top: 0.25rem;
    }

    .btn-create-user {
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

    .btn-create-user:hover {
        background: var(--navy-light);
        color: white;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(15, 28, 46, 0.2);
    }

    .users-filter-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.25rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-sm);
    }

    .users-filter-title {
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

    .users-filter-title i {
        color: var(--accent);
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0.75rem;
    }

    .form-control,
    .form-select {
        font-size: 0.8rem;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0.5rem 0.75rem;
        color: var(--text-primary);
        background-color: white;
        transition: border-color 0.15s;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px var(--accent-glow);
        outline: none;
    }

    .users-table-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .users-table-header {
        background: var(--surface-alt);
        border-bottom: 1px solid var(--border);
        padding: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .users-table-header h3 {
        margin: 0;
        font-size: 1rem;
        color: var(--navy);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .users-table-header i {
        color: var(--accent);
    }

    .users-count {
        font-size: 0.8125rem;
        color: var(--text-muted);
        background: white;
        padding: 0.4rem 0.75rem;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
    }

    .users-table-body {
        overflow-x: auto;
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .users-table thead {
        background: var(--surface-alt);
        border-bottom: 2px solid var(--border);
    }

    .users-table thead th {
        padding: 0.875rem 1.25rem;
        text-align: left;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--navy);
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .users-table tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background-color 0.15s;
    }

    .users-table tbody tr:hover {
        background-color: var(--surface-alt);
    }

    .users-table tbody td {
        padding: 1rem 1.25rem;
        font-size: 0.875rem;
        color: var(--text-primary);
        vertical-align: middle;
    }

    .user-name {
        font-weight: 600;
        color: var(--navy);
    }

    .user-email {
        font-size: 0.8125rem;
        color: var(--text-muted);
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
        margin-right: 0.3rem;
        margin-bottom: 0.3rem;
    }

    .badge-active {
        display: inline-block;
        background: #edfaf4;
        color: #1e8a5e;
        padding: 0.4rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        border: 1px solid #c8e6c9;
    }

    .badge-inactive {
        display: inline-block;
        background: #fdf2f0;
        color: #c0392b;
        padding: 0.4rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        border: 1px solid #ffcccc;
    }

    .timestamp {
        font-size: 0.8125rem;
        color: var(--text-muted);
    }

    .btn-group-compact {
        display: flex;
        gap: 0.4rem;
    }

    .btn-action {
        background: var(--navy);
        color: white;
        border: none;
        padding: 0.4rem 0.6rem;
        border-radius: var(--radius-sm);
        font-size: 0.75rem;
        cursor: pointer;
        transition: all 0.15s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        height: 32px;
    }

    .btn-action:hover {
        background: var(--navy-light);
        color: white;
        text-decoration: none;
    }

    .btn-action.btn-edit {
        background: #1976d2;
    }

    .btn-action.btn-edit:hover {
        background: #1565c0;
    }

    .btn-action.btn-toggle {
        background: #d68910;
    }

    .btn-action.btn-toggle:hover {
        background: #c0750c;
    }

    .btn-action.btn-reset {
        background: #7b1fa2;
    }

    .btn-action.btn-reset:hover {
        background: #6a1b9a;
    }

    .btn-action.btn-delete {
        background: #c0392b;
    }

    .btn-action.btn-delete:hover {
        background: #a93226;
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

    .users-pagination {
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
        .users-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .users-table thead {
            display: none;
        }

        .users-table,
        .users-table tbody,
        .users-table tr,
        .users-table td {
            display: block;
            width: 100%;
        }

        .users-table tr {
            margin-bottom: 1rem;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            overflow: hidden;
        }

        .users-table td {
            padding: 0.75rem;
            padding-left: 35%;
            position: relative;
        }

        .users-table td::before {
            content: attr(data-label);
            position: absolute;
            left: 0.75rem;
            font-weight: 700;
            font-size: 0.75rem;
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .filter-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


<div class="users-header">
    <div>
        <h2><i class="bi bi-people"></i> User Management</h2>
        <p class="users-header-subtitle">Manage system users and permissions</p>
    </div>
    <a href="<?php echo e(route('admin.users.create')); ?>" class="btn-create-user">
        <i class="bi bi-person-plus"></i> Create User
    </a>
</div>


<div class="users-filter-card">
    <div class="users-filter-title">
        <i class="bi bi-funnel"></i> Filter Users
    </div>
    <div class="filter-grid">
        <input type="text" class="form-control" id="searchInput" placeholder="Search by name or email..." />
        <select class="form-select" id="departmentFilter">
            <option value="">All Departments</option>
            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($dept->id); ?>"><?php echo e($dept->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
</div>


<div class="users-table-card">
    <div class="users-table-header">
        <h3><i class="bi bi-list-check"></i> System Users</h3>
        <span class="users-count"><?php echo e($users->total()); ?> total users</span>
    </div>

    <div class="users-table-body">
        <?php if($users->count() > 0): ?>
            <table class="users-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td data-label="Name">
                                <div class="user-name"><?php echo e($user->name); ?></div>
                            </td>
                            <td data-label="Email">
                                <div class="user-email"><?php echo e($user->email); ?></div>
                            </td>
                            <td data-label="Department">
                                <?php echo e($user->department?->name ?? 'N/A'); ?>

                            </td>
                            <td data-label="Role">
                                <?php $__empty_1 = true; $__currentLoopData = $user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <span class="badge-role"><?php echo e($role->name); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <span style="color: var(--text-muted); font-size: 0.8rem;">No role</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Status">
                                <?php if($user->is_active): ?>
                                    <span class="badge-active">Active</span>
                                <?php else: ?>
                                    <span class="badge-inactive">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Created">
                                <span class="timestamp"><?php echo e($user->created_at->format('M d, Y')); ?></span>
                            </td>
                            <td class="text-center" data-label="Actions">
                                <div class="btn-group-compact">
                                    <a href="<?php echo e(route('admin.users.edit', $user)); ?>" class="btn-action btn-edit" title="Edit" data-bs-toggle="tooltip">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?php echo e(route('admin.users.toggle-status', $user)); ?>" method="POST" style="display: inline;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="btn-action btn-toggle" title="Toggle Status" data-bs-toggle="tooltip">
                                            <i class="bi bi-toggle-<?php echo e($user->is_active ? 'on' : 'off'); ?>"></i>
                                        </button>
                                    </form>
                                    <a href="<?php echo e(route('admin.users.reset-password', $user)); ?>" class="btn-action btn-reset" title="Reset Password" data-bs-toggle="tooltip">
                                        <i class="bi bi-key"></i>
                                    </a>
                                    <form action="<?php echo e(route('admin.users.destroy', $user)); ?>" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn-action btn-delete" title="Delete" data-bs-toggle="tooltip">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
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
                <p class="empty-state-text">No users found</p>
            </div>
        <?php endif; ?>
    </div>

    
    <?php if($users->hasPages()): ?>
        <div class="users-pagination">
            <?php echo e($users->links()); ?>

        </div>
    <?php endif; ?>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        tooltips.forEach(el => new bootstrap.Tooltip(el));
    });

    document.getElementById('searchInput').addEventListener('keyup', function() {
        filterTable();
    });

    document.getElementById('departmentFilter').addEventListener('change', function() {
        filterTable();
    });

    function filterTable() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const deptFilter = document.getElementById('departmentFilter').value;
        const rows = document.querySelectorAll('.users-table tbody tr');

        rows.forEach(row => {
            const name = row.cells[0].textContent.toLowerCase();
            const email = row.cells[1].textContent.toLowerCase();
            const dept = row.cells[2].getAttribute('data-label');
            
            const matchSearch = name.includes(searchTerm) || email.includes(searchTerm);
            const matchDept = !deptFilter || row.getAttribute('data-dept-id') === deptFilter;

            row.style.display = matchSearch && matchDept ? '' : 'none';
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hali\Desktop\DMS\resources\views/admin/users/index.blade.php ENDPATH**/ ?>
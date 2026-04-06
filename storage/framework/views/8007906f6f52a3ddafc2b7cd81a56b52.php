<?php $__env->startSection('title', 'Admin Dashboard | System Administration'); ?>

<?php $__env->startSection('content'); ?>
<style>
    /* Admin Dashboard Specific Styles */
    .admin-header {
        margin-bottom: 1.5rem;
    }

    .admin-header h1 {
        margin-bottom: 0.25rem;
    }

    /* Quick Actions Grid */
    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .quick-action-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1rem;
        text-align: center;
        text-decoration: none;
        transition: all 0.18s;
        border-top: 3px solid var(--accent);
    }

    .quick-action-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
        border-color: var(--accent);
    }

    .quick-action-card i {
        font-size: 1.5rem;
        color: var(--accent);
        margin-bottom: 0.5rem;
    }

    .quick-action-card h6 {
        font-size: 0.75rem;
        color: var(--navy);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .quick-action-card .btn {
        padding: 0.25rem 0.75rem;
        font-size: 0.75rem;
    }

    /* Stat Row */
    .stat-list {
        display: flex;
        flex-direction: column;
    }

    .stat-list-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.625rem 0;
        border-bottom: 1px solid var(--border);
    }

    .stat-list-item:last-child {
        border-bottom: none;
    }

    .stat-list-label {
        font-size: 0.8125rem;
        color: var(--text-secondary);
    }

    .stat-list-value {
        font-size: 0.875rem;
        color: var(--navy);
        font-weight: 600;
    }

    /* Role Badge */
    .role-badge {
        display: inline-block;
        padding: 0.25rem 0.625rem;
        border-radius: var(--radius-sm);
        font-size: 0.6875rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .role-badge.admin { background: var(--accent-glow); color: var(--navy); }
    .role-badge.user { background: var(--surface-alt); color: var(--text-secondary); }

    /* Progress Bar */
    .progress-bar-chart {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .progress-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .progress-label {
        font-size: 0.8125rem;
        color: var(--text-secondary);
        min-width: 100px;
        font-weight: 500;
    }

    .progress-track {
        flex: 1;
        height: 8px;
        background: var(--surface-alt);
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: var(--navy);
        border-radius: 4px;
        transition: width 0.4s ease;
    }

    .progress-fill.accent {
        background: var(--accent);
    }

    .progress-value {
        font-size: 0.8125rem;
        color: var(--navy);
        font-weight: 700;
        min-width: 30px;
        text-align: right;
        font-family: var(--font-display);
    }

    /* Action Badge */
    .action-badge {
        display: inline-block;
        padding: 0.25rem 0.5rem;
        border-radius: var(--radius-sm);
        font-size: 0.6875rem;
        font-weight: 600;
        text-transform: capitalize;
    }

    .action-badge.upload { background: var(--success-bg); color: var(--success); }
    .action-badge.download { background: #e0f2fe; color: #0284c7; }
    .action-badge.view { background: var(--surface-alt); color: var(--text-muted); }
    .action-badge.delete { background: var(--danger-bg); color: var(--danger); }
    .action-badge.login { background: var(--accent-glow); color: var(--navy); }

    /* Doc Code Link */
    .doc-code-link {
        font-family: 'Courier New', monospace;
        font-size: 0.6875rem;
        font-weight: 700;
        color: var(--accent);
        background: var(--accent-glow);
        padding: 0.125rem 0.375rem;
        border-radius: 4px;
        text-decoration: none;
    }

    .doc-code-link:hover {
        background: var(--accent);
        color: var(--navy);
    }

    /* Empty State */
    .empty-state-sm {
        text-align: center;
        padding: 1.5rem;
        color: var(--text-muted);
    }

    .empty-state-sm i {
        font-size: 2rem;
        color: var(--border);
        margin-bottom: 0.5rem;
    }

    /* Responsive */
    @media (max-width: 1199.98px) {
        .quick-actions-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 767.98px) {
        .quick-actions-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 575.98px) {
        .quick-actions-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Admin Header -->
<div class="admin-header">
    <h1><i class="bi bi-speedometer2"></i> Admin Dashboard</h1>
    <p class="page-subheading">System Administration & Management</p>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-info">
                <h6>Total Users</h6>
                <div class="stat-value"><?php echo e($stats['total_users'] ?? 0); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stat-info">
                <h6>Active Users</h6>
                <div class="stat-value"><?php echo e($stats['active_users'] ?? 0); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div class="stat-info">
                <h6>Total Documents</h6>
                <div class="stat-value"><?php echo e($stats['total_documents'] ?? 0); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-building"></i>
            </div>
            <div class="stat-info">
                <h6>Departments</h6>
                <div class="stat-value"><?php echo e($stats['total_departments'] ?? 0); ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="quick-actions-grid">
    <a href="<?php echo e(route('admin.users.index')); ?>" class="quick-action-card">
        <i class="bi bi-people-fill"></i>
        <h6>Manage Users</h6>
        <span class="btn btn-primary btn-sm">Open</span>
    </a>
    <a href="<?php echo e(route('admin.roles.index')); ?>" class="quick-action-card">
        <i class="bi bi-shield-check"></i>
        <h6>Manage Roles</h6>
        <span class="btn btn-primary btn-sm">Open</span>
    </a>
    <a href="<?php echo e(route('admin.audit-logs')); ?>" class="quick-action-card">
        <i class="bi bi-clock-history"></i>
        <h6>Audit Logs</h6>
        <span class="btn btn-primary btn-sm">View</span>
    </a>
    <a href="<?php echo e(route('admin.departments.index')); ?>" class="quick-action-card">
        <i class="bi bi-building"></i>
        <h6>Departments</h6>
        <span class="btn btn-primary btn-sm">Manage</span>
    </a>
    <a href="<?php echo e(route('admin.document-types.index')); ?>" class="quick-action-card">
        <i class="bi bi-tags"></i>
        <h6>Document Types</h6>
        <span class="btn btn-primary btn-sm">Manage</span>
    </a>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <!-- Users by Role -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-person-badge"></i> Users by Role
            </div>
            <div class="card-body">
                <div class="stat-list">
                    <?php $__empty_1 = true; $__currentLoopData = $usersByRole ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="stat-list-item">
                            <span class="stat-list-label">
                                <span class="role-badge <?php echo e(strtolower($role) === 'admin' ? 'admin' : 'user'); ?>"><?php echo e($role); ?></span>
                            </span>
                            <span class="stat-list-value"><?php echo e($count); ?> users</span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="empty-state-sm">
                            <i class="bi bi-person-badge"></i>
                            <p>No user data available</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Documents by Year -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-calendar"></i> Documents by Year
            </div>
            <div class="card-body">
                <div class="stat-list">
                    <?php $__empty_1 = true; $__currentLoopData = $documentsByYear ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="stat-list-item">
                            <span class="stat-list-label"><?php echo e($year->year); ?></span>
                            <span class="stat-list-value"><?php echo e($year->count); ?> documents</span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="empty-state-sm">
                            <i class="bi bi-calendar"></i>
                            <p>No document data available</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- System Info Row -->
<div class="row g-3 mb-4">
    <!-- Documents by Department -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-bar-chart"></i> Documents by Department
            </div>
            <div class="card-body">
                <?php
                    $maxCount = ($documentsByDepartment->max('documents_count') ?? 0) + 1;
                ?>
                <div class="progress-bar-chart">
                    <?php $__empty_1 = true; $__currentLoopData = $documentsByDepartment ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $percentage = $maxCount > 0 ? ($dept->documents_count / $maxCount) * 100 : 0;
                        ?>
                        <div class="progress-item">
                            <div class="progress-label"><?php echo e($dept->name); ?></div>
                            <div class="progress-track">
                                <div class="progress-fill <?php echo e($loop->first ? 'accent' : ''); ?>" style="width: <?php echo e($percentage); ?>%;"></div>
                            </div>
                            <div class="progress-value"><?php echo e($dept->documents_count); ?></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="empty-state-sm">
                            <i class="bi bi-building"></i>
                            <p>No department data available</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- System Information -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle"></i> System Information
            </div>
            <div class="card-body">
                <div class="stat-list">
                    <div class="stat-list-item">
                        <span class="stat-list-label">Inactive Users</span>
                        <span class="stat-list-value"><?php echo e($stats['inactive_users'] ?? 0); ?></span>
                    </div>
                    <div class="stat-list-item">
                        <span class="stat-list-label">Total Audit Logs</span>
                        <span class="stat-list-value"><?php echo e($stats['total_audit_logs'] ?? 0); ?></span>
                    </div>
                    <div class="stat-list-item">
                        <span class="stat-list-label">Current Date & Time</span>
                        <span class="stat-list-value"><?php echo e(now()->format('M d, Y H:i')); ?></span>
                    </div>
                    <div class="stat-list-item">
                        <span class="stat-list-label">System Version</span>
                        <span class="stat-list-value">UITU DMS v1.0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-clock-history"></i> Recent System Activity
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th style="width: 15%">User</th>
                    <th style="width: 12%">Action</th>
                    <th style="width: 33%">Document/Resource</th>
                    <th style="width: 15%">IP Address</th>
                    <th style="width: 15%">Time</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $recentAuditLogs ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($log->user?->name ?? 'Unknown'); ?></td>
                        <td>
                            <span class="action-badge <?php echo e($log->action); ?>"><?php echo e($log->action); ?></span>
                        </td>
                        <td>
                            <?php if($log->document): ?>
                                <a href="<?php echo e(route('documents.show', $log->document)); ?>" class="doc-code-link">
                                    <?php echo e($log->document->document_code); ?>

                                </a>
                            <?php else: ?>
                                <span class="text-muted">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-family: monospace; font-size: 0.75rem; color: var(--text-muted);"><?php echo e($log->ip_address ?? 'N/A'); ?></td>
                        <td class="text-muted"><?php echo e($log->created_at->format('M d, H:i')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state-sm">
                                <i class="bi bi-clipboard-check"></i>
                                <p>No recent activity</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hali\Desktop\DMS\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>
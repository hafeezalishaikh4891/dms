

<?php $__env->startSection('title', 'Audit Logs — UITU DMS'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    /* ===== AUDIT LOGS PAGE ===== */
    
    .audit-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .audit-header h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--navy);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .audit-header i {
        color: var(--accent);
        font-size: 1.25rem;
    }

    /* Filter Card */
    .audit-filters {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 0.875rem;
        margin-bottom: 1rem;
        box-shadow: var(--shadow-sm);
    }

    .audit-filters-title {
        font-size: 0.8125rem;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .audit-filters-title i {
        color: var(--accent);
    }

    .filter-group {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0.5rem;
    }

    .form-select {
        font-size: 0.8125rem;
        border: 1px solid var(--border);
        border-radius: 0.375rem;
        padding: 0.5rem 0.6rem;
        color: var(--text-primary);
        background-color: white;
        transition: border-color 0.15s, box-shadow 0.15s;
    }

    .form-select:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px var(--accent-glow);
        outline: none;
    }

    .btn-filter {
        background: var(--navy);
        color: white;
        border: none;
        border-radius: 0.375rem;
        padding: 0.5rem 1rem;
        font-size: 0.8125rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s, box-shadow 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        width: 100%;
        justify-content: center;
    }

    .btn-filter:hover {
        background: #1a3a52;
        box-shadow: 0 4px 12px rgba(15, 28, 46, 0.2);
    }

    /* Logs Table Card */
    .audit-table-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .audit-table-header {
        background: var(--surface-alt);
        border-bottom: 1px solid var(--border);
        padding: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .audit-table-header h3 {
        font-size: 0.875rem;
        font-weight: 700;
        color: var(--navy);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .audit-table-header i {
        color: var(--accent);
    }

    .logs-count {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    .audit-table-body {
        padding: 0;
        overflow-x: auto;
    }

    .logs-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .logs-table thead {
        background: var(--surface-alt);
        border-bottom: 2px solid var(--border);
    }

    .logs-table thead th {
        padding: 0.5rem 0.75rem;
        text-align: left;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--navy);
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .logs-table tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background-color 0.15s;
    }

    .logs-table tbody tr:hover {
        background-color: var(--surface-alt);
    }

    .logs-table tbody td {
        padding: 0.5rem 0.75rem;
        font-size: 0.8125rem;
        color: var(--text-primary);
        vertical-align: middle;
    }

    .user-info {
        display: flex;
        flex-direction: column;
        gap: 0.1rem;
    }

    .user-name {
        font-weight: 600;
        color: var(--navy);
        font-size: 0.8rem;
    }

    .user-email {
        font-size: 0.7rem;
        color: var(--text-muted);
    }

    .action-badge {
        display: inline-block;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .badge-upload {
        background: #d4edda;
        color: #155724;
    }

    .badge-download {
        background: #d1ecf1;
        color: #0c5460;
    }

    .badge-delete {
        background: #f8d7da;
        color: #721c24;
    }

    .badge-update {
        background: #fff3cd;
        color: #856404;
    }

    .badge-view {
        background: #e2e3e5;
        color: #383d41;
    }

    .document-link {
        color: var(--accent);
        text-decoration: none;
        font-weight: 600;
        font-family: 'Courier New', monospace;
        font-size: 0.8rem;
    }

    .document-link:hover {
        text-decoration: underline;
    }

    .ip-code {
        background: var(--surface-alt);
        border: 1px solid var(--border);
        padding: 0.25rem 0.4rem;
        border-radius: 0.25rem;
        font-family: 'Courier New', monospace;
        font-size: 0.7rem;
        color: var(--text-secondary);
    }

    .description-text {
        font-size: 0.8rem;
        color: var(--text-secondary);
        line-height: 1.3;
    }

    .timestamp {
        font-size: 0.75rem;
        color: var(--text-muted);
        font-family: 'Courier New', monospace;
        white-space: nowrap;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1.25rem;
        color: var(--text-muted);
    }

    .empty-state-icon {
        font-size: 3rem;
        color: var(--border);
        margin-bottom: 1rem;
    }

    .empty-state-text {
        font-size: 0.9rem;
        margin: 0;
    }

    /* Pagination */
    .audit-pagination {
        padding: 0.75rem;
        border-top: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--surface-alt);
    }

    .pagination-info {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    .pagination-links {
        display: flex;
        gap: 0.25rem;
    }

    .pagination a,
    .pagination span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        font-size: 0.75rem;
        font-weight: 600;
        border: 1px solid var(--border);
        border-radius: 0.3rem;
        color: var(--navy);
        text-decoration: none;
        transition: all 0.15s;
        background: white;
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

    .pagination-disabled {
        color: var(--text-muted);
        cursor: not-allowed;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .filter-group {
            grid-template-columns: 1fr;
        }

        .logs-table thead {
            display: none;
        }

        .logs-table,
        .logs-table tbody,
        .logs-table tr,
        .logs-table td {
            display: block;
            width: 100%;
        }

        .logs-table tr {
            margin-bottom: 1rem;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            overflow: hidden;
        }

        .logs-table td {
            padding: 0.75rem;
            padding-left: 30%;
            position: relative;
        }

        .logs-table td::before {
            content: attr(data-label);
            position: absolute;
            left: 0.75rem;
            font-weight: 700;
            font-size: 0.75rem;
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .audit-pagination {
            flex-direction: column;
            gap: 1rem;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


<div class="audit-header">
    <div>
        <h2><i class="bi bi-clock-history"></i> Audit Logs</h2>
        <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 0.3rem;">Track all system activity and document operations</p>
    </div>
</div>


<div class="audit-filters">
    <div class="audit-filters-title">
        <i class="bi bi-funnel"></i> Filter Logs
    </div>
    <form method="GET" action="<?php echo e(route('admin.audit-logs')); ?>" class="filter-group">
        <div>
            <select name="action" class="form-select">
                <option value="">All Actions</option>
                <?php $__currentLoopData = $actions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($action); ?>" <?php if(request('action') == $action): echo 'selected'; endif; ?>>
                        <?php echo e(ucfirst(str_replace('_', ' ', $action))); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <select name="user_id" class="form-select">
                <option value="">All Users</option>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($user->id); ?>" <?php if(request('user_id') == $user->id): echo 'selected'; endif; ?>>
                        <?php echo e($user->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <button type="submit" class="btn-filter">
            <i class="bi bi-search"></i> Filter
        </button>
    </form>
</div>


<div class="audit-table-card">
    <div class="audit-table-header">
        <h3><i class="bi bi-list-check"></i> Activity History</h3>
        <span class="logs-count"><?php echo e($auditLogs->total()); ?> total logs</span>
    </div>

    <div class="audit-table-body">
        <?php if($auditLogs->count() > 0): ?>
            <table class="logs-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Action</th>
                        <th>Document</th>
                        <th>IP Address</th>
                        <th>Description</th>
                        <th>Date & Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $auditLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td data-label="User">
                                <div class="user-info">
                                    <span class="user-name"><?php echo e($log->user->name ?? 'System'); ?></span>
                                    <span class="user-email"><?php echo e($log->user->email ?? 'N/A'); ?></span>
                                </div>
                            </td>
                            <td data-label="Action">
                                <?php
                                    $actionClass = 'badge-view';
                                    if (str_contains($log->action, 'upload')) $actionClass = 'badge-upload';
                                    elseif (str_contains($log->action, 'download')) $actionClass = 'badge-download';
                                    elseif (str_contains($log->action, 'delete')) $actionClass = 'badge-delete';
                                    elseif (str_contains($log->action, 'update')) $actionClass = 'badge-update';
                                ?>
                                <span class="action-badge <?php echo e($actionClass); ?>">
                                    <?php echo e(ucfirst(str_replace('_', ' ', $log->action))); ?>

                                </span>
                            </td>
                            <td data-label="Document">
                                <?php if($log->document): ?>
                                    <a href="<?php echo e(route('documents.show', $log->document)); ?>" class="document-link" title="<?php echo e($log->document->title ?? 'N/A'); ?>">
                                        <?php echo e($log->document->document_code); ?>

                                    </a>
                                <?php else: ?>
                                    <span style="color: var(--text-muted);">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="IP Address">
                                <span class="ip-code"><?php echo e($log->ip_address ?? 'N/A'); ?></span>
                            </td>
                            <td data-label="Description">
                                <?php if($log->description): ?>
                                    <span class="description-text"><?php echo e($log->description); ?></span>
                                <?php else: ?>
                                    <span style="color: var(--text-muted);">-</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Date & Time">
                                <span class="timestamp" title="<?php echo e($log->created_at->format('Y-m-d H:i:s')); ?>">
                                    <?php echo e($log->created_at->format('M d, Y')); ?><br><?php echo e($log->created_at->format('H:i:s')); ?>

                                </span>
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
                <p class="empty-state-text">No audit logs found matching your filters</p>
            </div>
        <?php endif; ?>
    </div>

    
    <?php if($auditLogs->count() > 0): ?>
        <div class="audit-pagination">
            <div class="pagination-info">
                Showing <strong><?php echo e($auditLogs->firstItem()); ?></strong> to <strong><?php echo e($auditLogs->lastItem()); ?></strong> of <strong><?php echo e($auditLogs->total()); ?></strong> results
            </div>
            <div class="pagination-links">
                <?php echo e($auditLogs->links('pagination::bootstrap-4')); ?>

            </div>
        </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hali\Desktop\DMS\resources\views/admin/audit-logs.blade.php ENDPATH**/ ?>
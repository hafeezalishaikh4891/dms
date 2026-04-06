<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<style>
    /* Dashboard-specific styles using design tokens */
    .dashboard-header {
        margin-bottom: 1.5rem;
    }

    .dashboard-header h1 {
        margin-bottom: 0.25rem;
    }

    /* Quick Actions */
    .quick-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }

    .quick-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1rem;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        color: var(--navy);
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.18s;
    }

    .quick-action-btn:hover {
        background: var(--accent-glow);
        border-color: var(--accent);
        color: var(--navy);
    }

    .quick-action-btn i {
        color: var(--accent);
        font-size: 1rem;
    }

    /* Stats Grid Enhancement */
    .stats-grid {
        margin-bottom: 1.5rem;
    }

    /* Progress Bar Chart */
    .bar-chart {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .bar-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .bar-label {
        font-size: 0.8125rem;
        color: var(--text-secondary);
        min-width: 100px;
        font-weight: 500;
    }

    .bar-container {
        flex: 1;
        height: 8px;
        background: var(--surface-alt);
        border-radius: 4px;
        overflow: hidden;
    }

    .bar-fill {
        height: 100%;
        background: var(--navy);
        border-radius: 4px;
        transition: width 0.4s ease;
    }

    .bar-fill.accent {
        background: var(--accent);
    }

    .bar-value {
        font-size: 0.8125rem;
        color: var(--navy);
        font-weight: 700;
        min-width: 30px;
        text-align: right;
        font-family: var(--font-display);
    }

    /* Badge Grid */
    .badge-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .badge-item {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        border-radius: var(--radius-sm);
        font-size: 0.8125rem;
        font-weight: 600;
        background: var(--surface-alt);
        color: var(--navy);
        border: 1px solid var(--border);
    }

    .badge-item strong {
        color: var(--accent);
        font-family: var(--font-display);
    }

    /* Department Badge */
    .dept-badge {
        display: inline-block;
        padding: 0.25rem 0.625rem;
        border-radius: var(--radius-sm);
        font-size: 0.75rem;
        font-weight: 600;
        background: var(--accent-glow);
        color: var(--navy);
    }

    /* Document Code */
    .doc-code {
        font-family: 'Courier New', monospace;
        font-weight: 700;
        color: var(--accent);
        background: var(--accent-glow);
        padding: 0.125rem 0.5rem;
        border-radius: 4px;
        font-size: 0.75rem;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 2rem;
        color: var(--text-muted);
    }

    .empty-state i {
        font-size: 2.5rem;
        color: var(--border);
        margin-bottom: 0.75rem;
    }

    /* Table Link */
    .doc-title-link {
        color: var(--navy);
        text-decoration: none;
        font-weight: 600;
    }

    .doc-title-link:hover {
        color: var(--accent);
    }
</style>

<!-- Dashboard Header -->
<div class="dashboard-header">
    <h1><i class="bi bi-grid-1x2-fill"></i> Dashboard</h1>
    <p class="page-subheading">UITU DMS · <?php echo e(now()->format('M d, Y')); ?></p>
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('documents.upload')): ?>
        <a href="<?php echo e(route('documents.create')); ?>" class="quick-action-btn">
            <i class="bi bi-cloud-upload"></i> Upload Document
        </a>
    <?php endif; ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('documents.view')): ?>
        <a href="<?php echo e(route('documents.index')); ?>" class="quick-action-btn">
            <i class="bi bi-file-earmark-text"></i> View All Documents
        </a>
    <?php endif; ?>
    <?php if(Auth::user()->hasRole('Admin')): ?>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="quick-action-btn">
            <i class="bi bi-speedometer2"></i> Admin Panel
        </a>
    <?php endif; ?>
</div>

<!-- Stats Cards -->
<div class="row g-3 stats-grid">
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div class="stat-info">
                <h6>Total Documents</h6>
                <div class="stat-value"><?php echo e($totalDocuments ?? 0); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-calendar-check"></i>
            </div>
            <div class="stat-info">
                <h6>This Year (<?php echo e(now()->year); ?>)</h6>
                <div class="stat-value"><?php echo e($thisYearDocuments ?? 0); ?></div>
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
                <div class="stat-value"><?php echo e($documentsByDepartment->count() ?? 0); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-layers"></i>
            </div>
            <div class="stat-info">
                <h6>Document Types</h6>
                <div class="stat-value"><?php echo e($documentTypes->count() ?? 0); ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <!-- Documents by Department -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-bar-chart"></i> Documents by Department
            </div>
            <div class="card-body">
                <?php
                    $maxCount = $documentsByDepartment->max('documents_count') ?: 1;
                ?>
                <?php $__empty_1 = true; $__currentLoopData = $documentsByDepartment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $percentage = $maxCount > 0 ? ($dept->documents_count / $maxCount) * 100 : 0;
                    ?>
                    <div class="bar-item">
                        <div class="bar-label"><?php echo e($dept->name); ?></div>
                        <div class="bar-container">
                            <div class="bar-fill <?php echo e($loop->first ? 'accent' : ''); ?>" style="width: <?php echo e($percentage); ?>%;"></div>
                        </div>
                        <div class="bar-value"><?php echo e($dept->documents_count); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state">
                        <i class="bi bi-building"></i>
                        <p>No department data available</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Document Types -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-pie-chart"></i> By Document Type
            </div>
            <div class="card-body">
                <div class="badge-grid">
                    <?php $__empty_1 = true; $__currentLoopData = $documentTypes->take(12); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="badge-item">
                            <?php echo e($type->document_type); ?> <strong><?php echo e($type->count); ?></strong>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="empty-state w-100">
                            <i class="bi bi-file-earmark"></i>
                            <p>No document types yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Uploads -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-clock-history"></i> Recent Uploads
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th style="width: 12%">Code</th>
                    <th style="width: 30%">Title</th>
                    <th style="width: 15%">Department</th>
                    <th style="width: 14%">Type</th>
                    <th style="width: 17%">Uploaded By</th>
                    <th style="width: 12%">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $recentUploads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><span class="doc-code"><?php echo e($doc->document_code); ?></span></td>
                        <td>
                            <a href="<?php echo e(route('documents.show', $doc)); ?>" class="doc-title-link">
                                <?php echo e(Str::limit($doc->title, 40)); ?>

                            </a>
                        </td>
                        <td>
                            <span class="dept-badge">
                                <?php echo e($doc->department?->name ?? 'N/A'); ?>

                            </span>
                        </td>
                        <td><?php echo e($doc->document_type); ?></td>
                        <td><?php echo e($doc->uploadedBy?->name ?? 'Unknown'); ?></td>
                        <td class="text-muted"><?php echo e($doc->created_at->format('M d, Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <p>No documents uploaded yet</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hali\Desktop\DMS\resources\views/dashboard.blade.php ENDPATH**/ ?>
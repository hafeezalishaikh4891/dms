

<?php $__env->startSection('title', 'Document Type Management — UITU DMS'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    /* ===== DOCUMENT TYPES PAGE ===== */
    
    .doctypes-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2rem;
        gap: 1rem;
    }

    .doctypes-header h2 {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.75rem;
    }

    .doctypes-header i {
        color: var(--accent);
        font-size: 1.5rem;
    }

    .doctypes-header-subtitle {
        font-size: 0.9rem;
        color: var(--text-secondary);
        margin-top: 0.25rem;
    }

    .btn-create-doctype {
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

    .btn-create-doctype:hover {
        background: var(--navy-light);
        color: white;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(15, 28, 46, 0.2);
    }

    .alert-success, .alert-danger {
        background: var(--surface-alt);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 1rem;
        margin-bottom: 1.5rem;
        font-size: 0.875rem;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }

    .alert-success {
        color: #1e8a5e;
        border-color: #c8e6c9;
        background: #edfaf4;
    }

    .alert-danger {
        color: #c0392b;
        border-color: #ffcccc;
        background: #fdf2f0;
    }

    .alert-success i, .alert-danger i {
        margin-top: 0.15rem;
        font-size: 1.125rem;
    }

    .alert-content {
        flex: 1;
    }

    .alert-close {
        background: none;
        border: none;
        cursor: pointer;
        color: inherit;
        opacity: 0.7;
        transition: opacity 0.15s;
    }

    .alert-close:hover {
        opacity: 1;
    }

    .doctypes-table-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .doctypes-table-header {
        background: var(--surface-alt);
        border-bottom: 1px solid var(--border);
        padding: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .doctypes-table-header h3 {
        margin: 0;
        font-size: 1rem;
        color: var(--navy);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .doctypes-table-header i {
        color: var(--accent);
    }

    .doctypes-count {
        font-size: 0.8125rem;
        color: var(--text-muted);
        background: white;
        padding: 0.4rem 0.75rem;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
    }

    .doctypes-table-body {
        overflow-x: auto;
    }

    .doctypes-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .doctypes-table thead {
        background: var(--surface-alt);
        border-bottom: 2px solid var(--border);
    }

    .doctypes-table thead th {
        padding: 0.875rem 1.25rem;
        text-align: left;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--navy);
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .doctypes-table tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background-color 0.15s;
    }

    .doctypes-table tbody tr:hover {
        background-color: var(--surface-alt);
    }

    .doctypes-table tbody td {
        padding: 1rem 1.25rem;
        font-size: 0.875rem;
        color: var(--text-primary);
        vertical-align: middle;
    }

    .doctype-name {
        font-weight: 600;
        color: var(--navy);
    }

    .doctype-code {
        background: var(--surface-alt);
        color: var(--navy);
        padding: 0.3rem 0.6rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-family: monospace;
        border: 1px solid var(--border);
    }

    .doctype-description {
        font-size: 0.8125rem;
        color: var(--text-muted);
        max-width: 300px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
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
        background: #f3f4f6;
        color: #6b7280;
        padding: 0.4rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        border: 1px solid #d1d5db;
    }

    .badge-count {
        display: inline-block;
        background: #e3f2fd;
        color: #1976d2;
        padding: 0.4rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
        border: 1px solid #bbdefb;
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

    .btn-action.btn-delete {
        background: #c0392b;
    }

    .btn-action.btn-delete:hover {
        background: #a93226;
    }

    .btn-action:disabled {
        background: #cbd5e0;
        color: #718096;
        cursor: not-allowed;
        opacity: 0.6;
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

    .doctypes-pagination {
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

    /* Modal Styling */
    .modal-content {
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-md);
    }

    .modal-header {
        background: var(--surface-alt);
        border-bottom: 1px solid var(--border);
        padding: 1.25rem;
    }

    .modal-header .modal-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--navy);
    }

    .modal-body {
        padding: 1.5rem;
    }

    .modal-body .form-label {
        font-size: 0.8125rem;
        font-weight: 700;
        color: var(--navy);
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 0.5rem;
    }

    .modal-body .form-control,
    .modal-body .form-select {
        font-size: 0.875rem;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0.625rem 0.875rem;
    }

    .modal-body .form-control:focus,
    .modal-body .form-select:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px var(--accent-glow);
    }

    .modal-body .form-text,
    .modal-body .invalid-feedback {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 0.3rem;
    }

    .modal-body .form-check-input {
        width: 18px;
        height: 18px;
        accent-color: var(--navy);
    }

    .modal-body .form-check-label {
        font-size: 0.875rem;
        color: var(--text-primary);
        margin-bottom: 0.3rem;
    }

    .modal-footer {
        background: var(--surface-alt);
        border-top: 1px solid var(--border);
        padding: 1.25rem;
    }

    .btn-modal-primary {
        background: var(--navy);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: var(--radius-sm);
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
    }

    .btn-modal-primary:hover {
        background: var(--navy-light);
        box-shadow: 0 4px 12px rgba(15, 28, 46, 0.2);
    }

    .btn-modal-secondary {
        background: var(--surface-alt);
        color: var(--text-primary);
        border: 1px solid var(--border);
        padding: 0.75rem 1.5rem;
        border-radius: var(--radius-sm);
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
    }

    .btn-modal-secondary:hover {
        background: var(--navy);
        color: white;
        border-color: var(--navy);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .doctypes-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .doctypes-table thead {
            display: none;
        }

        .doctypes-table,
        .doctypes-table tbody,
        .doctypes-table tr,
        .doctypes-table td {
            display: block;
            width: 100%;
        }

        .doctypes-table tr {
            margin-bottom: 1rem;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            overflow: hidden;
        }

        .doctypes-table td {
            padding: 0.75rem;
            padding-left: 35%;
            position: relative;
        }

        .doctypes-table td::before {
            content: attr(data-label);
            position: absolute;
            left: 0.75rem;
            font-weight: 700;
            font-size: 0.75rem;
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .btn-group-compact {
            flex-wrap: wrap;
        }

        .doctype-description {
            max-width: none;
            white-space: normal;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


<div class="doctypes-header">
    <div>
        <h2><i class="bi bi-tags"></i> Document Type Management</h2>
        <p class="doctypes-header-subtitle">Manage document types for organization and classification</p>
    </div>
    <button class="btn-create-doctype" data-bs-toggle="modal" data-bs-target="#createDocumentTypeModal">
        <i class="bi bi-plus-circle"></i> Add Document Type
    </button>
</div>


<?php if($errors->any()): ?>
    <div class="alert-danger">
        <i class="bi bi-exclamation-circle"></i>
        <div class="alert-content">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1" style="padding-left: 1.5rem;">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li style="font-size: 0.8rem;"><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <button class="alert-close" onclick="this.parentElement.style.display='none'">
            <i class="bi bi-x"></i>
        </button>
    </div>
<?php endif; ?>

<?php if(session('success')): ?>
    <div class="alert-success">
        <i class="bi bi-check-circle"></i>
        <div class="alert-content">
            <?php echo e(session('success')); ?>

        </div>
        <button class="alert-close" onclick="this.parentElement.style.display='none'">
            <i class="bi bi-x"></i>
        </button>
    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert-danger">
        <i class="bi bi-exclamation-triangle"></i>
        <div class="alert-content">
            <?php echo e(session('error')); ?>

        </div>
        <button class="alert-close" onclick="this.parentElement.style.display='none'">
            <i class="bi bi-x"></i>
        </button>
    </div>
<?php endif; ?>


<div class="doctypes-table-card">
    <div class="doctypes-table-header">
        <h3><i class="bi bi-list-check"></i> All Document Types</h3>
        <span class="doctypes-count"><?php echo e($documentTypes->total()); ?> total types</span>
    </div>

    <div class="doctypes-table-body">
        <?php if($documentTypes->count() > 0): ?>
            <table class="doctypes-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Code</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Documents</th>
                        <th>Created</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $documentTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td data-label="Name">
                                <div class="doctype-name"><?php echo e($type->name); ?></div>
                            </td>
                            <td data-label="Code">
                                <span class="doctype-code"><?php echo e($type->code); ?></span>
                            </td>
                            <td data-label="Description">
                                <div class="doctype-description">
                                    <?php echo e($type->description ?? '—'); ?>

                                </div>
                            </td>
                            <td data-label="Status">
                                <?php if($type->is_active): ?>
                                    <span class="badge-active">Active</span>
                                <?php else: ?>
                                    <span class="badge-inactive">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Documents">
                                <?php
                                    $docCount = \App\Models\Document::where('document_type', $type->code)->count();
                                ?>
                                <span class="badge-count"><?php echo e($docCount); ?></span>
                            </td>
                            <td data-label="Created">
                                <span class="timestamp"><?php echo e($type->created_at->format('M d, Y')); ?></span>
                            </td>
                            <td class="text-center" data-label="Actions">
                                <div class="btn-group-compact">
                                    <button class="btn-action btn-edit" data-bs-toggle="modal" data-bs-target="#editDocumentTypeModal<?php echo e($type->id); ?>" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <?php
                                        $documentsCount = \App\Models\Document::where('document_type', $type->code)->count();
                                    ?>
                                    <?php if($documentsCount === 0): ?>
                                        <form action="<?php echo e(route('admin.document-types.destroy', $type)); ?>" method="POST" style="display: inline;">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn-action btn-delete" title="Delete" onclick="return confirm('Are you sure you want to delete this document type?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button class="btn-action btn-delete" disabled title="Cannot delete - has documents">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>

                        
                        <div class="modal fade" id="editDocumentTypeModal<?php echo e($type->id); ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><i class="bi bi-pencil"></i> Edit Document Type</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST" action="<?php echo e(route('admin.document-types.update', $type)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="name<?php echo e($type->id); ?>" class="form-label">Name *</label>
                                                <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="name<?php echo e($type->id); ?>" name="name" value="<?php echo e(old('name', $type->name)); ?>" required>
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
                                                <label for="code<?php echo e($type->id); ?>" class="form-label">Code *</label>
                                                <input type="text" class="form-control <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="code<?php echo e($type->id); ?>" name="code" value="<?php echo e(old('code', $type->code)); ?>" placeholder="e.g., invoice_type" required pattern="^[a-z0-9_]+$" title="Only lowercase letters, numbers, and underscores">
                                                <?php $__errorArgs = ['code'];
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
                                                <label for="description<?php echo e($type->id); ?>" class="form-label">Description</label>
                                                <textarea class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="description<?php echo e($type->id); ?>" name="description" rows="3" placeholder="Optional description"><?php echo e(old('description', $type->description)); ?></textarea>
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
                                            <div class="mb-3">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input" id="is_active<?php echo e($type->id); ?>" name="is_active" value="1" <?php if(old('is_active', $type->is_active)): echo 'checked'; endif; ?>>
                                                    <label class="form-check-label" for="is_active<?php echo e($type->id); ?>">
                                                        Active
                                                    </label>
                                                    <small class="form-text d-block">Inactive types won't be available when uploading documents</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn-modal-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn-modal-primary">Update Document Type</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="bi bi-inbox"></i>
                </div>
                <p class="empty-state-text">No document types found</p>
            </div>
        <?php endif; ?>
    </div>

    
    <?php if($documentTypes->hasPages()): ?>
        <div class="doctypes-pagination">
            <?php echo e($documentTypes->links()); ?>

        </div>
    <?php endif; ?>
</div>


<div class="modal fade" id="createDocumentTypeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Create New Document Type</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?php echo e(route('admin.document-types.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name *</label>
                        <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="name" name="name" value="<?php echo e(old('name')); ?>" placeholder="e.g., Invoice, Contract" required>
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
                        <label for="code" class="form-label">Code *</label>
                        <input type="text" class="form-control <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="code" name="code" value="<?php echo e(old('code')); ?>" placeholder="e.g., invoice_type" required pattern="^[a-z0-9_]+$" title="Only lowercase letters, numbers, and underscores">
                        <small class="form-text d-block mt-1">Unique identifier - use lowercase letters, numbers, and underscores only</small>
                        <?php $__errorArgs = ['code'];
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
unset($__errorArgs, $__bag); ?>" id="description" name="description" rows="3" placeholder="Optional description of this document type"></textarea>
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
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" checked>
                            <label class="form-check-label" for="is_active">
                                Active
                            </label>
                            <small class="form-text d-block mt-1">Inactive types won't be available when uploading documents</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-modal-primary">Create Document Type</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    // Auto-dismiss alerts after 5 seconds
    setTimeout(() => {
        document.querySelectorAll('.alert-success').forEach(alert => {
            alert.style.display = 'none';
        });
    }, 5000);
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hali\Desktop\DMS\resources\views/admin/document-types/index.blade.php ENDPATH**/ ?>
@extends('layouts.app')

@section('title', 'Edit Document - ' . $document->document_code)

@section('content')
<style>
    /* Edit Document Styles */
    .edit-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--border);
    }

    .edit-header h1 {
        font-size: 1.25rem;
        margin-bottom: 0.25rem;
    }

    .edit-header p {
        margin: 0;
        color: var(--text-muted);
        font-size: 0.8125rem;
    }

    /* Info Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .info-cell {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem;
        background: var(--surface-alt);
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
    }

    .info-cell i {
        color: var(--accent);
        font-size: 1rem;
    }

    .info-cell-content {
        min-width: 0;
    }

    .info-cell-content small {
        display: block;
        font-size: 0.625rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-muted);
        font-weight: 700;
    }

    .info-cell-content span {
        font-size: 0.8125rem;
        color: var(--navy);
        font-weight: 600;
    }

    .doc-code-display {
        font-family: 'Courier New', monospace;
        color: var(--accent);
        font-weight: 700;
    }

    /* Form Styles */
    .form-label {
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--navy);
    }

    .form-label i {
        color: var(--accent);
        margin-right: 0.25rem;
    }

    .form-text {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    /* Visibility Switch */
    .visibility-switch {
        padding: 0.75rem;
        background: var(--surface-alt);
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
    }

    .form-check-input:checked {
        background-color: var(--success);
        border-color: var(--success);
    }

    .form-check-label {
        font-size: 0.875rem;
        color: var(--navy);
        font-weight: 500;
    }

    /* File List Compact */
    .file-list-compact {
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        overflow: hidden;
    }

    .file-item-compact {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0.75rem;
        border-bottom: 1px solid var(--border);
        background: var(--surface);
    }

    .file-item-compact:last-child {
        border-bottom: none;
    }

    .file-item-compact:hover {
        background: var(--surface-alt);
    }

    .file-info-compact {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .file-icon-sm {
        font-size: 1.25rem;
    }

    .file-icon-sm.pdf { color: var(--danger); }
    .file-icon-sm.image { color: var(--success); }
    .file-icon-sm.default { color: var(--text-muted); }

    .file-name-compact {
        font-size: 0.8125rem;
        color: var(--navy);
        font-weight: 600;
    }

    .file-meta-compact {
        display: flex;
        gap: 0.375rem;
        margin-top: 0.25rem;
    }

    .file-meta-tag {
        font-size: 0.625rem;
        padding: 0.0625rem 0.375rem;
        background: var(--surface-alt);
        border: 1px solid var(--border);
        border-radius: 3px;
        color: var(--text-secondary);
    }

    .file-actions-compact {
        display: flex;
        gap: 0.25rem;
    }

    .file-actions-compact .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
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

    /* Section Header */
    .section-header-sm {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-muted);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .section-header-sm i {
        color: var(--accent);
    }

    /* Responsive */
    @media (max-width: 767.98px) {
        .info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Edit Header -->
<div class="edit-header">
    <div>
        <h1><i class="bi bi-pencil-square" style="color: var(--accent);"></i> Edit Document</h1>
        <p>Modify document details and manage files</p>
    </div>
    <a href="{{ route('documents.show', $document) }}" class="btn btn-sm btn-outline-primary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-lg-10 offset-lg-1">
        <!-- Document Information Card -->
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-info-circle"></i> Document Information
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-cell">
                        <i class="bi bi-hash"></i>
                        <div class="info-cell-content">
                            <small>Document Code</small>
                            <span class="doc-code-display">{{ $document->document_code }}</span>
                        </div>
                    </div>
                    <div class="info-cell">
                        <i class="bi bi-building"></i>
                        <div class="info-cell-content">
                            <small>Department</small>
                            <span>{{ $document->department->name }}</span>
                        </div>
                    </div>
                    <div class="info-cell">
                        <i class="bi bi-person"></i>
                        <div class="info-cell-content">
                            <small>Uploaded By</small>
                            <span>{{ $document->uploadedBy->name }}</span>
                        </div>
                    </div>
                    <div class="info-cell">
                        <i class="bi bi-clock-history"></i>
                        <div class="info-cell-content">
                            <small>Uploaded On</small>
                            <span>{{ $document->created_at->format('M d, Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form Card -->
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-pencil"></i> Edit Details
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('documents.update', $document) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="document_code" class="form-label">
                                <i class="bi bi-hash"></i> Document Code <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('document_code') is-invalid @enderror" id="document_code" name="document_code" value="{{ old('document_code', $document->document_code) }}" required placeholder="e.g., PROC-2026-001">
                            <div class="form-text">Unique code with uppercase letters, numbers, and hyphens</div>
                            @error('document_code')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="document_date" class="form-label">
                                <i class="bi bi-calendar3"></i> Document Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control @error('document_date') is-invalid @enderror" id="document_date" name="document_date" value="{{ old('document_date', $document->document_date->format('Y-m-d')) }}" required>
                            @error('document_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="document_type" class="form-label">
                            <i class="bi bi-tag"></i> Document Type <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('document_type') is-invalid @enderror" id="document_type" name="document_type" required>
                            <option value="">Select Document Type</option>
                            @foreach($documentTypes ?? [] as $key => $value)
                                <option value="{{ $key }}" @selected(old('document_type', $document->document_type) == $key)>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                        @error('document_type')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">
                            <i class="bi bi-file-earmark-text"></i> Document Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $document->title) }}" required placeholder="Enter document title">
                        @error('title')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">
                            <i class="bi bi-chat-left-quote"></i> Description (Optional)
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="Add a description for this document">{{ old('description', $document->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <div class="visibility-switch">
                            <div class="form-check form-switch">
                                <input type="checkbox" class="form-check-input" id="is_visible" name="is_visible" value="1" @checked(old('is_visible', $document->is_visible))>
                                <label class="form-check-label" for="is_visible">
                                    <i class="bi bi-{{ old('is_visible', $document->is_visible) ? 'eye' : 'lock' }}"></i>
                                    Make visible to all departments
                                </label>
                                <div class="form-text">If unchecked, only Procurement department can access this document</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between gap-2">
                        <a href="{{ route('documents.show', $document) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Attached Files Card -->
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-file-earmark-arrow-down"></i> Attached Files
                <span class="badge ms-2" style="background: var(--accent); color: var(--navy);">{{ $document->files->count() }}</span>
            </div>
            <div class="p-0">
                @if($document->files->count() > 0)
                    <div class="file-list-compact">
                        @foreach($document->files as $file)
                            @php
                                $ext = strtolower(pathinfo($file->file_name, PATHINFO_EXTENSION));
                                $iconClass = match($ext) {
                                    'pdf' => 'bi-file-pdf',
                                    'png', 'jpg', 'jpeg' => 'bi-image',
                                    default => 'bi-file-earmark'
                                };
                                $iconType = match($ext) {
                                    'pdf' => 'pdf',
                                    'png', 'jpg', 'jpeg' => 'image',
                                    default => 'default'
                                };
                            @endphp
                            <div class="file-item-compact">
                                <div class="file-info-compact">
                                    <i class="bi {{ $iconClass }} file-icon-sm {{ $iconType }}"></i>
                                    <div>
                                        <div class="file-name-compact">{{ $file->file_name }}</div>
                                        <div class="file-meta-compact">
                                            <span class="file-meta-tag">{{ $file->getFileTypeLabel() }}</span>
                                            <span class="file-meta-tag">{{ $file->getReadableFileSize() }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="file-actions-compact">
                                    <a href="{{ route('documents.files.preview', [$document, $file]) }}" class="btn btn-outline-primary" target="_blank" title="Preview">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('documents.files.download', [$document, $file]) }}" class="btn btn-accent" title="Download">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    <form method="POST" action="{{ route('documents.files.delete', [$document, $file]) }}" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Delete this file?')" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state-sm">
                        <i class="bi bi-inbox"></i>
                        <p>No files attached to this document</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Add More Files Card -->
        <div class="card">
            <div class="card-header">
                <i class="bi bi-cloud-upload"></i> Add More Files
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('documents.files.add', $document) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label for="newFile" class="form-label">
                                <i class="bi bi-file-earmark-arrow-up"></i> Select File
                            </label>
                            <input type="file" class="form-control @error('file') is-invalid @enderror" id="newFile" name="file" accept=".pdf,.jpg,.jpeg,.png" required>
                            <div class="form-text">Accepted: PDF, JPG, PNG (Max 50MB)</div>
                            @error('file')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-5">
                            <label for="newFileType" class="form-label">
                                <i class="bi bi-tag"></i> File Type <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('file_type') is-invalid @enderror" id="newFileType" name="file_type" required>
                                <option value="">Select Type</option>
                                <option value="invoice">Invoice</option>
                                <option value="quote">Quote</option>
                                <option value="approval">Approval</option>
                                <option value="receipt">Receipt</option>
                                <option value="contract">Contract</option>
                                <option value="supporting_doc">Supporting Document</option>
                                <option value="other">Other</option>
                            </select>
                            @error('file_type')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-cloud-upload"></i> Upload File
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

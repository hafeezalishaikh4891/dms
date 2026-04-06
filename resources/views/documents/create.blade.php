@extends('layouts.app')

@section('title', 'Upload Document — UITU DMS')

@section('styles')
<style>
    /* ===================================================
       UPLOAD DOCUMENT — UITU DMS
       Inherits design tokens from layouts/app.blade.php
    =================================================== */

    /* ── Page Header ── */
    .upload-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 1.75rem;
    }

    /* ── Form Layout ── */
    .form-wrap {
        max-width: 820px;
        margin: 0 auto;
    }

    /* ── Form Section Card ── */
    .form-section {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        margin-bottom: 1.25rem;
        overflow: hidden;
    }
    .form-section-header {
        background: var(--navy);
        color: white;
        padding: 0.8rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        font-weight: 700;
        letter-spacing: 0.2px;
    }
    .form-section-header i { color: var(--accent); font-size: 1rem; }
    .form-section-body { padding: 1.375rem 1.25rem; }

    /* ── Form controls — override Bootstrap defaults ── */
    .form-control,
    .form-select {
        font-size: 0.9rem;
        border-color: var(--border);
        border-radius: var(--radius-sm);
        padding: 0.5625rem 0.875rem;
        color: var(--text-primary);
        transition: border-color 0.15s, box-shadow 0.15s;
        background-color: var(--surface);
    }
    .form-control:focus,
    .form-select:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px var(--accent-glow);
        outline: none;
    }
    .form-control.is-invalid,
    .form-select.is-invalid {
        border-color: var(--danger);
        box-shadow: none;
    }
    .form-control.is-invalid:focus,
    .form-select.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(192,57,43,0.12);
    }
    .form-label {
        font-size: 0.8125rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.375rem;
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }
    .form-label i { color: var(--accent); font-size: 0.875rem; }
    .form-label .req { color: var(--danger); margin-left: 1px; }
    .form-hint {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 0.3rem;
    }
    .invalid-feedback {
        font-size: 0.78rem;
        color: var(--danger);
        font-weight: 500;
        margin-top: 0.3rem;
    }

    /* ── Upload Drop Zone ── */
    .upload-zone {
        border: 2px dashed var(--border);
        border-radius: var(--radius);
        background: var(--surface-alt);
        padding: 1.25rem;
        transition: border-color 0.2s, background 0.2s;
    }
    .upload-zone.drag-over {
        border-color: var(--accent);
        background: var(--accent-glow);
    }

    /* ── File Row ── */
    .file-row {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0.75rem 1rem;
        margin-bottom: 0.625rem;
        display: grid;
        grid-template-columns: 1fr 160px 36px;
        gap: 0.625rem;
        align-items: start;
        animation: rowIn 0.2s ease;
    }
    @keyframes rowIn {
        from { opacity: 0; transform: translateY(-6px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .file-row:last-child { margin-bottom: 0; }

    .btn-remove-file {
        width: 36px; height: 36px;
        display: flex; align-items: center; justify-content: center;
        background: transparent;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        color: var(--text-muted);
        font-size: 0.875rem;
        cursor: pointer;
        transition: background 0.15s, color 0.15s, border-color 0.15s;
        flex-shrink: 0;
        padding: 0;
    }
    .btn-remove-file:hover {
        background: var(--danger-bg);
        border-color: var(--danger);
        color: var(--danger);
    }
    .btn-remove-file:disabled,
    .btn-remove-file[data-first="true"] {
        opacity: 0.25;
        pointer-events: none;
    }

    /* ── Add File Button ── */
    .btn-add-file {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        font-size: 0.8125rem;
        font-weight: 700;
        color: var(--navy);
        background: transparent;
        border: 1.5px dashed var(--border);
        border-radius: var(--radius-sm);
        padding: 0.45rem 0.875rem;
        cursor: pointer;
        transition: border-color 0.15s, color 0.15s, background 0.15s;
        margin-top: 0.75rem;
    }
    .btn-add-file:hover {
        border-color: var(--accent);
        color: #7a5d00;
        background: var(--accent-glow);
    }

    /* ── File info hint ── */
    .file-formats {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        flex-wrap: wrap;
        margin-top: 0.875rem;
        padding-top: 0.875rem;
        border-top: 1px solid var(--border);
    }
    .format-chip {
        font-size: 0.675rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        background: var(--surface-alt);
        border: 1px solid var(--border);
        color: var(--text-secondary);
        padding: 0.15rem 0.5rem;
        border-radius: 4px;
    }
    .file-formats .fhint {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-left: auto;
    }

    /* ── Action Bar ── */
    .action-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
        padding-top: 0.25rem;
    }

    .btn-cancel {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-secondary);
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0.55rem 1.125rem;
        text-decoration: none;
        transition: border-color 0.15s, color 0.15s, background 0.15s;
    }
    .btn-cancel:hover {
        border-color: var(--navy);
        color: var(--navy);
        background: var(--surface-alt);
    }

    .btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.875rem;
        font-weight: 700;
        color: white;
        background: var(--navy);
        border: none;
        border-radius: var(--radius-sm);
        padding: 0.55rem 1.5rem;
        cursor: pointer;
        transition: background 0.15s, box-shadow 0.15s;
    }
    .btn-submit:hover {
        background: var(--navy-light);
        box-shadow: 0 4px 12px rgba(15,28,46,0.22);
    }
    .btn-submit i { font-size: 0.9rem; }

    /* ── Success Modal ── */
    .success-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 2000;
        animation: fadeIn 0.3s ease;
    }
    .success-modal-overlay.show {
        display: flex;
    }
    .success-modal {
        background: white;
        border-radius: var(--radius);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        max-width: 500px;
        width: 90%;
        padding: 2rem;
        text-align: center;
        animation: slideUp 0.3s ease;
    }
    .success-modal-icon {
        font-size: 3rem;
        color: #28a745;
        margin-bottom: 1rem;
    }
    .success-modal h3 {
        font-size: 1.5rem;
        color: var(--navy);
        margin-bottom: 0.5rem;
        font-weight: 700;
    }
    .success-modal p {
        font-size: 0.9rem;
        color: var(--text-secondary);
        margin-bottom: 1.5rem;
        line-height: 1.5;
    }
    .success-modal-details {
        background: var(--surface-alt);
        border-left: 4px solid var(--accent);
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-radius: 0.375rem;
        text-align: left;
        font-size: 0.85rem;
        color: var(--text-primary);
    }
    .success-modal-details strong {
        color: var(--navy);
    }
    .success-modal-buttons {
        display: flex;
        gap: 0.75rem;
        justify-content: center;
        flex-wrap: wrap;
    }
    .modal-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
        font-weight: 600;
        padding: 0.65rem 1.5rem;
        border-radius: 0.375rem;
        border: none;
        cursor: pointer;
        transition: all 0.15s;
        text-decoration: none;
    }
    .modal-btn-primary {
        background: var(--navy);
        color: white;
    }
    .modal-btn-primary:hover {
        background: #1a3a52;
        box-shadow: 0 4px 12px rgba(15, 28, 46, 0.2);
    }
    .modal-btn-secondary {
        background: var(--surface);
        color: var(--navy);
        border: 2px solid var(--navy);
    }
    .modal-btn-secondary:hover {
        background: var(--surface-alt);
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes slideUp {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    @media (max-width: 575px) {
        .file-row {
            grid-template-columns: 1fr 36px;
            grid-template-rows: auto auto;
        }
        .file-row select { grid-column: 1; }
        .file-row .btn-remove-file { grid-row: 1; grid-column: 2; }
        .action-bar { flex-direction: column-reverse; }
        .btn-cancel, .btn-submit { width: 100%; justify-content: center; }
    }
</style>
@endsection

@section('content')

{{-- ===== PAGE HEADER ===== --}}
<div class="upload-header">
    <div>
        <h2 class="page-heading mb-0">
            <i class="bi bi-cloud-upload-fill" style="color:var(--accent); font-size:1.1rem;"></i>
            Upload Document
        </h2>
        <p class="page-subheading">Fill in the details below and attach the relevant files.</p>
    </div>
    <a href="{{ route('documents.index') }}" class="btn-cancel">
        <i class="bi bi-arrow-left"></i> Back to Documents
    </a>
</div>

{{-- ===== FORM ===== --}}
<div class="form-wrap">
    <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" id="uploadForm" novalidate>
        @csrf

        {{-- ── Section 1: Document Details ── --}}
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-info-circle-fill"></i>
                Document Information
            </div>
            <div class="form-section-body">

                <div class="row g-3 mb-3">
                    {{-- Document Code --}}
                    <div class="col-md-6">
                        <label for="document_code" class="form-label">
                            <i class="bi bi-hash"></i> Document Code <span class="req">*</span>
                        </label>
                        <input
                            type="text"
                            id="document_code"
                            name="document_code"
                            class="form-control @error('document_code') is-invalid @enderror"
                            placeholder="e.g., PROC-2026-001"
                            value="{{ old('document_code') }}"
                            autocomplete="off"
                            required
                        >
                        <p class="form-hint"><i class="bi bi-info-circle"></i> Uppercase letters, numbers, and hyphens only.</p>
                        @error('document_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Document Date --}}
                    <div class="col-md-6">
                        <label for="document_date" class="form-label">
                            <i class="bi bi-calendar3"></i> Document Date <span class="req">*</span>
                        </label>
                        <input
                            type="date"
                            id="document_date"
                            name="document_date"
                            class="form-control @error('document_date') is-invalid @enderror"
                            value="{{ old('document_date', now()->format('Y-m-d')) }}"
                            required
                        >
                        @error('document_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Department --}}
                <div class="mb-3">
                    <label for="department_id" class="form-label">
                        <i class="bi bi-building"></i> Department <span class="req">*</span>
                    </label>
                    <select
                        id="department_id"
                        name="department_id"
                        class="form-select @error('department_id') is-invalid @enderror"
                        required
                    >
                        <option value="">— Select Department —</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" @selected(old('department_id') == $dept->id)>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Document Title --}}
                <div class="mb-3">
                    <label for="title" class="form-label">
                        <i class="bi bi-file-earmark-text"></i> Document Title <span class="req">*</span>
                    </label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="form-control @error('title') is-invalid @enderror"
                        placeholder="Enter a clear, descriptive title"
                        value="{{ old('title') }}"
                        required
                    >
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Document Type --}}
                <div class="mb-3">
                    <label for="document_type" class="form-label">
                        <i class="bi bi-tag"></i> Document Type <span class="req">*</span>
                    </label>
                    <select
                        id="document_type"
                        name="document_type"
                        class="form-select @error('document_type') is-invalid @enderror"
                        required
                    >
                        <option value="">— Select Document Type —</option>
                        @foreach($documentTypes as $key => $value)
                            <option value="{{ $key }}" @selected(old('document_type') == $key)>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                    @error('document_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-0">
                    <label for="description" class="form-label">
                        <i class="bi bi-chat-left-quote"></i> Description
                        <span style="font-weight:400; color:var(--text-muted); font-size:0.75rem;">(Optional)</span>
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="3"
                        placeholder="Briefly describe the purpose or contents of this document…"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- ── Section 2: File Uploads ── --}}
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-paperclip"></i>
                Attach Files
            </div>
            <div class="form-section-body">

                <p style="font-size:0.8125rem; color:var(--text-secondary); margin-bottom:1rem;">
                    Attach one or more files. Each file must have a type selected.
                    You can upload invoices, quotes, approvals, and other supporting documents together.
                </p>

                {{-- Upload Zone --}}
                <div class="upload-zone" id="filesContainer">

                    {{-- First file row (non-removable) --}}
                    <div class="file-row" data-index="0">
                        <input
                            type="file"
                            class="form-control @error('files.0') is-invalid @enderror"
                            name="files[]"
                            accept=".pdf,.jpg,.jpeg,.png"
                            required
                        >
                        <select
                            class="form-select @error('file_types.0') is-invalid @enderror"
                            name="file_types[]"
                            required
                        >
                            <option value="">— Type —</option>
                            <option value="invoice">Invoice</option>
                            <option value="quote">Quote</option>
                            <option value="approval">Approval</option>
                            <option value="receipt">Receipt</option>
                            <option value="contract">Contract</option>
                            <option value="supporting_doc">Supporting Doc</option>
                            <option value="other">Other</option>
                        </select>
                        {{-- Disabled remove button for first row (visual symmetry) --}}
                        <button type="button" class="btn-remove-file" disabled aria-label="Cannot remove first file" title="First file is required">
                            <i class="bi bi-trash3"></i>
                        </button>
                        @error('files.0')
                            <div class="invalid-feedback" style="grid-column:1/-1;">{{ $message }}</div>
                        @enderror
                        @error('file_types.0')
                            <div class="invalid-feedback" style="grid-column:1/-1;">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- Add File Button --}}
                <button type="button" class="btn-add-file" id="addFileBtn">
                    <i class="bi bi-plus-circle-fill"></i> Add Another File
                </button>

                {{-- Format hints --}}
                <div class="file-formats">
                    <span class="format-chip">PDF</span>
                    <span class="format-chip">JPG</span>
                    <span class="format-chip">JPEG</span>
                    <span class="format-chip">PNG</span>
                    <span class="fhint"><i class="bi bi-hdd"></i> Max 50 MB per file</span>
                </div>

                @error('files')
                    <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                @enderror

            </div>
        </div>

        {{-- ── Action Bar ── --}}
        <div class="action-bar">
            <a href="{{ route('documents.index') }}" class="btn-cancel">
                <i class="bi bi-x-lg"></i> Cancel
            </a>
            <button type="submit" class="btn-submit" id="submitBtn">
                <i class="bi bi-cloud-upload-fill"></i> Upload Document
            </button>
        </div>

    </form>
</div>

{{-- Success Modal --}}
<div class="success-modal-overlay" id="successModal">
    <div class="success-modal">
        <div class="success-modal-icon">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <h3>Document Uploaded Successfully!</h3>
        <p>Your document has been uploaded and is now available in the system.</p>
        
        <div class="success-modal-details">
            <div><strong>Document Code:</strong> <span id="modalDocCode"></span></div>
            <div style="margin-top: 0.5rem;"><strong>Files:</strong> <span id="modalFileCount"></span></div>
        </div>
        
        <div class="success-modal-buttons">
            <button class="modal-btn modal-btn-primary" id="uploadAnotherBtn">
                <i class="bi bi-cloud-upload"></i> Upload Another Document
            </button>
            <a href="{{ route('documents.index') }}" class="modal-btn modal-btn-secondary">
                <i class="bi bi-file-earmark-text"></i> Back to Documents
            </a>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
(function () {
    /* ── File row template ── */
    const FILE_TYPES_OPTIONS = `
        <option value="">— Type —</option>
        <option value="invoice">Invoice</option>
        <option value="quote">Quote</option>
        <option value="approval">Approval</option>
        <option value="receipt">Receipt</option>
        <option value="contract">Contract</option>
        <option value="supporting_doc">Supporting Doc</option>
        <option value="other">Other</option>
    `;

    function makeFileRow(index) {
        const row = document.createElement('div');
        row.className = 'file-row';
        row.dataset.index = index;
        row.innerHTML = `
            <input type="file" class="form-control" name="files[]" accept=".pdf,.jpg,.jpeg,.png" required>
            <select class="form-select" name="file_types[]" required>
                ${FILE_TYPES_OPTIONS}
            </select>
            <button type="button" class="btn-remove-file" aria-label="Remove this file" title="Remove file">
                <i class="bi bi-trash3"></i>
            </button>
        `;
        row.querySelector('.btn-remove-file').addEventListener('click', function () {
            row.remove();
        });
        return row;
    }

    /* ── Add File ── */
    const container  = document.getElementById('filesContainer');
    const addFileBtn = document.getElementById('addFileBtn');

    addFileBtn.addEventListener('click', function () {
        const index = container.querySelectorAll('.file-row').length;
        container.appendChild(makeFileRow(index));
    });

    /* ── Submit button loading state ── */
    const form      = document.getElementById('uploadForm');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', function () {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Uploading…';
    });

    /* ── Drag-over highlight on upload zone ── */
    container.addEventListener('dragover', function (e) {
        e.preventDefault();
        container.classList.add('drag-over');
    });
    ['dragleave', 'drop'].forEach(function (evt) {
        container.addEventListener(evt, function () {
            container.classList.remove('drag-over');
        });
    });

    /* ── Success Modal Handling ── */
    const successModal = document.getElementById('successModal');
    const uploadAnotherBtn = document.getElementById('uploadAnotherBtn');
    const successMessage = document.querySelector('.alert-success');

    if (successMessage) {
        // Extract document code and file count from session data in page
        const docCode = successMessage.getAttribute('data-document-code') || 'N/A';
        const fileCount = successMessage.getAttribute('data-file-count') || '0';
        
        // Populate modal with details
        document.getElementById('modalDocCode').textContent = docCode;
        document.getElementById('modalFileCount').textContent = fileCount + ' file(s)';
        
        // Show modal
        successModal.classList.add('show');
    }

    // Handle "Upload Another Document" button
    if (uploadAnotherBtn) {
        uploadAnotherBtn.addEventListener('click', function () {
            successModal.classList.remove('show');
            form.reset();
            
            // Reset file input area (remove extra file rows, keep only first one)
            const fileRows = container.querySelectorAll('.file-row');
            for (let i = fileRows.length - 1; i > 0; i--) {
                fileRows[i].remove();
            }
            
            // Re-enable submit button
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-cloud-upload-fill"></i> Upload Document';
            
            // Scroll to top of form
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Close modal on overlay click
    successModal.addEventListener('click', function (e) {
        if (e.target === this) {
            this.classList.remove('show');
        }
    });
})();
</script>
@endsection
@extends('layouts.app')

@section('title', 'Document - ' . $document->document_code)

@section('content')
<style>
    /* Compact Document View */
    .doc-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--border);
    }

    .doc-title-section h1 {
        font-size: 1.25rem;
        margin-bottom: 0.25rem;
    }

    .doc-meta {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .doc-code-badge {
        font-family: 'Courier New', monospace;
        font-weight: 700;
        color: var(--accent);
        background: var(--accent-glow);
        padding: 0.125rem 0.5rem;
        border-radius: 4px;
        font-size: 0.75rem;
    }

    .visibility-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.125rem 0.375rem;
        border-radius: 4px;
        font-size: 0.6875rem;
        font-weight: 600;
    }

    .visibility-badge.public { background: var(--success-bg); color: var(--success); }
    .visibility-badge.private { background: var(--warning-bg); color: var(--warning); }

    /* Compact Info Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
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

    /* File Details Row */
    .file-details-row {
        display: flex;
        gap: 1.5rem;
        padding: 0.5rem 0.75rem;
        background: var(--surface-alt);
        border-radius: var(--radius-sm);
        margin-bottom: 0.75rem;
        border: 1px solid var(--border);
    }

    .file-detail {
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .file-detail small {
        font-size: 0.625rem;
        color: var(--text-muted);
        text-transform: uppercase;
    }

    .file-detail span {
        font-size: 0.75rem;
        color: var(--navy);
        font-weight: 600;
    }

    .file-type-tag {
        padding: 0.0625rem 0.375rem;
        border-radius: 3px;
        font-size: 0.625rem;
        font-weight: 700;
        text-transform: uppercase;
        background: var(--navy);
        color: white;
    }

    /* Description */
    .description-box {
        padding: 0.5rem 0.75rem;
        background: var(--accent-glow);
        border-radius: var(--radius-sm);
        border-left: 3px solid var(--accent);
        margin-bottom: 0.75rem;
    }

    .description-box small {
        display: block;
        font-size: 0.625rem;
        text-transform: uppercase;
        color: var(--text-muted);
        font-weight: 700;
        margin-bottom: 0.25rem;
    }

    .description-box p {
        font-size: 0.8125rem;
        color: var(--text-secondary);
        margin: 0;
    }

    /* QR & Status Side Panel */
    .side-panel {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .qr-box {
        text-align: center;
        padding: 0.75rem;
        background: var(--surface-alt);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
    }

    .qr-box i {
        font-size: 3rem;
        color: var(--navy);
    }

    .qr-box small {
        display: block;
        font-size: 0.625rem;
        color: var(--text-muted);
        margin-top: 0.25rem;
        word-break: break-all;
    }

    .status-box {
        padding: 0.75rem;
        background: var(--surface-alt);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
    }

    .status-box small {
        display: block;
        font-size: 0.625rem;
        text-transform: uppercase;
        color: var(--text-muted);
        font-weight: 700;
        margin-bottom: 0.375rem;
    }

    .status-badge-lg {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        border-radius: var(--radius-sm);
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-badge-lg.public { background: var(--success-bg); color: var(--success); }
    .status-badge-lg.private { background: var(--warning-bg); color: var(--warning); }

    /* Compact File List */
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

    /* Compact Audit Log */
    .audit-list-compact {
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        overflow: hidden;
    }

    .audit-item-compact {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.375rem 0.75rem;
        border-bottom: 1px solid var(--border);
        font-size: 0.8125rem;
    }

    .audit-item-compact:last-child {
        border-bottom: none;
    }

    .audit-main-compact {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .audit-icon-xs {
        width: 20px;
        height: 20px;
        border-radius: 3px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.625rem;
    }

    .audit-icon-xs.upload { background: var(--success-bg); color: var(--success); }
    .audit-icon-xs.download { background: #e0f2fe; color: #0284c7; }
    .audit-icon-xs.view { background: var(--surface-alt); color: var(--text-muted); }

    .audit-action-tag {
        font-size: 0.625rem;
        padding: 0.0625rem 0.375rem;
        border-radius: 3px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .audit-action-tag.upload { background: var(--success-bg); color: var(--success); }
    .audit-action-tag.download { background: #e0f2fe; color: #0284c7; }
    .audit-action-tag.view { background: var(--surface-alt); color: var(--text-muted); }

    .audit-user-name {
        color: var(--navy);
        font-weight: 600;
    }

    .audit-time-compact {
        font-size: 0.6875rem;
        color: var(--text-muted);
    }

    /* Section Headers */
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

    /* Empty State Compact */
    .empty-state-compact {
        text-align: center;
        padding: 1rem;
        color: var(--text-muted);
        font-size: 0.8125rem;
    }

    .empty-state-compact i {
        font-size: 1.5rem;
        color: var(--border);
        margin-bottom: 0.25rem;
    }

    /* Responsive */
    @media (max-width: 991.98px) {
        .info-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 575.98px) {
        .info-grid {
            grid-template-columns: 1fr;
        }
        .file-details-row {
            flex-direction: column;
            gap: 0.5rem;
        }
    }
</style>

<!-- Compact Header -->
<div class="doc-header">
    <div class="doc-title-section">
        <h1><i class="bi bi-file-earmark-text" style="color: var(--accent);"></i> {{ Str::limit($document->title, 50) }}</h1>
        <div class="doc-meta">
            <span class="doc-code-badge">{{ $document->document_code }}</span>
            <span class="visibility-badge {{ $document->is_visible ? 'public' : 'private' }}">
                <i class="bi bi-{{ $document->is_visible ? 'eye' : 'lock' }}"></i>
                {{ $document->is_visible ? 'Public' : 'Private' }}
            </span>
        </div>
    </div>
    <a href="{{ route('documents.index') }}" class="btn btn-sm btn-outline-primary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<!-- Main Content Grid -->
<div class="row g-3">
    <!-- Left Column: Document Info -->
    <div class="col-lg-9">
        <!-- Info Grid -->
        <div class="info-grid">
            <div class="info-cell">
                <i class="bi bi-calendar3"></i>
                <div class="info-cell-content">
                    <small>Document Date</small>
                    <span>{{ $document->document_date?->format('M d, Y') ?? 'N/A' }}</span>
                </div>
            </div>
            <div class="info-cell">
                <i class="bi bi-clock-history"></i>
                <div class="info-cell-content">
                    <small>Uploaded</small>
                    <span>{{ $document->created_at->format('M d, Y') }}</span>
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
                    <small>By</small>
                    <span>{{ $document->uploadedBy->name }}</span>
                </div>
            </div>
        </div>

        <!-- File Details -->
        <div class="file-details-row">
            <div class="file-detail">
                <small>File:</small>
                <span>{{ $document->file_name }}</span>
            </div>
            <div class="file-detail">
                <small>Type:</small>
                <span class="file-type-tag">{{ strtoupper(pathinfo($document->file_name, PATHINFO_EXTENSION)) }}</span>
            </div>
            <div class="file-detail">
                <small>MIME:</small>
                <span>{{ $document->mime_type }}</span>
            </div>
        </div>

        <!-- Description -->
        @if($document->description)
            <div class="description-box">
                <small><i class="bi bi-chat-left-quote"></i> Description</small>
                <p>{{ $document->description }}</p>
            </div>
        @endif

        <!-- Attached Files -->
        <div class="mb-3">
            <div class="section-header-sm">
                <i class="bi bi-file-earmark-arrow-down"></i> Attached Files ({{ $document->files->count() }})
            </div>
            <div class="file-list-compact">
                @forelse($document->files as $file)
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
                                <div class="file-name-compact">{{ Str::limit($file->file_name, 30) }}</div>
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
                        </div>
                    </div>
                @empty
                    <div class="empty-state-compact">
                        <i class="bi bi-inbox"></i>
                        <p>No files attached</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Access History -->
        <div>
            <div class="section-header-sm">
                <i class="bi bi-clock-history"></i> Access History
            </div>
            <div class="audit-list-compact">
                @forelse($auditLogs->take(5) as $log)
                    @php
                        $actionIcon = match($log->action) {
                            'upload' => 'bi-cloud-upload',
                            'download' => 'bi-cloud-download',
                            default => 'bi-eye'
                        };
                        $actionClass = match($log->action) {
                            'upload' => 'upload',
                            'download' => 'download',
                            default => 'view'
                        };
                    @endphp
                    <div class="audit-item-compact">
                        <div class="audit-main-compact">
                            <i class="bi {{ $actionIcon }} audit-icon-xs {{ $actionClass }}"></i>
                            <span class="audit-action-tag {{ $actionClass }}">{{ ucfirst($log->action) }}</span>
                            <span class="audit-user-name">{{ $log->user->name }}</span>
                        </div>
                        <span class="audit-time-compact">{{ $log->created_at->diffForHumans() }}</span>
                    </div>
                @empty
                    <div class="empty-state-compact">
                        <i class="bi bi-clipboard-check"></i>
                        <p>No history yet</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right Column: QR & Status -->
    <div class="col-lg-3">
        <div class="side-panel">
            <!-- QR Code -->
            @if($qrCode)
                <div>
                    <div class="section-header-sm">
                        <i class="bi bi-qr-code"></i> QR Code
                    </div>
                    <div class="qr-box">
                        <i class="bi bi-qr-code"></i>
                        <small>{{ Str::limit($qrCode->qr_code_data, 40) }}</small>
                    </div>
                </div>
            @endif

            <!-- Status -->
            <div>
                <div class="section-header-sm">
                    <i class="bi bi-shield-check"></i> Status
                </div>
                <div class="status-box">
                    <small>Access Level</small>
                    <span class="status-badge-lg {{ $document->is_visible ? 'public' : 'private' }}">
                        <i class="bi bi-{{ $document->is_visible ? 'eye-fill' : 'lock-fill' }}"></i>
                        {{ $document->is_visible ? 'Public' : 'Private' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

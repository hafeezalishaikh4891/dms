@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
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
    <p class="page-subheading">UITU DMS · {{ now()->format('M d, Y') }}</p>
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    @can('documents.upload')
        <a href="{{ route('documents.create') }}" class="quick-action-btn">
            <i class="bi bi-cloud-upload"></i> Upload Document
        </a>
    @endcan
    @can('documents.view')
        <a href="{{ route('documents.index') }}" class="quick-action-btn">
            <i class="bi bi-file-earmark-text"></i> View All Documents
        </a>
    @endcan
    @if(Auth::user()->hasRole('Admin'))
        <a href="{{ route('admin.dashboard') }}" class="quick-action-btn">
            <i class="bi bi-speedometer2"></i> Admin Panel
        </a>
    @endif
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
                <div class="stat-value">{{ $totalDocuments ?? 0 }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-calendar-check"></i>
            </div>
            <div class="stat-info">
                <h6>This Year ({{ now()->year }})</h6>
                <div class="stat-value">{{ $thisYearDocuments ?? 0 }}</div>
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
                <div class="stat-value">{{ $documentsByDepartment->count() ?? 0 }}</div>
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
                <div class="stat-value">{{ $documentTypes->count() ?? 0 }}</div>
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
                @php
                    $maxCount = $documentsByDepartment->max('documents_count') ?: 1;
                @endphp
                @forelse($documentsByDepartment as $dept)
                    @php
                        $percentage = $maxCount > 0 ? ($dept->documents_count / $maxCount) * 100 : 0;
                    @endphp
                    <div class="bar-item">
                        <div class="bar-label">{{ $dept->name }}</div>
                        <div class="bar-container">
                            <div class="bar-fill {{ $loop->first ? 'accent' : '' }}" style="width: {{ $percentage }}%;"></div>
                        </div>
                        <div class="bar-value">{{ $dept->documents_count }}</div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="bi bi-building"></i>
                        <p>No department data available</p>
                    </div>
                @endforelse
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
                    @forelse($documentTypes->take(12) as $type)
                        <div class="badge-item">
                            {{ $type->document_type }} <strong>{{ $type->count }}</strong>
                        </div>
                    @empty
                        <div class="empty-state w-100">
                            <i class="bi bi-file-earmark"></i>
                            <p>No document types yet</p>
                        </div>
                    @endforelse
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
                @forelse($recentUploads as $doc)
                    <tr>
                        <td><span class="doc-code">{{ $doc->document_code }}</span></td>
                        <td>
                            <a href="{{ route('documents.show', $doc) }}" class="doc-title-link">
                                {{ Str::limit($doc->title, 40) }}
                            </a>
                        </td>
                        <td>
                            <span class="dept-badge">
                                {{ $doc->department?->name ?? 'N/A' }}
                            </span>
                        </td>
                        <td>{{ $doc->document_type }}</td>
                        <td>{{ $doc->uploadedBy?->name ?? 'Unknown' }}</td>
                        <td class="text-muted">{{ $doc->created_at->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <p>No documents uploaded yet</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

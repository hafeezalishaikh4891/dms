@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    /* Page Header */
    .dashboard-header {
        margin-bottom: 2rem;
    }

    /* Dashboard Stats Grid */
    .dashboard-stat {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        padding: 20px;
        position: relative;
        overflow: hidden;
    }
    
    .dashboard-stat.stat-blue { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .dashboard-stat.stat-green { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .dashboard-stat.stat-purple { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .dashboard-stat.stat-orange { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
    
    .dashboard-stat::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }
    
    .dashboard-stat-content {
        position: relative;
        z-index: 1;
    }
    
    .stat-icon {
        font-size: 28px;
        opacity: 0.8;
        margin-bottom: 10px;
    }
    
    .stat-number {
        font-size: 24px;
        font-weight: 700;
        line-height: 1;
        margin: 10px 0;
    }
    
    .stat-label {
        font-size: 11px;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .dashboard-card {
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: white;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }
    
    .dashboard-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    
    .card-header-custom {
        padding: 16px;
        border-bottom: 1px solid #e5e7eb;
        background: #f9fafb;
    }
    
    .card-header-custom h5 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 600;
        color: #111827;
    }
    
    .card-body-custom {
        padding: 16px;
    }
    
    .bar-chart {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    .bar-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .bar-label {
        font-size: 12px;
        color: #6b7280;
        min-width: 80px;
        font-weight: 500;
    }
    
    .bar-container {
        flex: 1;
        height: 6px;
        background: #e5e7eb;
        border-radius: 3px;
        overflow: hidden;
    }
    
    .bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #3b82f6 0%, #1d4ed8 100%);
        border-radius: 3px;
        transition: width 0.3s ease;
    }
    
    .bar-value {
        font-size: 12px;
        color: #111827;
        font-weight: 600;
        min-width: 40px;
        text-align: right;
    }
    
    .badge-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    
    .badge-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
    }
    
    .badge-blue { background: #eff6ff; color: #1d4ed8; }
    .badge-green { background: #f0fdf4; color: #166534; }
    .badge-purple { background: #faf5ff; color: #6b21a8; }
    .badge-orange { background: #fff7ed; color: #9a3412; }
    .badge-red { background: #fef2f2; color: #991b1b; }
    .badge-cyan { background: #f0f9ff; color: #075985; }
    .badge-yellow { background: #fefce8; color: #854d0e; }
    .badge-gray { background: #f1f5f9; color: #475569; }
    
    .table-custom {
        font-size: 12px;
    }
    
    .table-custom thead {
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .table-custom th {
        padding: 12px;
        color: #6b7280;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }
    
    .table-custom td {
        padding: 12px;
        border-bottom: 1px solid #e5e7eb;
        color: #111827;
    }
    
    .table-custom tbody tr:hover {
        background: #f9fafb;
    }
    
    .doc-code {
        font-family: 'Monaco', 'Menlo', monospace;
        font-size: 11px;
        background: #eff6ff;
        color: #1d4ed8;
        padding: 4px 8px;
        border-radius: 4px;
        font-weight: 600;
    }
    
    .dept-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 500;
    }
    
    .dept-badge-proc { background: #eff6ff; color: #1d4ed8; }
    .dept-badge-fin { background: #f0fdf4; color: #166534; }
    .dept-badge-hr { background: #faf5ff; color: #6b21a8; }
    .dept-badge-admin { background: #fff7ed; color: #9a3412; }
</style>

<!-- Page Header -->
<div class="mb-4">
    <h3 class="mb-1" style="color: #111827; font-weight: 600;">Dashboard</h3>
    <p class="mb-0 text-muted" style="font-size: 13px;">UITU DMS · {{ now()->format('M d, Y') }}</p>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="dashboard-stat stat-blue">
            <div class="dashboard-stat-content">
                <div class="stat-icon"><i class="bi bi-file-earmark"></i></div>
                <div class="stat-number">{{ $totalDocuments }}</div>
                <div class="stat-label">Total Documents</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="dashboard-stat stat-green">
            <div class="dashboard-stat-content">
                <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
                <div class="stat-number">{{ $thisYearDocuments }}</div>
                <div class="stat-label">This Year ({{ now()->year }})</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="dashboard-stat stat-purple">
            <div class="dashboard-stat-content">
                <div class="stat-icon"><i class="bi bi-building"></i></div>
                <div class="stat-number">{{ $documentsByDepartment->count() }}</div>
                <div class="stat-label">Departments</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="dashboard-stat stat-orange">
            <div class="dashboard-stat-content">
                <div class="stat-icon"><i class="bi bi-file-richtext"></i></div>
                <div class="stat-number">{{ $documentTypes->count() }}</div>
                <div class="stat-label">Document Types</div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <!-- Documents by Department Chart -->
    <div class="col-lg-6">
        <div class="dashboard-card">
            <div class="card-header-custom">
                <h5>Documents by Department</h5>
            </div>
            <div class="card-body-custom">
                <div class="bar-chart">
                    @php
                        $maxCount = $documentsByDepartment->max('documents_count') + 1;
                    @endphp
                    @forelse($documentsByDepartment as $dept)
                        @php
                            $percentage = ($dept->documents_count / $maxCount) * 100;
                        @endphp
                        <div class="bar-item">
                            <div class="bar-label">{{ $dept->name }}</div>
                            <div class="bar-container">
                                <div class="bar-fill" style="width: {{ $percentage }}%; @if($loop->index === 0) background: linear-gradient(90deg, #3b82f6 0%, #1d4ed8 100%); @elseif($loop->index === 1) background: linear-gradient(90deg, #22c55e 0%, #16a34a 100%); @elseif($loop->index === 2) background: linear-gradient(90deg, #a855f7 0%, #7e22ce 100%); @else background: linear-gradient(90deg, #f97316 0%, #ea580c 100%); @endif"></div>
                            </div>
                            <div class="bar-value">{{ $dept->documents_count }}</div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-3">No departments yet</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Document Types Breakdown -->
    <div class="col-lg-6">
        <div class="dashboard-card">
            <div class="card-header-custom">
                <h5>By Document Type</h5>
            </div>
            <div class="card-body-custom">
                <div class="badge-grid">
                    @forelse($documentTypes->take(8) as $type)
                        <div class="badge-item @if($loop->index % 8 === 0) badge-blue @elseif($loop->index % 8 === 1) badge-green @elseif($loop->index % 8 === 2) badge-purple @elseif($loop->index % 8 === 3) badge-orange @elseif($loop->index % 8 === 4) badge-red @elseif($loop->index % 8 === 5) badge-cyan @elseif($loop->index % 8 === 6) badge-yellow @else badge-gray @endif">
                            {{ $type->document_type }} <strong>{{ $type->count }}</strong>
                        </div>
                    @empty
                        <p class="text-muted text-center py-3 w-100">No documents yet</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Uploads Table -->
<div class="row">
    <div class="col-12">
        <div class="dashboard-card">
            <div class="card-header-custom">
                <h5>Recent Uploads</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th style="width: 12%">Code</th>
                            <th style="width: 28%">Title</th>
                            <th style="width: 15%">Department</th>
                            <th style="width: 15%">Type</th>
                            <th style="width: 18%">Uploaded By</th>
                            <th style="width: 12%">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentUploads as $doc)
                            <tr>
                                <td><span class="doc-code">{{ $doc->document_code }}</span></td>
                                <td>
                                    <a href="{{ route('documents.show', $doc) }}" class="text-decoration-none text-dark" style="font-weight: 500;">
                                        {{ Str::limit($doc->title, 35) }}
                                    </a>
                                </td>
                                <td>
                                    <span class="dept-badge @if($doc->department && str_contains($doc->department->name, 'Procurement')) dept-badge-proc @elseif($doc->department && str_contains($doc->department->name, 'Finance')) dept-badge-fin @elseif($doc->department && str_contains($doc->department->name, 'HR')) dept-badge-hr @else dept-badge-admin @endif">
                                        {{ $doc->department?->name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>{{ $doc->document_type }}</td>
                                <td>{{ $doc->uploadedBy?->name ?? 'Unknown' }}</td>
                                <td class="text-muted">{{ $doc->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No documents uploaded yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@extends('layouts.app')

@section('title', 'Admin Dashboard | System Administration | Created by Hafeez Ali')

@section('content')
<style>
    .admin-stat {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        padding: 20px;
        position: relative;
        overflow: hidden;
    }
    
    .admin-stat.stat-blue { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .admin-stat.stat-green { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .admin-stat.stat-purple { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .admin-stat.stat-orange { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
    .admin-stat.stat-red { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
    
    .admin-stat::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }
    
    .admin-stat-content {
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
    
    .admin-card {
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: white;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }
    
    .admin-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    
    .card-header-custom {
        padding: 16px;
        border-bottom: 1px solid #e5e7eb;
        background: #f9fafb;
    }
    
    .card-header-custom h5 {
        margin: 0;
        font-size: 0.95rem;
        font-weight: 700;
        color: #111827;
    }
    
    .card-body-custom {
        padding: 16px;
    }
    
    .table-custom {
        font-size: 0.875rem;
        margin-bottom: 0;
    }
    
    .table-custom thead {
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .table-custom th {
        padding: 12px;
        color: #6b7280;
        font-weight: 700;
        font-size: 0.8125rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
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
    
    .stat-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .stat-row:last-child {
        border-bottom: none;
    }
    
    .stat-row-label {
        font-size: 12px;
        color: #6b7280;
        font-weight: 500;
    }
    
    .stat-row-value {
        font-size: 13px;
        color: #111827;
        font-weight: 600;
    }
    
    .badge-role {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 500;
    }
    
    .badge-admin { background: #eff6ff; color: #1d4ed8; }
    .badge-procurement { background: #fef2f2; color: #991b1b; }
    .badge-finance { background: #f0fdf4; color: #166534; }
    .badge-hr { background: #faf5ff; color: #6b21a8; }
    
    .quick-action {
        display: inline-block;
        padding: 10px 16px;
        margin-bottom: 8px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        color: #3b82f6;
        background: #eff6ff;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .quick-action:hover {
        background: #dbeafe;
        color: #1d4ed8;
    }
</style>

<!-- Page Header -->
<div class="mb-4">
    <h3 class="page-heading" style="margin-bottom: 0.5rem;">Admin Dashboard</h3>
    <p class="page-subheading">System Administration & Management</p>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="admin-stat stat-blue">
            <div class="admin-stat-content">
                <div class="stat-icon"><i class="bi bi-people"></i></div>
                <div class="stat-number">{{ $stats['total_users'] }}</div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="admin-stat stat-green">
            <div class="admin-stat-content">
                <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                <div class="stat-number">{{ $stats['active_users'] }}</div>
                <div class="stat-label">Active Users</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="admin-stat stat-purple">
            <div class="admin-stat-content">
                <div class="stat-icon"><i class="bi bi-file-earmark"></i></div>
                <div class="stat-number">{{ $stats['total_documents'] }}</div>
                <div class="stat-label">Total Documents</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="admin-stat stat-orange">
            <div class="admin-stat-content">
                <div class="stat-icon"><i class="bi bi-building"></i></div>
                <div class="stat-number">{{ $stats['total_departments'] }}</div>
                <div class="stat-label">Departments</div>
            </div>
        </div>
    </div>
</div>

<!-- Admin Tools Row -->
<div class="row g-3 mb-4">
    <div class="col-md-6 col-lg-2_5">
        <div class="admin-card" style="border-left: 4px solid #3b82f6; height: 100%;">
            <div class="card-body-custom text-center">
                <p style="font-size: 28px; margin: 0 0 8px 0;"><i class="bi bi-people text-primary"></i></p>
                <h6 style="margin-bottom: 10px; font-weight: 600;">Manage Users</h6>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-primary w-100">Open</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-2_5">
        <div class="admin-card" style="border-left: 4px solid #22c55e; height: 100%;">
            <div class="card-body-custom text-center">
                <p style="font-size: 28px; margin: 0 0 8px 0;"><i class="bi bi-shield-check text-success"></i></p>
                <h6 style="margin-bottom: 10px; font-weight: 600;">Manage Roles</h6>
                <a href="{{ route('admin.roles.index') }}" class="btn btn-sm btn-success w-100">Open</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-2_5">
        <div class="admin-card" style="border-left: 4px solid #f59e0b; height: 100%;">
            <div class="card-body-custom text-center">
                <p style="font-size: 28px; margin: 0 0 8px 0;"><i class="bi bi-clock-history text-warning"></i></p>
                <h6 style="margin-bottom: 10px; font-weight: 600;">Audit Logs</h6>
                <a href="{{ route('admin.audit-logs') }}" class="btn btn-sm btn-warning w-100">View</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-2_5">
        <div class="admin-card" style="border-left: 4px solid #ec4899; height: 100%;">
            <div class="card-body-custom text-center">
                <p style="font-size: 28px; margin: 0 0 8px 0;"><i class="bi bi-building text-danger"></i></p>
                <h6 style="margin-bottom: 10px; font-weight: 600;">Departments</h6>
                <a href="{{ route('admin.departments.index') }}" class="btn btn-sm btn-danger w-100">Manage</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-2_5">
        <div class="admin-card" style="border-left: 4px solid #8b5cf6; height: 100%;">
            <div class="card-body-custom text-center">
                <p style="font-size: 28px; margin: 0 0 8px 0;"><i class="bi bi-tags" style="color: #8b5cf6;"></i></p>
                <h6 style="margin-bottom: 10px; font-weight: 600;">Document Types</h6>
                <a href="{{ route('admin.document-types.index') }}" class="btn btn-sm w-100" style="background-color: #8b5cf6; color: white; border-color: #8b5cf6;">Manage</a>
            </div>
        </div>
    </div>
</div>

<style>
    .col-lg-2_5 {
        flex: 0 0 calc(20% - 0.75rem);
    }
    
    @media (max-width: 1199.98px) {
        .col-lg-2_5 {
            flex: 0 0 calc(25% - 0.75rem);
        }
    }
    
    @media (max-width: 767.98px) {
        .col-lg-2_5 {
            flex: 0 0 calc(50% - 0.75rem);
        }
    }
</style>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <!-- Users by Role -->
    <div class="col-lg-6">
        <div class="admin-card">
            <div class="card-header-custom">
                <h5 class="card-section-heading">Users by Role</h5>
            </div>
            <div class="card-body-custom">
                @forelse($usersByRole as $role => $count)
                    <div class="stat-row">
                        <div class="stat-row-label">
                            <span class="badge-role badge-admin">{{ $role }}</span>
                        </div>
                        <div class="stat-row-value">{{ $count }} users</div>
                    </div>
                @empty
                    <p class="text-muted text-center py-3">No user data available</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Documents by Year -->
    <div class="col-lg-6">
        <div class="admin-card">
            <div class="card-header-custom">
                <h5 class="card-section-heading">Documents by Year</h5>
            </div>
            <div class="card-body-custom">
                @forelse($documentsByYear as $year)
                    <div class="stat-row">
                        <div class="stat-row-label">{{ $year->year }}</div>
                        <div class="stat-row-value">{{ $year->count }} documents</div>
                    </div>
                @empty
                    <p class="text-muted text-center py-3">No document data available</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- System Info Row -->
<div class="row g-3 mb-4">
    <!-- Documents by Department -->
    <div class="col-lg-6">
        <div class="admin-card">
            <div class="card-header-custom">
                <h5 class="card-section-heading">Documents by Department</h5>
            </div>
            <div class="card-body-custom">
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    @php
                        $maxCount = $documentsByDepartment->max('documents_count') + 1;
                    @endphp
                    @forelse($documentsByDepartment as $dept)
                        @php
                            $percentage = ($dept->documents_count / $maxCount) * 100;
                        @endphp
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="min-width: 100px; font-size: 12px; color: #6b7280; font-weight: 500;">{{ $dept->name }}</div>
                            <div style="flex: 1; height: 6px; background: #e5e7eb; border-radius: 3px; overflow: hidden;">
                                <div style="height: 100%; width: {{ $percentage }}%; background: linear-gradient(90deg, #3b82f6 0%, #1d4ed8 100%); border-radius: 3px;"></div>
                            </div>
                            <div style="min-width: 40px; text-align: right; font-size: 12px; color: #111827; font-weight: 600;">{{ $dept->documents_count }}</div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-3">No department data available</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- System Information -->
    <div class="col-lg-6">
        <div class="admin-card">
            <div class="card-header-custom">
                <h5 class="card-section-heading">System Information</h5>
            </div>
            <div class="card-body-custom">
                <div class="stat-row">
                    <div class="stat-row-label">Inactive Users</div>
                    <div class="stat-row-value">{{ $stats['inactive_users'] }}</div>
                </div>
                <div class="stat-row">
                    <div class="stat-row-label">Total Audit Logs</div>
                    <div class="stat-row-value">{{ $stats['total_audit_logs'] }}</div>
                </div>
                <div class="stat-row">
                    <div class="stat-row-label">Current Date & Time</div>
                    <div class="stat-row-value">{{ now()->format('M d, Y H:i') }}</div>
                </div>
                <div class="stat-row" style="border-bottom: none; padding-top: 10px;">
                    <div class="stat-row-label">System Version</div>
                    <div class="stat-row-value">UITU DMS v1.0</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="card-header-custom">
                <h5 class="card-section-heading">Recent System Activity</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th style="width: 15%">User</th>
                            <th style="width: 20%">Action</th>
                            <th style="width: 30%">Document/Resource</th>
                            <th style="width: 15%">IP Address</th>
                            <th style="width: 20%">Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentAuditLogs as $log)
                            <tr>
                                <td>{{ $log->user?->name ?? 'Unknown' }}</td>
                                <td>
                                    <span class="badge-role badge-admin" style="text-transform: capitalize;">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td>
                                    @if($log->document)
                                        <a href="{{ route('documents.show', $log->document) }}" class="text-decoration-none" style="font-size: 11px; background: #eff6ff; color: #1d4ed8; padding: 2px 6px; border-radius: 3px; font-weight: 600;">
                                            {{ $log->document->document_code }}
                                        </a>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td style="font-family: monospace; font-size: 11px; color: #6b7280;">{{ $log->ip_address ?? 'N/A' }}</td>
                                <td class="text-muted">{{ $log->created_at->format('M d, H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No recent activity</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

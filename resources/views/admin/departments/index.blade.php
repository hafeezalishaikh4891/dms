@extends('layouts.app')

@section('title', 'Department Management')

@section('content')
<style>
    /* Department Management Styles */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--border);
    }

    .page-header h1 {
        font-size: 1.25rem;
        margin-bottom: 0;
    }

    .page-header h1 i {
        color: var(--accent);
    }

    /* Stats Badge */
    .stats-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.5rem;
        border-radius: var(--radius-sm);
        font-size: 0.6875rem;
        font-weight: 600;
    }

    .stats-badge.users {
        background: var(--accent-glow);
        color: var(--navy);
    }

    .stats-badge.documents {
        background: #e0f2fe;
        color: #0284c7;
    }

    /* Department Name */
    .dept-name {
        font-size: 0.875rem;
        color: var(--navy);
        font-weight: 600;
    }

    .dept-description {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    /* Empty State */
    .empty-state-sm {
        text-align: center;
        padding: 2rem;
        color: var(--text-muted);
    }

    .empty-state-sm i {
        font-size: 2rem;
        color: var(--border);
        margin-bottom: 0.5rem;
    }

    /* Modal Styling */
    .modal-header {
        background: var(--navy);
        color: white;
        border-bottom: 2px solid var(--accent);
    }

    .modal-header .btn-close {
        filter: invert(1);
    }

    .modal-title {
        font-family: var(--font-display);
        font-size: 1rem;
    }

    .modal-footer {
        background: var(--surface-alt);
        border-top: 1px solid var(--border);
    }

    /* Form Labels */
    .form-label {
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--navy);
    }

    .form-text {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    /* Card Footer */
    .card-footer {
        background: var(--surface-alt);
        border-top: 1px solid var(--border);
        padding: 0.75rem 1rem;
    }

    /* Pagination */
    .pagination {
        margin-bottom: 0;
    }

    .page-link {
        color: var(--navy);
        border-color: var(--border);
        font-size: 0.8125rem;
    }

    .page-link:hover {
        background: var(--accent-glow);
        border-color: var(--accent);
        color: var(--navy);
    }

    .page-item.active .page-link {
        background: var(--navy);
        border-color: var(--navy);
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="bi bi-building"></i> Department Management</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createDepartmentModal">
        <i class="bi bi-plus-circle"></i> Add Department
    </button>
</div>

<!-- Alerts -->
@if($errors->any())
    <div class="alert alert-danger" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

<!-- Departments Table -->
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Department Name</th>
                    <th style="width: 12%">Users</th>
                    <th style="width: 12%">Documents</th>
                    <th style="width: 15%">Created</th>
                    <th style="width: 15%">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departments as $dept)
                    <tr>
                        <td>
                            <div class="dept-name">{{ $dept->name }}</div>
                            @if($dept->description)
                                <div class="dept-description">{{ Str::limit($dept->description, 50) }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="stats-badge users">
                                <i class="bi bi-people"></i> {{ $dept->users_count }}
                            </span>
                        </td>
                        <td>
                            <span class="stats-badge documents">
                                <i class="bi bi-file-earmark"></i> {{ $dept->documents_count }}
                            </span>
                        </td>
                        <td class="text-muted" style="font-size: 0.8125rem;">{{ $dept->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editDepartmentModal{{ $dept->id }}" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                @if($dept->users_count === 0 && $dept->documents_count === 0)
                                    <form method="POST" action="{{ route('admin.departments.destroy', $dept) }}" style="display:inline;" onsubmit="return confirm('Are you sure? This action cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-outline-secondary" disabled title="Cannot delete - has users or documents">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Department Modal -->
                    <div class="modal fade" id="editDepartmentModal{{ $dept->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"><i class="bi bi-pencil"></i> Edit Department</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST" action="{{ route('admin.departments.update', $dept) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="name{{ $dept->id }}" class="form-label">Department Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name{{ $dept->id }}" name="name" value="{{ old('name', $dept->name) }}" required>
                                            @error('name')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="description{{ $dept->id }}" class="form-label">Description</label>
                                            <textarea class="form-control @error('description') is-invalid @enderror" id="description{{ $dept->id }}" name="description" rows="3" placeholder="Optional description">{{ old('description', $dept->description) }}</textarea>
                                            @error('description')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Update Department</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state-sm">
                                <i class="bi bi-building"></i>
                                <p>No departments found</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($departments->hasPages())
        <div class="card-footer">
            {{ $departments->links() }}
        </div>
    @endif
</div>

<!-- Create Department Modal -->
<div class="modal fade" id="createDepartmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Create New Department</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.departments.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Department Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="e.g., Marketing, Sales" required>
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="Optional description of the department"></textarea>
                        @error('description')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Department</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

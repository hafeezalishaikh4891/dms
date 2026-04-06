@extends('layouts.app')

@section('title', "Edit Role: {$role->name} — UITU DMS")

@section('styles')
<style>
    /* ===== ROLE EDIT PAGE ===== */
    
    .role-edit-header {
        margin-bottom: 2rem;
    }

    .role-edit-header h2 {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.75rem;
    }

    .role-edit-header i {
        color: var(--accent);
        font-size: 1.5rem;
    }

    .role-edit-header-subtitle {
        font-size: 0.9rem;
        color: var(--text-secondary);
        margin-top: 0.25rem;
    }

    .role-edit-container {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 1.5rem;
    }

    /* Main Permission Card */
    .role-permissions-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .role-permissions-header {
        background: var(--surface-alt);
        border-bottom: 1px solid var(--border);
        padding: 1.25rem;
    }

    .role-permissions-header h3 {
        margin: 0;
        font-size: 1rem;
        color: var(--navy);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .role-permissions-header i {
        color: var(--accent);
    }

    .role-permissions-body {
        padding: 1.5rem;
    }

    .permission-intro {
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin-bottom: 1.5rem;
        padding: 0.75rem 1rem;
        background: var(--surface-alt);
        border-left: 3px solid var(--accent);
        border-radius: var(--radius-sm);
    }

    .permission-group {
        margin-bottom: 2rem;
        padding: 1.25rem;
        background: var(--surface-alt);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
    }

    .permission-group:last-child {
        margin-bottom: 0;
    }

    .permission-group-header {
        font-size: 0.8125rem;
        font-weight: 700;
        color: var(--navy);
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid var(--border);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .permission-group-header i {
        color: var(--accent);
        font-size: 1rem;
    }

    .permission-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .permission-item {
        display: flex;
        align-items: center;
    }

    .permission-item input[type="checkbox"] {
        width: 18px;
        height: 18px;
        margin-right: 0.75rem;
        cursor: pointer;
        accent-color: var(--navy);
    }

    .permission-item label {
        margin: 0;
        cursor: pointer;
        font-size: 0.875rem;
        color: var(--text-primary);
        font-weight: 500;
    }

    .permission-item input[type="checkbox"]:checked + label {
        color: var(--navy);
        font-weight: 600;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid var(--border);
    }

    .btn-primary-role {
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

    .btn-primary-role:hover {
        background: var(--navy-light);
        color: white;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(15, 28, 46, 0.2);
    }

    .btn-secondary-role {
        background: var(--surface-alt);
        color: var(--text-primary);
        border: 1px solid var(--border);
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

    .btn-secondary-role:hover {
        background: var(--navy);
        color: white;
        border-color: var(--navy);
        text-decoration: none;
    }

    /* Sidebar Card */
    .role-info-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        position: sticky;
        top: 80px;
    }

    .role-info-header {
        background: var(--surface-alt);
        border-bottom: 1px solid var(--border);
        padding: 1rem;
    }

    .role-info-header h3 {
        margin: 0;
        font-size: 0.9375rem;
        color: var(--navy);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .role-info-header i {
        color: var(--accent);
    }

    .role-info-body {
        padding: 1rem;
    }

    .role-info-item {
        margin-bottom: 1.25rem;
    }

    .role-info-item:last-child {
        margin-bottom: 0;
    }

    .role-info-label {
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--navy);
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 0.4rem;
        display: block;
    }

    .role-info-value {
        font-size: 0.875rem;
        color: var(--text-primary);
        line-height: 1.5;
    }

    .role-info-badge {
        display: inline-block;
        background: var(--surface-alt);
        color: var(--navy);
        padding: 0.5rem 0.75rem;
        border-radius: var(--radius-sm);
        font-size: 0.8125rem;
        font-weight: 600;
        border: 1px solid var(--border);
    }

    .role-permissions-list {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid var(--border);
    }

    .role-permissions-list-header {
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--navy);
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 0.75rem;
        display: block;
    }

    .permission-badge {
        display: inline-block;
        background: #e3f2fd;
        color: #1976d2;
        padding: 0.3rem 0.6rem;
        border-radius: 0.25rem;
        font-size: 0.7rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        margin-right: 0.5rem;
    }

    .empty-permissions {
        font-size: 0.8rem;
        color: var(--text-muted);
        font-style: italic;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .role-edit-container {
            grid-template-columns: 1fr;
        }

        .role-info-card {
            position: static;
        }
    }

    @media (max-width: 768px) {
        .role-edit-header h2 {
            font-size: 1.25rem;
        }

        .permission-grid {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column;
        }

        .btn-primary-role,
        .btn-secondary-role {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')

{{-- Page Header --}}
<div class="role-edit-header">
    <h2><i class="bi bi-shield-lock"></i> Edit Role: {{ $role->name }}</h2>
    <p class="role-edit-header-subtitle">Manage permissions for this role</p>
</div>

<div class="role-edit-container">
    {{-- Main Permissions Section --}}
    <div class="role-permissions-card">
        <div class="role-permissions-header">
            <h3><i class="bi bi-key"></i> Assign Permissions</h3>
        </div>

        <div class="role-permissions-body">
            <div class="permission-intro">
                <i class="bi bi-info-circle"></i> Check the permissions you want to assign to the <strong>{{ $role->name }}</strong> role
            </div>

            <form action="{{ route('admin.roles.update', $role) }}" method="POST" id="roleForm">
                @csrf
                @method('PUT')

                @php
                    $groupedPermissions = $permissions->groupBy('group');
                @endphp

                @forelse($groupedPermissions as $group => $groupPermissions)
                    <div class="permission-group">
                        <div class="permission-group-header">
                            <i class="bi bi-folder"></i> {{ $group ?? 'Other' }}
                        </div>
                        <div class="permission-grid">
                            @foreach($groupPermissions as $permission)
                                <div class="permission-item">
                                    <input 
                                        type="checkbox" 
                                        id="permission_{{ $permission->id }}" 
                                        name="permissions[]" 
                                        value="{{ $permission->id }}"
                                        @checked($role->hasPermissionTo($permission->name))
                                    >
                                    <label for="permission_{{ $permission->id }}">
                                        {{ str_replace('_', ' ', ucfirst($permission->name)) }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div style="text-align: center; padding: 2rem; color: var(--text-muted);">
                        <i class="bi bi-inbox" style="font-size: 2.5rem; margin-bottom: 1rem; display: block; color: var(--border);"></i>
                        <p>No permissions available</p>
                    </div>
                @endforelse

                <div class="form-actions">
                    <button type="submit" class="btn-primary-role">
                        <i class="bi bi-check-circle"></i> Update Permissions
                    </button>
                    <a href="{{ route('admin.roles.index') }}" class="btn-secondary-role">
                        <i class="bi bi-arrow-left"></i> Back to Roles
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Sidebar Information --}}
    <div class="role-info-card">
        <div class="role-info-header">
            <h3><i class="bi bi-info-circle"></i> Role Info</h3>
        </div>

        <div class="role-info-body">
            <div class="role-info-item">
                <span class="role-info-label">Role Name</span>
                <div class="role-info-value">
                    <span class="role-info-badge">{{ $role->name }}</span>
                </div>
            </div>

            <div class="role-info-item">
                <span class="role-info-label">Total Permissions</span>
                <div class="role-info-value">
                    <span class="role-info-badge">
                        {{ $role->permissions->count() }}
                    </span>
                </div>
            </div>

            <div class="role-info-item">
                <span class="role-info-label">Users Assigned</span>
                <div class="role-info-value">
                    <span class="role-info-badge">
                        {{ $role->users->count() }}
                    </span>
                </div>
            </div>

            <div class="role-info-item">
                <span class="role-info-label">Created Date</span>
                <div class="role-info-value">
                    {{ $role->created_at?->format('M d, Y') ?? 'N/A' }}
                </div>
            </div>

            @if($role->permissions->count() > 0)
                <div class="role-permissions-list">
                    <span class="role-permissions-list-header">Current Permissions:</span>
                    <div>
                        @foreach($role->permissions->take(8) as $perm)
                            <span class="permission-badge">
                                {{ str_replace('_', ' ', ucfirst($perm->name)) }}
                            </span>
                        @endforeach
                        @if($role->permissions->count() > 8)
                            <span class="permission-badge" style="background: var(--accent-glow); color: var(--text-secondary); border-color: var(--accent);">
                                +{{ $role->permissions->count() - 8 }} more
                            </span>
                        @endif
                    </div>
                </div>
            @else
                <div class="role-permissions-list">
                    <p class="empty-permissions">No permissions assigned yet</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

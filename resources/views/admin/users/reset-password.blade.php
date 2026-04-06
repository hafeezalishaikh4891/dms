@extends('layouts.app')

@section('title', "Reset Password: {$user->name} — UITU DMS")

@section('styles')
<style>
    /* ===== RESET PASSWORD PAGE ===== */
    
    .reset-header {
        margin-bottom: 2rem;
    }

    .reset-header h2 {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.75rem;
    }

    .reset-header i {
        color: var(--accent);
        font-size: 1.5rem;
    }

    .reset-header-subtitle {
        font-size: 0.9rem;
        color: var(--text-secondary);
        margin-top: 0.25rem;
    }

    .reset-container {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 1.5rem;
    }

    .form-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .form-card-header {
        background: var(--surface-alt);
        border-bottom: 1px solid var(--border);
        padding: 1.25rem;
    }

    .form-card-header h3 {
        margin: 0;
        font-size: 1rem;
        color: var(--navy);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-card-header i {
        color: var(--accent);
    }

    .form-card-body {
        padding: 1.5rem;
    }

    .form-label {
        font-size: 0.8125rem;
        font-weight: 700;
        color: var(--navy);
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 0.5rem;
        display: block;
    }

    .form-control {
        font-size: 0.875rem;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0.625rem 0.875rem;
        color: var(--text-primary);
        background-color: white;
        transition: border-color 0.15s, box-shadow 0.15s;
    }

    .form-control:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px var(--accent-glow);
        outline: none;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-group.form-group-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .form-group.form-group-row > div {
        margin-bottom: 0;
    }

    .form-text {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 0.3rem;
        display: block;
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 0.75rem;
        margin-top: 0.3rem;
        display: block;
    }

    .warning-alert {
        background: #fef3c7;
        border: 1px solid #fde68a;
        color: #92400e;
        padding: 1rem;
        border-radius: var(--radius-sm);
        margin-bottom: 1.25rem;
        display: flex;
        gap: 0.75rem;
    }

    .warning-alert i {
        color: #dc2626;
        font-size: 1.25rem;
        flex-shrink: 0;
        margin-top: 0.1rem;
    }

    .warning-alert-content {
        font-size: 0.875rem;
    }

    .warning-alert-title {
        font-weight: 700;
        color: #92400e;
        margin-bottom: 0.3rem;
    }

    .warning-alert-text {
        color: #92400e;
        margin: 0;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border);
    }

    .btn-primary-form {
        background: #dc2626;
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

    .btn-primary-form:hover {
        background: #b91c1c;
        color: white;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.2);
    }

    .btn-secondary-form {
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

    .btn-secondary-form:hover {
        background: var(--navy);
        color: white;
        border-color: var(--navy);
        text-decoration: none;
    }

    /* Sidebar Card */
    .info-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        position: sticky;
        top: 80px;
    }

    .info-card-header {
        background: var(--surface-alt);
        border-bottom: 1px solid var(--border);
        padding: 1rem;
    }

    .info-card-header h3 {
        margin: 0;
        font-size: 0.9375rem;
        color: var(--navy);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .info-card-header i {
        color: var(--accent);
    }

    .info-card-body {
        padding: 1rem;
    }

    .info-item {
        margin-bottom: 1.25rem;
    }

    .info-item:last-child {
        margin-bottom: 0;
    }

    .info-label {
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--navy);
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 0.4rem;
        display: block;
    }

    .info-value {
        font-size: 0.875rem;
        color: var(--text-primary);
    }

    .info-secondary {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 0.2rem;
    }

    .badge-role {
        display: inline-block;
        background: #e3f2fd;
        color: #1976d2;
        padding: 0.3rem 0.6rem;
        border-radius: 0.25rem;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 0.3rem;
        margin-right: 0.3rem;
    }

    .badge-success {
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

    .badge-danger {
        display: inline-block;
        background: #fdf2f0;
        color: #c0392b;
        padding: 0.4rem 0.75rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        border: 1px solid #ffcccc;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .reset-container {
            grid-template-columns: 1fr;
        }

        .info-card {
            position: static;
        }
    }

    @media (max-width: 768px) {
        .reset-header h2 {
            font-size: 1.25rem;
        }

        .form-group.form-group-row {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column;
        }

        .btn-primary-form,
        .btn-secondary-form {
            width: 100%;
            justify-content: center;
        }

        .warning-alert {
            flex-direction: row;
        }

        .warning-alert i {
            margin-top: 0;
        }
    }
</style>
@endsection

@section('content')

{{-- Page Header --}}
<div class="reset-header">
    <h2><i class="bi bi-key"></i> Reset Password</h2>
    <p class="reset-header-subtitle">Set a new password for {{ $user->name }}</p>
</div>

<div class="reset-container">
    {{-- Main Form --}}
    <div class="form-card">
        <div class="form-card-header">
            <h3><i class="bi bi-shield-check"></i> New Password</h3>
        </div>

        <div class="form-card-body">
            <form action="{{ route('admin.users.reset-password', $user) }}" method="POST">
                @csrf

                {{-- Warning Alert --}}
                <div class="warning-alert">
                    <i class="bi bi-exclamation-triangle"></i>
                    <div class="warning-alert-content">
                        <div class="warning-alert-title">
                            <i class="bi bi-exclamation-circle" style="margin-right: 0.4rem;"></i>Set New Password
                        </div>
                        <p class="warning-alert-text">
                            Enter a new password for {{ $user->email }}. The user will need to use this new password to log in.
                        </p>
                    </div>
                </div>

                {{-- New Password --}}
                <div class="form-group form-group-row">
                    <div>
                        <label for="password" class="form-label">New Password *</label>
                        <input 
                            type="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            id="password" 
                            name="password"
                            placeholder="••••••••"
                            required
                        >
                        <span class="form-text">Minimum 8 characters</span>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="form-label">Confirm Password *</label>
                        <input 
                            type="password" 
                            class="form-control @error('password_confirmation') is-invalid @enderror" 
                            id="password_confirmation" 
                            name="password_confirmation"
                            placeholder="••••••••"
                            required
                        >
                        @error('password_confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Actions --}}
                <div class="form-actions">
                    <button type="submit" class="btn-primary-form">
                        <i class="bi bi-key"></i> Reset Password
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn-secondary-form">
                        <i class="bi bi-arrow-left"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Sidebar Information --}}
    <div class="info-card">
        <div class="info-card-header">
            <h3><i class="bi bi-person-circle"></i> User Details</h3>
        </div>

        <div class="info-card-body">
            <div class="info-item">
                <span class="info-label">Name</span>
                <div class="info-value">{{ $user->name }}</div>
            </div>

            <div class="info-item">
                <span class="info-label">Email</span>
                <div class="info-value">{{ $user->email }}</div>
            </div>

            <div class="info-item">
                <span class="info-label">Department</span>
                <div class="info-value">{{ $user->department?->name ?? 'N/A' }}</div>
            </div>

            <div class="info-item">
                <span class="info-label">Roles</span>
                <div class="info-value">
                    @forelse($user->roles as $role)
                        <span class="badge-role">{{ $role->name }}</span>
                    @empty
                        <span style="color: var(--text-muted); font-size: 0.8rem;">No roles assigned</span>
                    @endforelse
                </div>
            </div>

            <div class="info-item">
                <span class="info-label">Status</span>
                <div class="info-value">
                    @if($user->is_active)
                        <span class="badge-success">Active</span>
                    @else
                        <span class="badge-danger">Inactive</span>
                    @endif
                </div>
            </div>

            <div class="info-item">
                <span class="info-label">Last Updated</span>
                <div class="info-value">
                    {{ $user->updated_at->format('M d, Y') }}
                    <div class="info-secondary">
                        {{ $user->updated_at->format('H:i:s') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

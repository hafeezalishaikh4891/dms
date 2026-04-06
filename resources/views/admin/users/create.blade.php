@extends('layouts.app')

@section('title', 'Create User — UITU DMS')

@section('styles')
<style>
    /* ===== USER CREATE PAGE ===== */
    
    .create-header {
        margin-bottom: 2rem;
    }

    .create-header h2 {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.75rem;
    }

    .create-header i {
        color: var(--accent);
        font-size: 1.5rem;
    }

    .create-header-subtitle {
        font-size: 0.9rem;
        color: var(--text-secondary);
        margin-top: 0.25rem;
    }

    .form-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        max-width: 600px;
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

    .form-control.is-invalid {
        border-color: #dc3545;
        background-color: #fff5f5;
    }

    .form-select {
        font-size: 0.875rem;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0.625rem 0.875rem;
        color: var(--text-primary);
        background-color: white;
        transition: border-color 0.15s, box-shadow 0.15s;
    }

    .form-select:focus {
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

    .roles-section {
        margin: 1.5rem 0;
        padding: 1rem;
        background: var(--surface-alt);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
    }

    .roles-section-title {
        font-size: 0.8125rem;
        font-weight: 700;
        color: var(--navy);
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .roles-section-title i {
        color: var(--accent);
    }

    .role-checkbox {
        display: flex;
        align-items: center;
        margin-bottom: 0.75rem;
    }

    .role-checkbox input[type="checkbox"] {
        width: 18px;
        height: 18px;
        margin-right: 0.75rem;
        cursor: pointer;
        accent-color: var(--navy);
    }

    .role-checkbox label {
        margin: 0;
        cursor: pointer;
        font-size: 0.875rem;
        color: var(--text-primary);
        font-weight: 500;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border);
    }

    .btn-primary-form {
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

    .btn-primary-form:hover {
        background: var(--navy-light);
        color: white;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(15, 28, 46, 0.2);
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

    @media (max-width: 768px) {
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
    }
</style>
@endsection

@section('content')

{{-- Page Header --}}
<div class="create-header">
    <h2><i class="bi bi-person-plus"></i> Create User</h2>
    <p class="create-header-subtitle">Add a new user to the system</p>
</div>

<div class="form-card">
    <div class="form-card-header">
        <h3><i class="bi bi-file-earmark-check"></i> User Information</h3>
    </div>

    <div class="form-card-body">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            {{-- Name --}}
            <div class="form-group">
                <label for="name" class="form-label">Name *</label>
                <input 
                    type="text" 
                    class="form-control @error('name') is-invalid @enderror" 
                    id="name" 
                    name="name" 
                    value="{{ old('name') }}" 
                    placeholder="Full name"
                    required
                >
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label for="email" class="form-label">Email *</label>
                <input 
                    type="email" 
                    class="form-control @error('email') is-invalid @enderror" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    placeholder="email@university.edu"
                    required
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Department --}}
            <div class="form-group">
                <label for="department_id" class="form-label">Department *</label>
                <select 
                    class="form-select @error('department_id') is-invalid @enderror" 
                    id="department_id" 
                    name="department_id" 
                    required
                >
                    <option value="">Select a department...</option>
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

            {{-- Password Fields --}}
            <div class="form-group form-group-row">
                <div>
                    <label for="password" class="form-label">Password *</label>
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
                        class="form-control" 
                        id="password_confirmation" 
                        name="password_confirmation"
                        placeholder="••••••••"
                        required
                    >
                </div>
            </div>

            {{-- Roles --}}
            <div class="roles-section">
                <div class="roles-section-title">
                    <i class="bi bi-shield-lock"></i> Assign Roles *
                </div>
                @foreach($roles as $role)
                    <div class="role-checkbox">
                        <input 
                            type="checkbox" 
                            id="role_{{ $role->id }}" 
                            name="roles[]" 
                            value="{{ $role->name }}"
                            @checked(in_array($role->name, old('roles', [])))
                        >
                        <label for="role_{{ $role->id }}">
                            {{ $role->name }}
                        </label>
                    </div>
                @endforeach
                @error('roles')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="form-actions">
                <button type="submit" class="btn-primary-form">
                    <i class="bi bi-check-circle"></i> Create User
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary-form">
                    <i class="bi bi-arrow-left"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

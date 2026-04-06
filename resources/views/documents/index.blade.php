@extends('layouts.app')

@section('title', 'Documents')

@section('content')
<style>
    /* ===== CONSISTENT TABLE FONT SIZING ===== */
    .table-documents {
        font-size: 0.8rem;
        line-height: 1.3;
    }

    .table-documents td {
        font-size: inherit;
        vertical-align: middle;
        padding: 0.4rem 0.5rem;
    }

    .table-documents th {
        font-size: 0.75rem;
        font-weight: 700;
        vertical-align: middle;
        padding: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Ensure all text in cells has consistent size */
    .table-documents td strong {
        font-size: inherit;
        font-weight: 600;
    }

    .table-documents td small {
        font-size: inherit;
        color: #6b7280;
    }

    .table-documents .badge {
        font-size: 0.7rem;
        padding: 0.25rem 0.5rem;
        font-weight: 500;
    }

    .table-documents a.badge {
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .table-documents a.badge:hover {
        text-decoration: none;
        opacity: 0.9;
    }

    .table-documents tbody tr {
        border-bottom: 1px solid #e5e7eb;
    }

    .table-documents tbody tr:hover {
        background-color: #f9fafb;
    }

    .table-documents .text-muted {
        color: #6b7280;
    }

    .btn-group-sm .btn {
        font-size: 0.75rem;
        padding: 0.3rem 0.5rem;
    }

    /* Prevent text wrapping in specific columns */
    .table-documents tbody td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 200px;
    }

    /* Allow title column to wrap */
    .table-documents tbody td:nth-child(2) {
        white-space: normal;
        overflow: visible;
        text-overflow: unset;
        max-width: none;
    }

    /* Allow actions column to wrap */
    .table-documents tbody td:last-child {
        white-space: normal;
        overflow: visible;
        text-overflow: unset;
        max-width: none;
    }
</style>

<!-- Search and Filter Card -->
<div class="row mb-2">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body" style="padding: 0.875rem;">
                <form method="GET" action="{{ route('documents.index') }}">
                    <div class="row g-2">
                        <div class="col-md-3">
                            <input type="text" name="search" class="form-control form-control-sm" id="search" placeholder="Search by code..." value="{{ request('search') }}" style="font-size: 0.8rem;">
                        </div>
                        <div class="col-md-2_5">
                            <select name="document_type" class="form-select form-select-sm" id="document_type" style="font-size: 0.8rem;">
                                <option value="">All Types</option>
                                @foreach($documentTypes as $type)
                                    <option value="{{ $type['code'] }}" @selected(request('document_type') == $type['code'])>
                                        {{ $type['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2_5">
                            <select name="department" class="form-select form-select-sm" id="department" style="font-size: 0.8rem;">
                                <option value="">All Departments</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" @selected(request('department') == $dept->id)>
                                        {{ $dept->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="year" class="form-select form-select-sm" id="year" style="font-size: 0.8rem;">
                                <option value="">All Years</option>
                                @foreach($years as $year)
                                    <option value="{{ $year }}" @selected(request('year') == $year)>
                                        {{ $year }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary btn-sm flex-fill" style="font-size: 0.8rem;">
                                <i class="bi bi-search"></i> Search
                            </button>
                            <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary btn-sm" style="font-size: 0.8rem;">
                                <i class="bi bi-arrow-clockwise"></i>
                            </a>
                        </div>
                    </div>
                </form>

                <style>
                    .col-md-2_5 {
                        flex: 0 0 calc(20.833% - 0.75rem);
                    }
                </style>
            </div>
        </div>
    </div>
</div>

<!-- Documents Table Card -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                @if($documents->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 table-documents">
                            <thead class="table-light">
                                <tr>
                                    <th width="12%"><i class="bi bi-hash"></i> Code</th>
                                    <th width="20%"><i class="bi bi-file-earmark-text"></i> Title</th>
                                    <th width="13%"><i class="bi bi-building"></i> Department</th>
                                    <th width="13%"><i class="bi bi-person"></i> Uploaded By</th>
                                    <th width="12%"><i class="bi bi-calendar3"></i> Doc. Date</th>
                                    <th width="12%"><i class="bi bi-clock-history"></i> Upload Date</th>
                                    <th width="18%" class="text-center"><i class="bi bi-gear"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($documents as $doc)
                                    <tr style="transition: background 0.2s;">
                                        <td>
                                            <a href="{{ route('documents.show', $doc) }}" class="badge bg-dark text-white" style="text-decoration: none;">
                                                <i class="bi bi-link-45deg"></i> {{ $doc->document_code }}
                                            </a>
                                        </td>
                                        <td>
                                            {{ $doc->title }}
                                            @if(!$doc->is_visible)
                                                <span class="badge bg-warning text-dark ms-2">
                                                    <i class="bi bi-lock"></i> Private
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                <i class="bi bi-building"></i> {{ $doc->department->name }}
                                            </span>
                                        </td>
                                        <td>
                                            <i class="bi bi-person-circle"></i> {{ $doc->uploadedBy->name }}
                                        </td>
                                        <td>
                                            <i class="bi bi-calendar-event"></i> {{ $doc->document_date?->format('M d, Y') ?? 'N/A' }}
                                        </td>
                                        <td>
                                            <small class="text-muted"><i class="bi bi-clock"></i> {{ $doc->created_at->format('M d, Y') }}</small>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('documents.show', $doc) }}" class="btn btn-outline-info" title="View" data-bs-toggle="tooltip">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                @can('download', $doc)
                                                    <a href="{{ route('documents.download', $doc) }}" class="btn btn-outline-success" title="Download" data-bs-toggle="tooltip">
                                                        <i class="bi bi-download"></i>
                                                    </a>
                                                @endcan
                                                @can('update', $doc)
                                                    <a href="{{ route('documents.edit', $doc) }}" class="btn btn-outline-warning" title="Edit" data-bs-toggle="tooltip">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                @endcan
                                                @can('delete', $doc)
                                                    <form method="POST" action="{{ route('documents.destroy', $doc) }}" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this document?')" data-bs-toggle="tooltip">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                            <p class="text-muted mt-3 mb-0">No documents found</p>
                                            <small class="text-muted">Try adjusting your search or filters</small>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($documents->hasPages())
                        <div class="d-flex justify-content-center p-2 border-top" style="font-size: 0.8rem;">
                            {{ $documents->links() }}
                        </div>
                    @endif
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                        <p class="text-muted mt-3 mb-2">No documents uploaded yet</p>
                        @if(Auth::user()->can('documents.upload'))
                            <a href="{{ route('documents.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-cloud-upload"></i> Upload Your First Document
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Tooltip Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endsection

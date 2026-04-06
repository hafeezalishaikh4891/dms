@extends('layouts.app')

@section('title', 'Edit Document - ' . $document->document_code)

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h2 class="page-heading">
                    <i class="bi bi-pencil-square text-primary"></i> Edit Document
                </h2>
                <p class="page-subheading">Modify document details and manage files</p>
            </div>
            <div>
                <a href="{{ route('documents.show', $document) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Document
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-10 offset-lg-1">
        <!-- Document Information Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-light border-bottom">
                <h5 class="card-section-heading"><i class="bi bi-info-circle text-primary"></i> Document Information</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-hash text-info me-3 mt-1" style="font-size: 1.2rem;"></i>
                            <div>
                                <h6 class="text-muted text-uppercase mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Document Code</h6>
                                <p class="mb-0 fs-5"><strong class="text-dark">{{ $document->document_code }}</strong></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-building text-info me-3 mt-1" style="font-size: 1.2rem;"></i>
                            <div>
                                <h6 class="text-muted text-uppercase mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Department</h6>
                                <p class="mb-0 fs-5"><strong>{{ $document->department->name }}</strong></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-4 mt-2">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-person-fill text-warning me-3 mt-1" style="font-size: 1.2rem;"></i>
                            <div>
                                <h6 class="text-muted text-uppercase mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Uploaded By</h6>
                                <p class="mb-0 fs-5"><strong>{{ $document->uploadedBy->name }}</strong></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-clock-history text-danger me-3 mt-1" style="font-size: 1.2rem;"></i>
                            <div>
                                <h6 class="text-muted text-uppercase mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Uploaded On</h6>
                                <p class="mb-0 fs-5"><strong>{{ $document->created_at->format('M d, Y H:i') }}</strong></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-light border-bottom">
                <h5 class="card-section-heading"><i class="bi bi-pencil text-success"></i> Edit Details</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('documents.update', $document) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="document_code" class="form-label">
                                <i class="bi bi-hash"></i> Document Code <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('document_code') is-invalid @enderror" id="document_code" name="document_code" value="{{ old('document_code', $document->document_code) }}" required placeholder="e.g., PROC-2026-001">
                            <small class="text-muted d-block mt-1">Unique code with uppercase letters, numbers, and hyphens</small>
                            @error('document_code')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="document_date" class="form-label">
                                <i class="bi bi-calendar3"></i> Document Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control @error('document_date') is-invalid @enderror" id="document_date" name="document_date" value="{{ old('document_date', $document->document_date->format('Y-m-d')) }}" required>
                            @error('document_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="document_type" class="form-label">
                            <i class="bi bi-tag"></i> Document Type <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('document_type') is-invalid @enderror" id="document_type" name="document_type" required>
                            <option value="">Select Document Type</option>
                            @foreach($documentTypes as $key => $value)
                                <option value="{{ $key }}" @selected(old('document_type', $document->document_type) == $key)>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                        @error('document_type')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">
                            <i class="bi bi-file-earmark-text"></i> Document Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $document->title) }}" required placeholder="Enter document title">
                        @error('title')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">
                            <i class="bi bi-chat-left-quote"></i> Description (Optional)
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Add a description for this document">{{ old('description', $document->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="is_visible" name="is_visible" value="1" @checked(old('is_visible', $document->is_visible))>
                            <label class="form-check-label" for="is_visible">
                                <i class="bi bi-{{ old('is_visible', $document->is_visible) ? 'eye' : 'lock' }}"></i>
                                Make visible to all departments
                            </label>
                            <small class="d-block text-muted mt-1">If unchecked, only Procurement department can access this document</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between gap-2">
                        <a href="{{ route('documents.show', $document) }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Attached Files Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-light border-bottom">
                <h5 class="card-section-heading">
                    <i class="bi bi-file-earmark-arrow-down text-primary"></i> Attached Files
                    <span class="badge bg-primary ms-2">{{ $document->files->count() }}</span>
                </h5>
            </div>
            <div class="card-body p-0">
                @if($document->files->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>File Name</th>
                                    <th>File Type</th>
                                    <th>Size</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($document->files as $file)
                                    <tr>
                                        <td>
                                            <strong>{{ $file->file_name }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                <i class="bi bi-tag"></i> {{ $file->getFileTypeLabel() }}
                                            </span>
                                        </td>
                                        <td><span class="badge bg-info">{{ $file->getReadableFileSize() }}</span></td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('documents.files.preview', [$document, $file]) }}" class="btn btn-outline-info" title="Preview" target="_blank">
                                                    <i class="bi bi-eye"></i> Preview
                                                </a>
                                                <a href="{{ route('documents.files.download', [$document, $file]) }}" class="btn btn-outline-success" title="Download">
                                                    <i class="bi bi-download"></i> Download
                                                </a>
                                                <form method="POST" action="{{ route('documents.files.delete', [$document, $file]) }}" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Delete this file?')" title="Delete">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-inbox" style="font-size: 2rem; color: #ccc;"></i>
                        <p class="mt-2">No files attached to this document</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Add More Files Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 text-dark"><i class="bi bi-cloud-upload text-success"></i> Add More Files</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('documents.files.add', $document) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label for="newFile" class="form-label"><i class="bi bi-file-earmark-arrow-up"></i> Select File</label>
                            <input type="file" class="form-control @error('file') is-invalid @enderror" id="newFile" name="file" accept=".pdf,.jpg,.jpeg,.png" required>
                            <small class="text-muted">Accepted: PDF, JPG, PNG (Max 50MB)</small>
                            @error('file')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-5">
                            <label for="newFileType" class="form-label"><i class="bi bi-tag"></i> File Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('file_type') is-invalid @enderror" id="newFileType" name="file_type" required>
                                <option value="">Select Type</option>
                                <option value="invoice">Invoice</option>
                                <option value="quote">Quote</option>
                                <option value="approval">Approval</option>
                                <option value="receipt">Receipt</option>
                                <option value="contract">Contract</option>
                                <option value="supporting_doc">Supporting Document</option>
                                <option value="other">Other</option>
                            </select>
                            @error('file_type')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-cloud-upload"></i> Upload File
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

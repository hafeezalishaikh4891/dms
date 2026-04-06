@extends('layouts.app')

@section('title', 'Document - ' . $document->document_code)

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div>
                        <h2 class="page-heading mb-2">
                            <i class="bi bi-file-earmark-text text-primary"></i> {{ $document->title }}
                        </h2>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-dark fs-6">{{ $document->document_code }}</span>
                            <span class="badge bg-{{ $document->is_visible ? 'success' : 'warning' }}">
                                <i class="bi bi-{{ $document->is_visible ? 'eye' : 'lock' }}"></i> 
                                {{ $document->is_visible ? 'Public' : 'Private' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Documents
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Document Details -->
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light border-bottom">
                <h5 class="card-section-heading"><i class="bi bi-info-circle text-primary"></i> Document Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Left Column: Document Details -->
                    <div class="col-md-8">
                        <!-- Document Date & Upload Date (Auto-created) -->
                        <div class="row g-4 mb-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-start">
                                    <i class="bi bi-calendar3 text-success me-3 mt-1" style="font-size: 1.2rem;"></i>
                                    <div>
                                        <h6 class="text-label mb-1"><i class="bi bi-calendar3"></i> Document Date</h6>
                                        <p class="mb-0"><strong>{{ $document->document_date?->format('M d, Y') ?? 'N/A' }}</strong></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start">
                                    <i class="bi bi-clock-history text-info me-3 mt-1" style="font-size: 1.2rem;"></i>
                                    <div>
                                        <h6 class="text-label mb-1"><i class="bi bi-upload"></i> Upload Date <span class="badge bg-secondary ms-1" style="font-size: 0.6rem;">Auto</span></h6>
                                        <p class="mb-0"><strong>{{ $document->created_at->format('M d, Y H:i') }}</strong></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Department & Uploaded By -->
                        <div class="row g-4 mb-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-start">
                                    <i class="bi bi-building text-info me-3 mt-1" style="font-size: 1.2rem;"></i>
                                    <div>
                                        <h6 class="text-label mb-1"><i class="bi bi-building"></i> Department</h6>
                                        <p class="mb-0"><strong>{{ $document->department->name }}</strong></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start">
                                    <i class="bi bi-person-fill text-warning me-3 mt-1" style="font-size: 1.2rem;"></i>
                                    <div>
                                        <h6 class="text-label mb-1"><i class="bi bi-person"></i> Uploaded By</h6>
                                        <p class="mb-0"><strong>{{ $document->uploadedBy->name }}</strong></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-light p-3 rounded mb-3">
                            <h6 class="text-label mb-2">
                                <i class="bi bi-file-earmark text-secondary me-1"></i> File Details
                            </h6>
                            <div class="d-flex gap-3 flex-wrap">
                                <div>
                                    <small class="text-small-muted">Filename:</small><br>
                                    <strong class="font-normal">{{ $document->file_name }}</strong>
                                </div>
                                <div>
                                    <small class="text-small-muted">Type:</small><br>
                                    <span class="badge bg-secondary font-small">{{ pathinfo($document->file_name, PATHINFO_EXTENSION) }}</span>
                                </div>
                                <div>
                                    <small class="text-small-muted">MIME Type:</small><br>
                                    <span class="badge bg-info font-small">{{ $document->mime_type }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        @if($document->description)
                            <div class="border-start border-4 border-primary ps-3">
                                <h6 class="text-label mb-2">
                                    <i class="bi bi-chat-left-quote text-primary"></i> Description
                                </h6>
                                <p class="mb-0 font-small">{{ $document->description }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Right Column: QR Code and Status -->
                    <div class="col-md-4">
                        <!-- QR Code -->
                        @if($qrCode)
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0"><i class="bi bi-qr-code"></i> QR Code</h6>
                                </div>
                                <div class="card-body text-center">
                                    <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 0.5rem; margin-bottom: 1rem; border: 1px solid #dee2e6;">
                                        <i class="bi bi-qr-code" style="font-size: 3rem; color: #0d6efd;"></i>
                                    </div>
                                    <p class="text-muted mb-2"><small><strong>QR Code Data:</strong></small></p>
                                    <p class="text-muted mb-0" style="word-break: break-all;"><small>{{ $qrCode->qr_code_data }}</small></p>
                                </div>
                            </div>
                        @endif

                        <!-- Document Visibility/Status -->
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0"><i class="bi bi-shield-check"></i> Status</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <h6 class="text-label mb-2">Access Level</h6>
                                    @if($document->is_visible)
                                        <span class="badge bg-success font-small" style="padding: 0.5rem 1rem;">
                                            <i class="bi bi-eye-fill"></i> Public (Visible to all)
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark font-small" style="padding: 0.5rem 1rem;">
                                            <i class="bi bi-lock-fill"></i> Private (Restricted)
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Files Section -->
            <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="mb-0">
                            <i class="bi bi-file-earmark-arrow-down text-primary"></i> Attached Files
                            <span class="badge bg-primary ms-2">{{ $document->files->count() }}</span>
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        @forelse($document->files as $file)
                            <div class="d-flex justify-content-between align-items-center p-3 border-bottom" style="transition: background 0.2s;">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-3">
                                        <!-- Dynamic File Icon -->
                                        @php
                                            $ext = strtolower(pathinfo($file->file_name, PATHINFO_EXTENSION));
                                            $iconClass = match($ext) {
                                                'pdf' => 'bi-file-pdf text-danger',
                                                'png', 'jpg', 'jpeg' => 'bi-image text-success',
                                                default => 'bi-file text-secondary'
                                            };
                                            $fileColor = match($ext) {
                                                'pdf' => '#dc3545',
                                                'png', 'jpg', 'jpeg' => '#198754',
                                                default => '#6c757d'
                                            };
                                        @endphp
                                        <div style="font-size: 2rem; color: {{ $fileColor }};">
                                            <i class="bi {{ $iconClass }}"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-1"><strong>{{ $file->file_name }}</strong></p>
                                            <div class="d-flex gap-2 flex-wrap">
                                                <span class="badge bg-light text-dark">
                                                    <i class="bi bi-tag"></i> {{ $file->getFileTypeLabel() }}
                                                </span>
                                                <span class="badge bg-info text-white">
                                                    <i class="bi bi-file-earmark-check"></i> {{ $file->getReadableFileSize() }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="btn-group btn-group-sm ms-3" role="group">
                                    <a href="{{ route('documents.files.preview', [$document, $file]) }}" class="btn btn-outline-info" title="Preview" target="_blank">
                                        <i class="bi bi-eye"></i> Preview
                                    </a>
                                    <a href="{{ route('documents.files.download', [$document, $file]) }}" class="btn btn-outline-success" title="Download">
                                        <i class="bi bi-download"></i> Download
                                    </a>
                                    @can('update', $document)
                                        <form method="POST" action="{{ route('documents.files.delete', [$document, $file]) }}" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to delete this file?')" title="Delete">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-inbox" style="font-size: 2rem; color: #ccc;"></i>
                                <p class="mt-2">No files attached to this document</p>
                            </div>
                        @endforelse

                        @can('update', $document)
                            <div class="p-3 border-top">
                                <button class="btn btn-sm btn-success" data-bs-toggle="collapse" data-bs-target="#addFileForm">
                                    <i class="bi bi-plus-circle"></i> Add More Files
                                </button>

                                <div class="collapse mt-3" id="addFileForm">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body">
                                            <form method="POST" action="{{ route('documents.files.add', $document) }}" enctype="multipart/form-data">
                                                @csrf
                                                <div class="mb-3">
                                                    <label for="newFile" class="form-label"><i class="bi bi-file-earmark-arrow-up"></i> Select File</label>
                                                    <input type="file" class="form-control" id="newFile" name="file" accept=".pdf,.jpg,.jpeg,.png" required>
                                                    <small class="text-muted">Accepted formats: PDF, JPG, PNG (Max 50MB)</small>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="newFileType" class="form-label"><i class="bi bi-tag"></i> File Type</label>
                                                    <select class="form-select" id="newFileType" name="file_type" required>
                                                        <option value="">Select Type</option>
                                                        <option value="invoice">Invoice</option>
                                                        <option value="quote">Quote</option>
                                                        <option value="approval">Approval</option>
                                                        <option value="receipt">Receipt</option>
                                                        <option value="contract">Contract</option>
                                                        <option value="supporting_doc">Supporting Document</option>
                                                        <option value="other">Other</option>
                                                    </select>
                                                </div>
                                                <div>
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="bi bi-cloud-upload"></i> Upload File
                                                    </button>
                                                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#addFileForm">
                                                        Cancel
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endcan
                    </div>
            </div>

            <!-- Audit Logs -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="card-section-heading"><i class="bi bi-clock-history text-primary"></i> Access History</h5>
                </div>
                <div class="card-body p-0">
                    @forelse($auditLogs as $log)
                        <div class="d-flex justify-content-between align-items-start p-3 border-bottom" style="font-size: 0.95rem;">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    @php
                                        $actionIcon = match($log->action) {
                                            'upload' => 'bi-cloud-upload text-success',
                                            'download' => 'bi-cloud-download text-info',
                                            default => 'bi-mouse-fill text-secondary'
                                        };
                                        $badgeColor = match($log->action) {
                                            'upload' => 'success',
                                            'download' => 'info',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <i class="bi {{ $actionIcon }}" style="font-size: 1.1rem;"></i>
                                    <span class="badge bg-{{ $badgeColor }}">
                                        {{ ucfirst($log->action) }}
                                    </span>
                                    <strong>{{ $log->user->name }}</strong>
                                </div>
                                <div class="d-flex align-items-center gap-2 text-muted">
                                    <i class="bi bi-geo-alt" style="font-size: 0.9rem;"></i>
                                    @if($log->ip_address)
                                        <small>{{ $log->ip_address }}</small>
                                    @else
                                        <small class="text-muted">Unknown location</small>
                                    @endif
                                </div>
                            </div>
                            <small class="text-muted text-nowrap ms-3">
                                <i class="bi bi-hourglass-split"></i> {{ $log->created_at->diffForHumans() }}
                            </small>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-clipboard-check" style="font-size: 2rem; color: #ccc;"></i>
                            <p class="mt-2">No access history recorded yet</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

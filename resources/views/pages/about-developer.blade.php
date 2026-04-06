@extends('layouts.app')

@section('title', 'UIT University DMS')

@section('content')
<div class="container">
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%); color: white;">
                <div class="card-body text-center py-5">
                    <h1 style="font-size: var(--font-size-h1); font-weight: 700; color: white; margin-bottom: 1rem;"> UIT University</h1>
                    <p class="lead mb-0">Document Management System</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Developer Profile -->
    <div class="row mb-5">
        <!-- Profile Card -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-lg text-center h-100">
                <div class="card-body p-5">
                    <div class="mb-4">
                        <i class="bi bi-person-circle" style="font-size: 80px; color: #3498db;"></i>
                    </div>
                    <h3 class="fw-bold mb-2">Hafeez Ali</h3>
                    
                    <hr class="my-4">

                    <div class="text-start">
                        <p class="mb-3">
                            <strong><i class="bi bi-telephone"></i> Phone:</strong><br>
                            <a href="tel:+923003982289" class="text-decoration-none">
                                +92 300 3982289
                            </a>
                        </p>
                        <p class="mb-0">
                            <strong><i class="bi bi-geo-alt"></i> Location:</strong><br>
                            UIT University Karachi, Pakistan
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- About Content -->
        <div class="col-lg-8">
            <!-- Professional Summary -->
            <div class="card border-0 shadow-lg mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-section-heading" style="color: white;"><i class="bi bi-briefcase"></i> Professional Summary</h5>
                </div>
                <div class="card-body">
                    <p>
                        The <strong>UITU Document Management System</strong> represents a commitment to delivering 
                        professional, production-ready software with attention to detail and institutional excellence.
                    </p>
                </div>
            </div>

            <!-- Key Expertise -->
            <div class="card border-0 shadow-lg mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-section-heading" style="color: white;"><i class="bi bi-code-slash"></i> Key Expertise</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6 class="fw-bold text-primary mb-2">Backend Development</h6>
                            <ul class="small">
                                <li>Laravel Framework (11.x)</li>
                                <li>PHP 8.2+</li>
                                <li>MySQL Database Design</li>
                                <li>RESTful API Development</li>
                                <li>Authentication & Authorization</li>
                            </ul>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="fw-bold text-primary mb-2">Frontend Development</h6>
                            <ul class="small">
                                <li>Bootstrap 5 & CSS3</li>
                                <li>Responsive Design</li>
                                <li>Blade Templating</li>
                                <li>JavaScript ES6+</li>
                                <li>UI/UX Best Practices</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project Philosophy -->
            <div class="card border-0 shadow-lg mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-section-heading" style="color: white;"><i class="bi bi-lightbulb"></i> Project Philosophy</h5>
                </div>
                <div class="card-body">
                    <blockquote class="blockquote mb-0">
                        <p class="mb-3">
                            "Empowering Campus Documentation Excellence through clean, secure, and scalable software design."
                        </p>
                        <footer class="blockquote-footer">Slogan of UITU DMS</footer>
                    </blockquote>
                    
                    <hr class="my-3">
                    
                    <h6 class="fw-bold text-primary mb-3">Core Principles:</h6>
                    <ul class="small">
                        <li><strong>Professional Quality:</strong> Enterprise-grade code and architecture</li>
                        <li><strong>User-Centric Design:</strong> Intuitive interfaces and seamless experiences</li>
                        <li><strong>Security First:</strong> Robust protection of institutional data</li>
                        <li><strong>Scalability:</strong> Systems designed to grow with institutional needs</li>
                        <li><strong>Clarity & Maintainability:</strong> Code written for future developers</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Project Details -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-section-heading" style="color: white;"><i class="bi bi-file-earmark-text"></i> UITU DMS Project Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <h6 class="fw-bold text-primary">Project Type</h6>
                            <p>Enterprise Document Management System</p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <h6 class="fw-bold text-primary">Technology Stack</h6>
                            <p>
                                Laravel 11<br>
                                PHP 8.3<br>
                                Bootstrap 5<br>
                                MySQL 8.0
                            </p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <h6 class="fw-bold text-primary">Key Features</h6>
                            <p>
                                Document Management<br>
                                Role-Based Access<br>
                                Audit Logging<br>
                                QR Code Generation
                            </p>
                        </div>
                        <div class="col-md-3 mb-3">
                            <h6 class="fw-bold text-primary">Version</h6>
                            <p>
                                v1.0.0<br>
                                Released: 2026<br>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Section -->
    <div class="row">
        <div">
            <div class="card border-0 shadow-lg bg-light">
                <div class="card-body text-center p-5">
                    <h5 class="fw-bold mb-3"><i class="bi bi-telephone"></i> Get in Touch</h5>
                    <p class="text-muted mb-3">Have questions or need support?</p>
                    <a href="tel:+923003982289" class="btn btn-primary">
                        <i class="bi bi-telephone"></i> Call Now
                    </a>
                </div>
            </div>
        </div>
           </div>

 </div>

<style>
    .display-4 {
        font-weight: 700;
        letter-spacing: -1px;
    }

    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
    }

    .badge {
        font-weight: 600;
        padding: 0.5rem 0.75rem;
        font-size: 0.85rem;
    }

    .blockquote {
        border-left: 4px solid #3498db;
        padding-left: 1.5rem;
    }
</style>
@endsection

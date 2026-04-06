<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\DocumentTypeController;
use App\Http\Controllers\PagesController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return redirect('/login');
});

// Public pages
Route::get('/about-developer', [PagesController::class, 'aboutDeveloper'])->name('about-developer');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Documents - define resource without store and delete methods
    Route::resource('documents', DocumentController::class, ['except' => ['store', 'destroy']]);
    
    // Apply rate limiting to upload endpoints (60 per minute per user)
    Route::middleware('throttle:60,1')->group(function () {
        Route::post('documents', [DocumentController::class, 'store'])->name('documents.store');
        Route::delete('documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
        Route::post('documents/{document}/files', [DocumentController::class, 'addFile'])->name('documents.files.add');
    });
    
    Route::get('documents/{document}/preview', [DocumentController::class, 'preview'])->name('documents.preview');
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    
    // Document Files (multiple files per document)
    Route::delete('documents/{document}/files/{file}', [DocumentController::class, 'deleteFile'])->name('documents.files.delete');
    Route::get('documents/{document}/files/{file}/download', [DocumentController::class, 'downloadFile'])->name('documents.files.download');
    Route::get('documents/{document}/files/{file}/preview', [DocumentController::class, 'previewFile'])->name('documents.files.preview');

    // Admin routes
    Route::middleware('role:Admin')->prefix('admin')->name('admin.')->group(function () {
        // Dashboard
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');

        // User Management
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserController::class, 'update'])->name('update');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
            Route::patch('/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggle-status');
            Route::get('/{user}/reset-password', [UserController::class, 'showResetForm'])->name('reset-password');
            Route::post('/{user}/reset-password', [UserController::class, 'resetPassword'])->name('reset-password.store');
        });

        // Role Management
        Route::prefix('roles')->name('roles.')->group(function () {
            Route::get('/', [RoleController::class, 'index'])->name('index');
            Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit');
            Route::put('/{role}', [RoleController::class, 'update'])->name('update');
        });

        // Department Management
        Route::prefix('departments')->name('departments.')->group(function () {
            Route::get('/', [AdminController::class, 'indexDepartments'])->name('index');
            Route::post('/', [AdminController::class, 'storeDepartment'])->name('store');
            Route::put('/{department}', [AdminController::class, 'updateDepartment'])->name('update');
            Route::delete('/{department}', [AdminController::class, 'destroyDepartment'])->name('destroy');
        });

        // Document Type Management
        Route::prefix('document-types')->name('document-types.')->group(function () {
            Route::get('/', [DocumentTypeController::class, 'index'])->name('index');
            Route::post('/', [DocumentTypeController::class, 'store'])->name('store');
            Route::put('/{documentType}', [DocumentTypeController::class, 'update'])->name('update');
            Route::delete('/{documentType}', [DocumentTypeController::class, 'destroy'])->name('destroy');
        });

        // Audit Logs
        Route::get('audit-logs', [AdminController::class, 'auditLogs'])->name('audit-logs');
        
        // Document Export
        Route::get('export-documents', [AdminController::class, 'exportDocuments'])->name('export-documents');
    });
});

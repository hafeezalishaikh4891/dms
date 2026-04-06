<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations - Add missing database indexes for performance
     * PERFORMANCE FIX: Critical indexes for query performance at scale
     */
    public function up(): void
    {
        // Index for documents table
        Schema::table('documents', function (Blueprint $table) {
            // Foreign key indexes
            if (!$this->hasIndex('documents', 'idx_documents_department_id')) {
                $table->index('department_id', 'idx_documents_department_id');
            }
            
            // Search and filter indexes
            if (!$this->hasIndex('documents', 'idx_documents_document_type')) {
                $table->index('document_type', 'idx_documents_document_type');
            }
            
            if (!$this->hasIndex('documents', 'idx_documents_year')) {
                $table->index('year', 'idx_documents_year');
            }
            
            if (!$this->hasIndex('documents', 'idx_documents_uploaded_by')) {
                $table->index('uploaded_by', 'idx_documents_uploaded_by');
            }
            
            // Soft delete index
            if (!$this->hasIndex('documents', 'idx_documents_deleted_at')) {
                $table->index('deleted_at', 'idx_documents_deleted_at');
            }
            
            // Composite index for common queries
            if (!$this->hasIndex('documents', 'idx_documents_dept_year')) {
                $table->index(['department_id', 'year'], 'idx_documents_dept_year');
            }
        });

        // Index for audit_logs table
        Schema::table('audit_logs', function (Blueprint $table) {
            if (!$this->hasIndex('audit_logs', 'idx_audit_user_id')) {
                $table->index('user_id', 'idx_audit_user_id');
            }
            
            if (!$this->hasIndex('audit_logs', 'idx_audit_document_id')) {
                $table->index('document_id', 'idx_audit_document_id');
            }
            
            if (!$this->hasIndex('audit_logs', 'idx_audit_action')) {
                $table->index('action', 'idx_audit_action');
            }
            
            if (!$this->hasIndex('audit_logs', 'idx_audit_created_at')) {
                $table->index('created_at', 'idx_audit_created_at');
            }
        });

        // Index for document_files table
        Schema::table('document_files', function (Blueprint $table) {
            if (!$this->hasIndex('document_files', 'idx_doc_files_document_id')) {
                $table->index('document_id', 'idx_doc_files_document_id');
            }
        });

        // Index for users table
        Schema::table('users', function (Blueprint $table) {
            if (!$this->hasIndex('users', 'idx_users_email')) {
                $table->index('email', 'idx_users_email');
            }
        });
    }

    /**
     * Reverse the migrations
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropIndexIfExists('idx_documents_department_id');
            $table->dropIndexIfExists('idx_documents_document_type');
            $table->dropIndexIfExists('idx_documents_year');
            $table->dropIndexIfExists('idx_documents_uploaded_by');
            $table->dropIndexIfExists('idx_documents_deleted_at');
            $table->dropIndexIfExists('idx_documents_dept_year');
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndexIfExists('idx_audit_user_id');
            $table->dropIndexIfExists('idx_audit_document_id');
            $table->dropIndexIfExists('idx_audit_action');
            $table->dropIndexIfExists('idx_audit_created_at');
        });

        Schema::table('document_files', function (Blueprint $table) {
            $table->dropIndexIfExists('idx_doc_files_document_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndexIfExists('idx_users_email');
        });
    }

    /**
     * Check if index already exists
     */
    private function hasIndex(string $table, string $indexName): bool
    {
        $indexList = \DB::select("SHOW INDEX FROM {$table}");
        foreach ($indexList as $index) {
            if ($index->Key_name === $indexName) {
                return true;
            }
        }
        return false;
    }
};

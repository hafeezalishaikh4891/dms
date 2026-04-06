<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('document_code')->unique()->index();
            $table->foreignId('department_id')->constrained()->onDelete('cascade');
            $table->integer('year')->default(2026);
            $table->string('document_type');
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('restrict');
            $table->string('file_name');
            $table->string('file_path');
            $table->bigInteger('file_size');
            $table->string('mime_type');
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for fast queries
            $table->index(['department_id', 'year']);
            $table->index(['document_type', 'year']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};

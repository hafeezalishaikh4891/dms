<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use Illuminate\Http\Request;

class DocumentTypeController extends Controller
{
    /**
     * Display a listing of document types
     */
    public function index()
    {
        $documentTypes = DocumentType::ordered()->paginate(15);

        return view('admin.document-types.index', compact('documentTypes'));
    }

    /**
     * Store a newly created document type in storage
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:document_types,name'],
            'code' => ['required', 'string', 'max:50', 'unique:document_types,code', 'regex:/^[a-z0-9_]+$/'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['boolean'],
        ]);

        DocumentType::create($validated);

        return back()->with('success', 'Document type created successfully!');
    }

    /**
     * Update the specified document type in storage
     */
    public function update(Request $request, DocumentType $documentType)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:document_types,name,' . $documentType->id],
            'code' => ['required', 'string', 'max:50', 'unique:document_types,code,' . $documentType->id, 'regex:/^[a-z0-9_]+$/'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['boolean'],
        ]);

        $documentType->update($validated);

        return back()->with('success', 'Document type updated successfully!');
    }

    /**
     * Delete the specified document type from storage
     */
    public function destroy(DocumentType $documentType)
    {
        // Check if type is in use
        $documentsCount = \App\Models\Document::where('document_type', $documentType->code)->count();

        if ($documentsCount > 0) {
            return back()->with('error', "Cannot delete this document type - it has {$documentsCount} associated documents.");
        }

        $documentType->delete();

        return back()->with('success', 'Document type deleted successfully!');
    }
}

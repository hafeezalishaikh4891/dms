<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    /**
     * Determine if user can upload documents
     * SECURITY FIX: Added is_active check
     */
    public function upload(User $user): bool
    {
        return $user->is_active && $user->hasRole(['Procurement', 'Admin']);
    }

    /**
     * Determine if user can view a document
     */
    public function view(User $user, Document $document): bool
    {
        if (!$user->is_active) {
            return false;
        }

        if ($user->hasRole(['Admin', 'Procurement'])) {
            return true;
        }

        return $document->is_visible;
    }

    /**
     * Determine if user can update a document
     */
    public function update(User $user, Document $document): bool
    {
        if (!$user->is_active) {
            return false;
        }

        if ($user->hasRole('Admin')) {
            return true;
        }

        return $user->hasRole('Procurement') && $document->uploaded_by === $user->id;
    }

    /**
     * Determine if user can delete a document
     */
    public function delete(User $user, Document $document): bool
    {
        if (!$user->is_active) {
            return false;
        }

        if ($user->hasRole('Admin')) {
            return true;
        }

        return $user->hasRole('Procurement') && $document->uploaded_by === $user->id;
    }

    /**
     * Determine if user can download a document
     */
    public function download(User $user, Document $document): bool
    {
        return $user->is_active && $this->view($user, $document);
    }
}

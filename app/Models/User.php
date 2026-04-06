<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Spatie\Permission\Traits\HasRoles;

/**
 * User Model - Represents system users
 * 
 * Manages user authentication, attributes, and relationships within the
 * Document Management System. Users belong to departments and have roles
 * with granular permissions managed by Spatie Permission.
 *
 * Relationships:
 * - department: User belongs to one department
 * - documents: User has many uploaded documents
 * - auditLogs: User has many audit log entries
 * - roles: User has many roles (via Spatie)
 *
 * Attributes:
 * - id: Unique user identifier
 * - name: User's full name
 * - email: User's email address (unique)
 * - password: Hashed password
 * - department_id: Foreign key to department
 * - is_active: Boolean flag for account status
 * - timestamps: Created and updated timestamps
 *
 * @author Hafeez Ali
 * @version 1.0.0
 * @package App\Models
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'department_id',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class, 'uploaded_by');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }

    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    public function isProcurement()
    {
        return $this->hasRole('procurement');
    }

    public function isFinance()
    {
        return $this->hasRole('finance');
    }

    public function isHR()
    {
        return $this->hasRole('hr');
    }
}

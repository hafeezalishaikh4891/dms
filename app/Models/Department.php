<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'description'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    const DEPARTMENTS = [
        'PROC' => 'Procurement',
        'FIN' => 'Finance',
        'HR' => 'Human Resources',
        'ADMIN' => 'Administration',
    ];

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}

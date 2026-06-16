<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles, HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'branch_id',
        'department_id',
        'jabatan_id',
        'nik',
        'hire_date',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'hire_date' => 'date',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function createdPeriods(): HasMany
    {
        return $this->hasMany(Period::class, 'created_by');
    }

    public function createdKpiTemplates(): HasMany
    {
        return $this->hasMany(KpiTemplate::class, 'created_by');
    }

    public function assessmentsAsAssessor(): HasMany
    {
        return $this->hasMany(Assessment::class, 'assessor_id');
    }

    public function assessmentsAsAssessee(): HasMany
    {
        return $this->hasMany(Assessment::class, 'assessee_id');
    }
}

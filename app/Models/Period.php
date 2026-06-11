<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Period extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'deadline_penilaian',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'deadline_penilaian' => 'date',
        ];
    }

    // --- Relationships --- //

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function kpiTemplates(): HasMany
    {
        return $this->hasMany(KpiTemplate::class);
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }

    // --- Helpers --- //

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isClosed(): bool
    {
        return $this->status === 'closed';
    }

    public function isDeadlinePassed(): bool
    {
        // Because deadline_penilaian is 'date' (usually midnight 00:00:00), 
        // we consider passed if current date is strictly greater than deadline.
        return now()->startOfDay()->greaterThan($this->deadline_penilaian);
    }

    // --- Accessors --- //

    public function getRemainingDaysAttribute(): int
    {
        if ($this->isDeadlinePassed()) {
            return 0;
        }
        return (int) now()->startOfDay()->diffInDays($this->deadline_penilaian, false);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'draft' => 'Draft',
            'active' => 'Aktif',
            'closed' => 'Selesai',
            default => 'Unknown',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'draft' => 'bg-gray-100 text-gray-800',
            'active' => 'bg-green-100 text-green-800', // pulse animation to be handled in view
            'closed' => 'bg-[#1e3a5f] text-white',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}

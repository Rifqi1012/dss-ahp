<?php

namespace App\Observers;

use App\Models\Branch;
use Illuminate\Validation\ValidationException;

class BranchObserver
{
    public function creating(Branch $branch)
    {
        if ($branch->is_pusat) {
            $existingPusat = Branch::where('is_pusat', true)->exists();
            if ($existingPusat) {
                throw ValidationException::withMessages([
                    'is_pusat' => 'Hanya boleh ada 1 kantor pusat.'
                ]);
            }
        }
    }

    public function updating(Branch $branch)
    {
        // is_pusat tidak bisa diubah via update (selalu ignore field ini di update)
        if ($branch->isDirty('is_pusat')) {
            $branch->is_pusat = $branch->getOriginal('is_pusat');
        }
    }

    public function deleting(Branch $branch)
    {
        if ($branch->is_pusat) {
            throw ValidationException::withMessages([
                'is_pusat' => 'Tidak bisa menghapus cabang kantor pusat.'
            ]);
        }
    }
}

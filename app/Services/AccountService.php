<?php

namespace App\Services;

use App\Models\User;
use App\Models\Jabatan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AccountService
{
    /**
     * Generate unique email based on user name.
     * @param string $name
     * @return string
     */
    public function generateEmail(string $name): string
    {
        // Lowercase and remove all non-alphanumeric characters
        $baseName = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $name));
        $domain = '@sidomulyo.com';
        
        $email = $baseName . $domain;
        $counter = 2;

        // Check uniqueness in database
        while (User::where('email', $email)->exists()) {
            $email = $baseName . $counter . $domain;
            $counter++;
        }

        return $email;
    }

    /**
     * Create user account based on submitted form data.
     * @param array $data
     * @return User
     */
    public function createAccount(array $data): User
    {
        $email = $this->generateEmail($data['name']);
        
        // Fetch role_system from the selected Jabatan
        $jabatan = Jabatan::findOrFail($data['jabatan_id']);
        
        $user = User::create([
            'name' => $data['name'],
            'email' => $email,
            'password' => Hash::make('password'),
            'role' => $jabatan->role_system,
            'branch_id' => $data['branch_id'] ?? null,
            'department_id' => $data['department_id'] ?? null,
            'jabatan_id' => $data['jabatan_id'],
            'nik' => $data['nik'] ?? null,
            'hire_date' => $data['hire_date'] ?? null,
            'is_active' => true,
        ]);

        return $user;
    }
}

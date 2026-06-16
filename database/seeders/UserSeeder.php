<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Nurse account
        User::create([
            'first_name' => 'Clinic',
            'last_name' => 'Nurse',
            'email' => 'nurse@clinic.com',
            'password' => Hash::make('Nurse1password@2026'),
            'role' => 'nurse',
            'must_change_password' => false,
        ]);

        // BSIT Dean account
        User::create([
            'first_name' => 'BSIT',
            'last_name' => 'Dean',
            'email' => 'dean.bsit@clinic.com',
            'password' => Hash::make('itdeanpassword'),
            'role' => 'dean',
            'department' => 'BSIT',
            'must_change_password' => false,
        ]);

        // BSBA Dean account
        User::create([
            'first_name' => 'BSBA',
            'last_name' => 'Dean',
            'email' => 'dean.bsba@clinic.com',
            'password' => Hash::make('badeanpassword'),
            'role' => 'dean',
            'department' => 'BSBA',
            'must_change_password' => false,
        ]);

        // EDUC Dean account
        User::create([
            'first_name' => 'EDUC',
            'last_name' => 'Dean',
            'email' => 'dean.educ@clinic.com',
            'password' => Hash::make('eddeanpassword'),
            'role' => 'dean',
            'department' => 'EDUC',
            'must_change_password' => false,
        ]);
    }
}